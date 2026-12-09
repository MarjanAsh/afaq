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

/** Link to a page from any page; every page sits at the site root. '' is the homepage. */
function url(string $slug = '', string $hash = ''): string
{
    return ($slug === '' ? './' : $slug) . ($hash !== '' ? '#' . $hash : '');
}

/**
 * Background footage for a section: an AVIF/WebP poster (portrait crop on phones) under a video
 * that site.js fills in with the right rendition (1440p, 1080p or 720p; WebM or MP4) once the
 * section is on screen. $lazy leaves loading to the shared observer; the hero drives its own.
 */
function bg_media(string $key, string $prefix, bool $eager = false, bool $lazy = true, bool $defer = false): string
{
    $img = 'images/posters/' . $key;
    $dir = dirname(__DIR__) . '/assets/videos/';
    // Only renditions that exist are offered; the script picks the best fit for the screen (see rendition() in site.js).
    $sizes = [];
    $ver = 1;
    foreach (['portrait', '720', '1080', '1440'] as $r) {
        $f = $dir . $key . '-' . $r . '.mp4';
        if (is_file($f)) {
            $sizes[] = $r;
            $ver = max($ver, (int) filemtime($f));
        }
    }
    // $defer: the poster is not requested until the script asks for it (hero slides that are not on screen yet).
    $set = $defer ? 'data-srcset' : 'srcset';
    return '<picture>'
        . '<source media="(max-width: 640px)" type="image/avif" ' . $set . '="' . e(asset($img . '-m.avif')) . '">'
        . '<source media="(max-width: 640px)" ' . $set . '="' . e(asset($img . '-m.webp')) . '">'
        . '<source type="image/avif" ' . $set . '="' . e(asset($img . '.avif')) . '">'
        . '<img class="' . e($prefix) . '-poster bg-poster" ' . ($defer ? 'data-src' : 'src') . '="' . e(asset($img . '.webp')) . '" alt="" width="1920" height="1080" decoding="async"'
        . ($defer ? '' : ($eager ? ' fetchpriority="high"' : ' loading="lazy"')) . '>'
        . '</picture>'
        . '<video class="' . e($prefix) . '-video bg-video" muted playsinline loop preload="none" tabindex="-1" aria-hidden="true"'
        . ' data-video="assets/videos/' . e($key) . '" data-sizes="' . e(implode(',', $sizes)) . '" data-v="' . e((string) $ver) . '"'
        . ($lazy ? ' data-lazy-video' : '') . '></video>';
}

/**
 * A lazy-loaded content image in AVIF and WebP at 640 and 1280 wide (written by dev/encode-images.sh).
 * $base is the path under assets/ without the size and extension. Returns '' while the files do not exist,
 * so a block can be laid out before its picture has been made.
 */
function pic(string $base, string $alt, string $sizes, string $class = ''): string
{
    $dir = dirname(__DIR__) . '/assets/';
    if (!is_file($dir . $base . '-1280.webp')) {
        return '';
    }
    $set = fn(string $ext): string => e(asset($base . '-640.' . $ext)) . ' 640w, ' . e(asset($base . '-1280.' . $ext)) . ' 1280w';
    return '<picture>'
        . '<source type="image/avif" srcset="' . $set('avif') . '" sizes="' . e($sizes) . '">'
        . '<img' . ($class !== '' ? ' class="' . e($class) . '"' : '') . ' src="' . e(asset($base . '-1280.webp')) . '" srcset="' . $set('webp') . '" sizes="' . e($sizes) . '"'
        . ' alt="' . e($alt) . '" width="1280" height="720" loading="lazy" decoding="async">'
        . '</picture>';
}

/** An outside link is shown only when it is https and, where given, starts with one of the allowed prefixes. */
function safe_link(string $url, array $prefixes = []): string
{
    $url = trim($url);
    if ($url === '' || !str_starts_with($url, 'https://') || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return '';
    }
    if ($prefixes) {
        foreach ($prefixes as $p) {
            if (str_starts_with($url, $p)) {
                return $url;
            }
        }
        return '';
    }
    return $url;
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
