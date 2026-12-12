<?php
/*
 * Document head and the opening of <body>. Expects $PAGE:
 *   title, description, path ('' for home, else the page slug), preload (video key whose poster paints first, or null).
 * Optional: css and js (lists of the page's own files under assets/), cta ([label, href] for the header button).
 */
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
$base = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/';
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="en" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($PAGE['title']) ?></title>
<meta name="description" content="<?= e($PAGE['description']) ?>">
<?php if (!$CONFIG['indexable'] || $CONFIG['nmls'] === '' || !empty($PAGE['noindex'])): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<meta name="theme-color" content="#0b0c0d">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($PAGE['title']) ?>">
<meta property="og:description" content="<?= e($PAGE['description']) ?>">
<meta property="og:image" content="<?= e($base . 'assets/images/brand/og-cover.jpg') ?>">
<meta property="og:url" content="<?= e($base . $PAGE['path']) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= e(asset('images/brand/favicon.svg')) ?>" type="image/svg+xml">
<link rel="icon" href="<?= e(asset('images/brand/favicon-32.png')) ?>" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="<?= e(asset('images/brand/apple-touch-icon.png')) ?>">
<link rel="preload" href="assets/fonts/urbanist-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/urbanist-600.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/urbanist-300.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/urbanist-500.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/gilda-display-400.woff2" as="font" type="font/woff2" crossorigin>
<?php if (!empty($PAGE['preload'])): ?>
<link rel="preload" href="<?= e(asset('images/posters/' . $PAGE['preload'] . '.avif')) ?>" as="image" type="image/avif" media="(min-width: 641px)" fetchpriority="high">
<link rel="preload" href="<?= e(asset('images/posters/' . $PAGE['preload'] . '-m.avif')) ?>" as="image" type="image/avif" media="(max-width: 640px)" fetchpriority="high">
<?php endif; ?>
<?php if (($PAGE['id'] ?? '') === 'home'): /* hero cloud layers are CSS backgrounds; fetch them alongside the stylesheet */ ?>
<link rel="preload" href="assets/images/fx/cloud-low.webp" as="image" type="image/webp">
<link rel="preload" href="assets/images/fx/cloud-bank.webp" as="image" type="image/webp">
<?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php foreach ($PAGE['css'] ?? [] as $sheet): /* a page's own stylesheet (the lender's page) */ ?>
<link rel="stylesheet" href="<?= e(asset($sheet)) ?>">
<?php endforeach; ?>
<script src="<?= e(asset('js/head.js')) ?>"></script>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $D['site']['name'],
    'description' => $D['site']['description'],
    'areaServed' => 'Southern California',
    'founder' => ['@type' => 'Person', 'name' => 'Aria Seif', 'jobTitle' => 'Founder'],
    'subOrganization' => array_map(fn($c) => ['@type' => 'Organization', 'name' => $c['name']], array_slice($D['companies'], 1)),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
</head>
<body class="page-<?= e($PAGE['id']) ?>">
<?php readfile(dirname(__DIR__) . '/assets/icons/sprite.svg'); ?>
<a class="skip" href="#main">Skip to content</a>
<div class="cursor" aria-hidden="true"></div>
