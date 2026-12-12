<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
$D = require __DIR__ . '/inc/data.php';

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
// A form on another company's page (the lender's inquiry form) names its page; without JavaScript the answer goes back there.
$from = (string) ($_POST['from'] ?? '');
$backSlug = in_array($from, array_column($D['companies'], 'slug'), true) ? $from : $D['contact_slug'];

function respond(bool $ok, string $message, array $extra = [], int $code = 200): void
{
    global $wantsJson, $SECRET, $backSlug;
    if ($wantsJson) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode(array_merge(['ok' => $ok, 'message' => $message, 'token' => form_token($SECRET)], $extra), JSON_UNESCAPED_UNICODE);
    } else {
        // No-JavaScript fallback: back to the page that carries the form.
        header('Location: ' . $backSlug . '?' . ($ok ? 'sent=1' : 'error=1') . '#contact', true, 303);
    }
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    respond(false, 'Send the form from the contact section of the page.', [], 405);
}

// Honeypot: real visitors never see or fill this field.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    respond(true, 'Thank you. Your request has been received.');
}

// Signed token: proves the form came from this page and was not filled instantly.
$age = form_token_age((string) ($_POST['token'] ?? ''), $SECRET);
if ($age === null || $age > $CONFIG['token_ttl_seconds']) {
    respond(false, 'This page has been open for a while. Press Send request again to submit.', [], 400);
}
if ($age < $CONFIG['min_fill_seconds']) {
    respond(false, 'That was quick. Please review your details and press Send request again.', [], 400);
}

$dir = storage_dir($CONFIG);

// Rate limit per IP address (hashed, never stored in clear).
$ipHash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '0') . $SECRET);
if ($dir !== null) {
    $rlFile = $dir . '/ratelimit.json';
    $now = time();
    $rl = is_file($rlFile) ? (json_decode((string) file_get_contents($rlFile), true) ?: []) : [];
    foreach ($rl as $k => $times) {
        $rl[$k] = array_values(array_filter((array) $times, fn($t) => $t > $now - 3600));
        if (!$rl[$k]) unset($rl[$k]);
    }
    if (count($rl[$ipHash] ?? []) >= $CONFIG['rate_limit_per_hour']) {
        respond(false, 'We have received several requests from this connection. Please try again in an hour.', [], 429);
    }
    $rl[$ipHash][] = $now;
    @file_put_contents($rlFile, json_encode($rl), LOCK_EX);
}

// Validate
$clean = static function (string $key, int $max): string {
    $v = trim((string) ($_POST[$key] ?? ''));
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
    return mb_substr($v, 0, $max);
};
$data = [
    'name'     => $clean('name', 120),
    'email'    => $clean('email', 160),
    'phone'    => $clean('phone', 40),
    'planning' => $clean('planning', 20),
    'city'     => $clean('city', 80),
    'start'    => $clean('start', 40),
    'budget'   => $clean('budget', 10),
    'message'  => $clean('message', 3000),
];
$errors = [];
if (mb_strlen($data['name']) < 2) $errors['name'] = 'Enter your name so we know who to reply to.';
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter an email address like name@example.com.';
if (!isset($D['planning_options'][$data['planning']])) $errors['planning'] = 'Choose what you are planning so the right company replies.';
if ($data['budget'] !== '' && !isset($D['budget_options'][$data['budget']])) $data['budget'] = '';
if ($data['phone'] !== '' && !preg_match('/^[0-9+().\-\s]{7,40}$/', $data['phone'])) $errors['phone'] = 'Enter a phone number using digits, spaces or + ( ) -.';

$materials = [];
$rawMats = json_decode((string) ($_POST['materials'] ?? '[]'), true);
if (is_array($rawMats)) {
    foreach ($rawMats as $m) {
        $k = is_array($m) ? (string) ($m['key'] ?? '') : '';
        if (isset($D['materials'][$k])) {
            $materials[] = ['key' => $k, 'name' => $D['materials'][$k]['name'], 'qty' => max(1, min(99, (int) ($m['qty'] ?? 1)))];
        }
    }
}

if ($errors) {
    respond(false, 'Check the highlighted fields and try again.', ['errors' => $errors], 422);
}

$planning = $D['planning_options'][$data['planning']];
$record = [
    'received_at' => gmdate('c'),
    'company'     => $planning['company'],
    'planning'    => $planning['label'],
    'name'        => $data['name'],
    'email'       => $data['email'],
    'phone'       => $data['phone'],
    'city'        => $data['city'],
    'start'       => $data['start'],
    'budget'      => $data['budget'] !== '' ? $D['budget_options'][$data['budget']] : '',
    'materials'   => $materials,
    'message'     => $data['message'],
    'ip_hash'     => substr($ipHash, 0, 16),
];

$stored = false;
if ($dir !== null) {
    $stored = @file_put_contents($dir . '/submissions.jsonl', json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX) !== false;
}

$mailed = false;
if ($CONFIG['mail_to'] !== '') {
    $host = preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $from = $CONFIG['mail_from'] !== '' ? $CONFIG['mail_from'] : 'no-reply@' . $host;
    $subject = 'New project inquiry: ' . $planning['label'] . ' (' . $planning['company'] . ')';
    $lines = [
        'Company:   ' . $record['company'],
        'Planning:  ' . $record['planning'],
        'Name:      ' . $record['name'],
        'Email:     ' . $record['email'],
        'Phone:     ' . ($record['phone'] ?: '-'),
        'City:      ' . ($record['city'] ?: '-'),
        'Start:     ' . ($record['start'] ?: '-'),
        'Budget:    ' . ($record['budget'] ?: '-'),
    ];
    if ($materials) {
        $lines[] = 'Materials: ' . implode(', ', array_map(fn($m) => $m['name'] . ' x' . $m['qty'], $materials));
    }
    $lines[] = '';
    $lines[] = $record['message'] ?: '(no message)';
    $headers = [
        'From: Aria Seif website <' . $from . '>',
        'Reply-To: ' . str_replace(["\r", "\n"], '', $record['email']),
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP',
    ];
    $mailed = @mail($CONFIG['mail_to'], '=?UTF-8?B?' . base64_encode($subject) . '?=', implode("\n", $lines), implode("\r\n", $headers));
}

if (!$stored && !$mailed) {
    respond(false, 'Your request could not be saved right now. Please try again in a few minutes.', [], 500);
}

// Only promise delivery to a company when a mailbox actually receives the notification.
$first = explode(' ', $record['name'])[0];
respond(true, $mailed
    ? 'Thank you, ' . $first . '. Your request has been sent to ' . $planning['company'] . '.'
    : 'Thank you, ' . $first . '. Your request for ' . $planning['company'] . ' has been received.');
