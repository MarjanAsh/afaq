<?php
/* Local preview only: php -S localhost:8080 dev/router.php (from the project root). Mirrors the rules in .htaccess. */
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$root = dirname(__DIR__);
if (preg_match('#^/(inc|sections|dev|docs|media-masters|storage)(/|$)#', $path) || preg_match('#(^|/)\.#', $path)) {
    http_response_code(403);
    return true;
}
if (preg_match('#^/(aria-seif-group|american-alliance-construction|american-direct-lender|luxury-houses)$#', $path, $m)) {
    $_GET['c'] = $m[1];
    require $root . '/company.php';
    return true;
}
if ($path === '/founder') {
    require $root . '/founder.php';
    return true;
}
if ($path === '/' || $path === '/index.php') {
    require $root . '/index.php';
    return true;
}
if (is_file($root . $path)) {
    return false; // a real file: the built-in server sends it (PHP files run)
}
http_response_code(404);
echo 'Not found';
return true;
