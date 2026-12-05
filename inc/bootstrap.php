<?php
declare(strict_types=1);

$CONFIG = require __DIR__ . '/config.php';
$SECRET = require __DIR__ . '/secret.php';

/** Escape for HTML text and attributes. */
function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Asset URL with a cache-busting version taken from the file's modification time. */
function asset(string $path): string
{
    $file = dirname(__DIR__) . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return 'assets/' . ltrim($path, '/') . '?v=' . $v;
}

/** Inline icon from the sprite (Phosphor, light weight). */
function icon(string $name, string $class = ''): string
{
    $cls = trim('i ' . $class);
    return '<svg class="' . e($cls) . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"/></svg>';
}

/** A slash-separated list whose items never split across lines; each separator stays with the item before it. */
function slash_list(array $items): string
{
    $out = [];
    $last = count($items) - 1;
    foreach (array_values($items) as $i => $item) {
        $out[] = '<span class="nw">' . e($item) . ($i < $last ? '<span class="sep" aria-hidden="true">/</span>' : '') . '</span>';
    }
    return implode(' ', $out);
}

/** Escape text and keep licence numbers such as "DRE #02086522" on one line. */
function nw_ids(string $text): string
{
    return (string) preg_replace('/((?:DRE|NMLS|License|Lic\.)\s*#\s*\d+)/', '<span class="nw">$1</span>', e($text));
}

/** Escape a paragraph and bind its last two words, so the final line never holds one word alone where text-wrap: pretty is unsupported. */
function tie_last(string $text): string
{
    $safe = e($text);
    return (string) (preg_replace('/\s+(\S+)$/u', "\u{00A0}$1", $safe) ?? $safe);
}

/** Signed, time-stamped form token (stateless, no session needed). */
function form_token(string $secret): string
{
    $ts = (string) time();
    $nonce = bin2hex(random_bytes(8));
    $sig = hash_hmac('sha256', $ts . '.' . $nonce, $secret);
    return $ts . '.' . $nonce . '.' . $sig;
}

/** Returns the token's age in seconds, or null when the token is invalid. */
function form_token_age(string $token, string $secret): ?int
{
    $parts = explode('.', $token);
    if (count($parts) !== 3 || !ctype_digit($parts[0])) {
        return null;
    }
    [$ts, $nonce, $sig] = $parts;
    $expected = hash_hmac('sha256', $ts . '.' . $nonce, $secret);
    if (!hash_equals($expected, $sig)) {
        return null;
    }
    return time() - (int) $ts;
}

/** Writable storage directory for submissions (outside the web root when possible). */
function storage_dir(array $config): ?string
{
    foreach ([$config['storage_dir'], $config['storage_fallback']] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        if (is_dir($dir) && is_writable($dir)) {
            if (str_starts_with($dir, dirname(__DIR__))) {
                // Inside the web root: make sure the folder can never be served.
                @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
                @file_put_contents($dir . '/index.html', '');
            }
            return $dir;
        }
    }
    return null;
}
