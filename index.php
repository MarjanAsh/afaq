<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
$D = require __DIR__ . '/inc/data.php';
$C = $D['companies'];
$token = form_token($SECRET);
$sent = isset($_GET['sent']);
$err  = isset($_GET['error']) ? (string) $_GET['error'] : '';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base = $scheme . '://' . $host . '/';
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="en" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($CONFIG['site_title']) ?></title>
<meta name="description" content="<?= e($CONFIG['description']) ?>">
<?php if (!$CONFIG['indexable'] || $CONFIG['nmls'] === ''): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<meta name="theme-color" content="#0b0c0d">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($CONFIG['site_title']) ?>">
<meta property="og:description" content="<?= e($CONFIG['description']) ?>">
<meta property="og:image" content="<?= e($base . 'assets/img/og-cover.jpg') ?>">
<meta property="og:url" content="<?= e($base) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
<link rel="icon" href="<?= e(asset('img/favicon-32.png')) ?>" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<link rel="preload" href="assets/fonts/urbanist-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/urbanist-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/gilda-display-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(asset('img/acquire-poster.webp')) ?>" as="image" media="(min-width: 641px)" fetchpriority="high">
<link rel="preload" href="<?= e(asset('img/acquire-poster-m.webp')) ?>" as="image" media="(max-width: 640px)" fetchpriority="high">
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<script src="<?= e(asset('js/head.js')) ?>"></script>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Aria Seif Group',
    'description' => $CONFIG['description'],
    'areaServed' => 'Southern California',
    'founder' => ['@type' => 'Person', 'name' => 'Aria Seif', 'jobTitle' => 'Founder'],
    'subOrganization' => array_map(fn($c) => ['@type' => 'Organization', 'name' => $c['name']], array_slice($C, 0, 3)),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
</head>
<body>
<?php require __DIR__ . '/inc/sprite.svg.php'; ?>
<a class="skip" href="#main">Skip to content</a>
<div class="cursor" aria-hidden="true"></div>

<header class="nav" data-nav>
  <div class="nav-left">
    <a class="logo" href="#top" data-home>Aria Seif</a>
    <span class="nav-divider" aria-hidden="true"></span>
    <div class="nav-drop" data-drop>
      <button class="nav-drop-btn" type="button" aria-expanded="false" aria-controls="nav-companies">Companies <?= icon('caret-down', 'i-xs') ?></button>
      <div class="nav-drop-panel" id="nav-companies" hidden>
        <?php foreach ($C as $c): ?>
        <a href="#<?= e($c['anchor']) ?>"><span><?= e($c['name']) ?></span><small><?= e($c['verb']) ?></small></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <nav class="nav-center" aria-label="Sections">
    <a href="#founder">Founder</a>
    <a href="#materials">Materials</a>
    <a href="#record">Track record</a>
  </nav>
  <div class="nav-right">
    <a class="nav-cta" href="#contact" data-cta>Start a project</a>
    <button class="nav-pill" type="button" aria-expanded="false" aria-controls="menu" data-menu-open>
      <?= icon('list') ?>
      <span class="nav-avatar"><img src="<?= e(asset('img/aria-avatar.webp')) ?>" alt="" width="44" height="44"></span>
      <span class="sr-only">Open menu</span>
    </button>
  </div>
</header>

<main id="main">

<section class="hero" id="top" aria-roledescription="carousel" aria-label="Aria Seif companies" data-hero>
  <h1 class="sr-only">Aria Seif: real estate investment, residential lending, luxury construction and design in Southern California</h1>
  <div class="slides" data-slides>
    <?php foreach ($C as $i => $c): ?>
    <div class="slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide="<?= $i ?>" role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= count($C) ?>: <?= e($c['name']) ?>"<?= $i ? ' aria-hidden="true"' : '' ?>>
      <div class="slide-media" data-media>
        <picture>
          <source media="(max-width: 640px)" srcset="<?= e(asset('img/' . $c['video'] . '-poster-m.webp')) ?>">
          <img class="slide-poster" src="<?= e(asset('img/' . $c['video'] . '-poster.webp')) ?>" alt="" width="1600" height="900"<?= $i === 0 ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
        </picture>
        <video class="slide-video" muted playsinline loop preload="none" tabindex="-1" aria-hidden="true"
               data-src-d="<?= e(asset('video/' . $c['video'] . '-1280.mp4')) ?>"
               data-src-m="<?= e(asset('video/' . $c['video'] . '-540x960.mp4')) ?>"></video>
      </div>
      <div class="slide-tint" aria-hidden="true"></div>
      <p class="slide-title t-<?= e($c['video']) ?>" aria-hidden="true"><span class="w"><span class="wi"><?= e(strtoupper($c['verb'])) ?></span></span></p>
      <p class="slide-sub"><span class="slide-sub-name"><?= e($c['name']) ?></span><span class="slide-sub-desc"><?= e($c['caption']) ?></span></p>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="mist" data-mist aria-hidden="true"></div>
  <div class="clouds-top" data-clouds-top aria-hidden="true"><div class="cloud"></div></div>
  <div class="clouds" data-clouds aria-hidden="true"><div class="cloud cloud-back"></div><div class="cloud cloud-front"></div></div>
  <div class="hero-fade" aria-hidden="true"></div>

  <div class="rail" data-rail>
    <span class="ring ring-inner" aria-hidden="true"></span>
    <span class="ring ring-outer" aria-hidden="true"></span>
    <span class="connector" aria-hidden="true"></span>
    <div class="caption" data-caption>
      <span class="caption-bar" aria-hidden="true"></span>
      <div class="caption-text">
        <p class="caption-title" data-caption-title><?= e($C[0]['name']) ?></p>
        <p class="caption-desc" data-caption-desc><?= e($C[0]['caption']) ?></p>
      </div>
    </div>
    <?php for ($t = 0; $t < count($C); $t++): $s = count($C) - 1 - $t; $c = $C[$s]; ?>
    <button class="thumb<?= $s === 0 ? ' is-active' : '' ?>" type="button" data-thumb="<?= $s ?>" aria-pressed="<?= $s === 0 ? 'true' : 'false' ?>" aria-label="Show <?= e($c['name']) ?>">
      <img src="<?= e(asset('img/thumb-' . $c['video'] . '.webp')) ?>" alt="" width="400" height="400">
    </button>
    <?php endfor; ?>
  </div>

  <button class="hero-pause" type="button" data-pause aria-pressed="false">
    <span class="hero-pause-icon" aria-hidden="true"><?= icon('pause', 'i-pause') ?><?= icon('play', 'i-play') ?></span>
    <span class="sr-only" data-pause-label>Pause the slideshow</span>
  </button>

  <div class="intent" role="group" aria-label="Start a project" data-intent>
    <button class="field field-wide is-raised" type="button" data-field="planning" aria-haspopup="dialog" aria-expanded="false" aria-controls="pop-planning">
      <?= icon('compass', 'field-icon') ?>
      <span class="field-text"><span class="field-label" data-label>Your project</span><span class="field-sub" data-sub>Choose a service</span></span>
    </button>
    <button class="field" type="button" data-field="city" aria-haspopup="dialog" aria-expanded="false" aria-controls="pop-city">
      <?= icon('map-pin', 'field-icon') ?>
      <span class="field-text"><span class="field-label" data-label>City</span><span class="field-sub" data-sub>Add a city</span></span>
    </button>
    <button class="field" type="button" data-field="start" aria-haspopup="dialog" aria-expanded="false" aria-controls="pop-start">
      <?= icon('calendar-blank', 'field-icon') ?>
      <span class="field-text"><span class="field-label" data-label>Start</span><span class="field-sub" data-sub>Add a month</span></span>
    </button>
    <button class="field" type="button" data-field="budget" aria-haspopup="dialog" aria-expanded="false" aria-controls="pop-budget">
      <?= icon('wallet', 'field-icon') ?>
      <span class="field-text"><span class="field-label" data-label>Budget</span><span class="field-sub" data-sub>Add a range</span></span>
    </button>
    <button class="send" type="button" data-send aria-label="Start a project"><?= icon('paper-plane-tilt') ?><span class="send-text">Start a project</span></button>

    <div class="pop pop-planning" id="pop-planning" role="dialog" aria-label="Choose a service" hidden data-pop="planning">
      <ul class="opt-list">
        <?php foreach ($D['planning_options'] as $k => $o): ?>
        <li><button type="button" class="opt" data-value="<?= e($k) ?>" aria-pressed="false"><span class="opt-label"><?= e($o['label']) ?></span><span class="opt-sub"><?= e($o['company']) ?></span></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="pop pop-city" id="pop-city" role="dialog" aria-label="Property city" hidden data-pop="city">
      <label class="pop-input"><?= icon('map-pin') ?><span class="sr-only">City</span><input type="text" placeholder="Type a city" autocomplete="address-level2" autocapitalize="words" enterkeyhint="done" data-city-input></label>
      <ul class="opt-list opt-cities" data-city-list>
        <?php foreach (array_slice($D['cities'], 0, 12) as $city): ?>
        <li><button type="button" class="opt opt-city" data-value="<?= e($city) ?>" aria-pressed="false"><span class="opt-label"><?= e($city) ?></span></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="pop pop-start" id="pop-start" role="dialog" aria-label="Target start month" hidden data-pop="start">
      <div class="cal-head">
        <button type="button" class="cal-nav" data-cal-prev aria-label="Earlier months"><?= icon('caret-left') ?></button>
        <p class="cal-year" data-cal-year aria-live="polite"></p>
        <button type="button" class="cal-nav" data-cal-next aria-label="Later months"><?= icon('caret-right') ?></button>
      </div>
      <div class="cal-grid" data-cal-grid></div>
      <button type="button" class="cal-flex" data-cal-flex>I'm flexible</button>
    </div>
    <div class="pop pop-budget" id="pop-budget" role="dialog" aria-label="Estimated budget" hidden data-pop="budget">
      <ul class="opt-list">
        <?php foreach ($D['budget_options'] as $k => $label): ?>
        <li><button type="button" class="opt" data-value="<?= e($k) ?>" aria-pressed="false"><span class="opt-label"><?= e($label) ?></span></button></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<section class="founder" id="founder" aria-labelledby="founder-title">
  <div class="founder-grid">
    <figure class="founder-portrait" data-reveal>
      <img src="<?= e(asset('img/aria-portrait.webp')) ?>" srcset="<?= e(asset('img/aria-portrait-sm.webp')) ?> 600w, <?= e(asset('img/aria-portrait.webp')) ?> 1000w" sizes="(max-width: 1000px) 90vw, 36vw" alt="Aria Seif in a dark suit" width="1000" height="1498" loading="lazy">
    </figure>
    <div class="founder-copy">
      <h2 class="h-display" id="founder-title" data-reveal>Meet Aria Seif</h2>
      <p class="founder-roles" data-reveal><?= slash_list($D['founder']['roles']) ?></p>
      <p class="founder-tagline" data-reveal><?= e($D['founder']['tagline']) ?></p>
      <div class="founder-body" data-reveal>
        <?php foreach ($D['founder']['body'] as $p): ?><p><?= tie_last($p) ?></p><?php endforeach; ?>
      </div>
      <dl class="plate" data-reveal>
        <?php foreach ($D['founder']['facts'] as [$label, $value]): ?>
        <div class="plate-row"><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>

<section class="companies" id="companies" aria-labelledby="companies-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="companies-title">Our businesses</h2>
    <p class="sec-lead">Four companies, each handling one stage of a property's life, all led by Aria Seif.</p>
  </header>
  <div class="stack" data-stack>
    <?php foreach ($C as $i => $c): ?>
    <article class="chapter chapter--<?= e($c['key']) ?>" id="<?= e($c['anchor']) ?>" aria-labelledby="co-<?= $i ?>" data-company>
      <div class="chapter-media" aria-hidden="true">
        <picture>
          <source media="(max-width: 640px)" srcset="<?= e(asset('img/' . $c['video'] . '-poster-m.webp')) ?>">
          <img class="chapter-poster" src="<?= e(asset('img/' . $c['video'] . '-poster.webp')) ?>" alt="" width="1600" height="900" loading="lazy">
        </picture>
        <video class="chapter-video" muted playsinline loop preload="none" tabindex="-1"
               data-src-d="<?= e(asset('video/' . $c['video'] . '-1280.mp4')) ?>"
               data-src-m="<?= e(asset('video/' . $c['video'] . '-540x960.mp4')) ?>" data-lazy-video></video>
      </div>
      <div class="chapter-shade" aria-hidden="true"></div>
      <!-- impeccable-disable-next-line low-contrast -- decorative 14% watermark echoing the hero verb; the company name below is the readable heading -->
      <p class="chapter-verb" aria-hidden="true"><?= e(strtoupper($c['verb'])) ?></p>
      <div class="chapter-body">
        <h3 class="chapter-name" id="co-<?= $i ?>"><?= e($c['name']) ?></h3>
        <p class="chapter-tags"><?= slash_list($c['tags']) ?></p>
        <p class="chapter-text"><?= e($c['text']) ?></p>
        <details class="chapter-more">
          <summary><span><?= e($c['list_label']) ?></span><?= icon('plus', 'i-more') ?></summary>
          <ul class="chapter-list">
            <?php foreach ($c['list'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
          </ul>
        </details>
        <p class="chapter-licence"><?= icon($c['icon']) ?><span><?= nw_ids($c['licence']) ?><?php if ($c['key'] === 'finance'): ?>. <?php if ($CONFIG['nmls'] !== ''): ?><span class="nw">NMLS #<?= e($CONFIG['nmls']) ?></span><?php else: ?><span class="pending">NMLS ID pending</span><?php endif; ?><?php endif; ?></span></p>
        <a class="btn btn-line" href="#contact" data-preset="<?= e($c['key']) ?>"><?= e($c['cta']) ?> <?= icon('arrow-right') ?></a>
      </div>
      <?php if (!empty($c['lifecycle'])): ?>
      <ol class="lifecycle" aria-label="The A-to-Z approach">
        <?php foreach ($c['lifecycle'] as $step): ?><li><?= e($step) ?></li><?php endforeach; ?>
      </ol>
      <?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="materials" id="materials" aria-labelledby="materials-title">
  <div class="band">
    <video class="band-video" muted playsinline loop preload="none" tabindex="-1" aria-hidden="true" poster="<?= e(asset('img/quarry-poster.webp')) ?>"
           data-src-d="<?= e(asset('video/quarry-1280.mp4')) ?>" data-src-m="<?= e(asset('video/quarry-540x960.mp4')) ?>" data-lazy-video></video>
    <div class="band-shade" aria-hidden="true"></div>
    <div class="band-copy" data-reveal>
      <h2 class="h-display" id="materials-title">International architectural materials</h2>
      <p>Aria sources and imports specialty architectural products and luxury construction materials directly from international manufacturers, then specifies them for each residential project.</p>
    </div>
  </div>
  <div class="materials-body">
    <div class="materials-head" data-reveal>
      <p class="materials-note">Buying direct removes the distributor margin and keeps specifications, finishes and performance standards under his control on every project.</p>
      <a class="pill" href="#contact" data-request-pill>Your request <span class="pill-count" data-request-count>0</span></a>
    </div>
    <ul class="cards" data-cards>
      <?php $n = 0; foreach ($D['materials'] as $key => $m): ?>
      <li class="card" data-card="<?= e($key) ?>" data-reveal style="--col: <?= $n % 4 ?>">
        <button class="card-open" type="button" data-open="<?= e($key) ?>" aria-haspopup="dialog">
          <img class="card-img" src="<?= e(asset('img/mat-' . $key . '.webp')) ?>" alt="<?= e($m['alt']) ?>" width="700" height="924" loading="lazy">
          <span class="card-shade" aria-hidden="true"></span>
          <span class="card-text"><span class="card-name"><?= e($m['name']) ?></span><span class="card-short"><?= e($m['short']) ?></span></span>
        </button>
        <button class="heart" type="button" data-heart="<?= e($key) ?>" aria-pressed="false" aria-label="Add <?= e($m['name']) ?> to your request"><?= icon('heart', 'i-heart') ?><?= icon('heart-fill', 'i-heart-fill') ?></button>
      </li>
      <?php $n++; endforeach; ?>
    </ul>
  </div>
</section>

<section class="record" id="record" aria-labelledby="record-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="record-title">Realized outcomes</h2>
    <p class="sec-lead">Selected partnered projects with purchase and sale figures, as reported in Aria Seif's 2025 operating background.</p>
  </header>
  <div class="ledger-wrap" data-reveal>
    <table class="ledger">
      <caption class="sr-only">Purchase and outcome figures for selected partnered projects</caption>
      <thead>
        <tr><th scope="col">Project</th><th scope="col">Purchased</th><th scope="col" class="lg-arrow-col"><span class="sr-only">to</span></th><th scope="col">Outcome</th></tr>
      </thead>
      <tbody>
        <?php foreach ($D['outcomes'] as $o): ?>
        <tr>
          <th scope="row"><span class="lg-place"><?= e($o['place']) ?></span><span class="lg-type"><?= e($o['type']) ?></span></th>
          <td><span class="lg-value"><?= e($o['from'][1]) ?></span><span class="lg-year"><?= $o['from'][2] !== '' ? e($o['from'][2]) : '&nbsp;' ?></span></td>
          <td class="lg-arrow" aria-hidden="true"><?= icon('arrow-right') ?></td>
          <td><span class="lg-label"><?= e($o['to'][0]) ?></span><span class="lg-value"><?= e($o['to'][1]) ?></span><span class="lg-year"><?= $o['to'][2] !== '' ? e($o['to'][2]) : '&nbsp;' ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="built">
    <p class="built-lead" data-reveal><span class="num">32</span> project sites in <span class="num">23</span> Southern California cities across 2024 and 2025.</p>
    <?php $outcomeCities = array_column($D['outcomes'], 'place'); ?>
    <ul class="cities" aria-label="Cities with projects" data-reveal>
      <?php foreach ($D['cities'] as $city): ?><li<?= in_array($city, $outcomeCities, true) ? ' class="is-outcome"' : '' ?>><?= e($city) ?></li><?php endforeach; ?>
    </ul>
    <p class="cities-key" data-reveal>Cities in white have an outcome listed&nbsp;above.</p>
  </div>
</section>

<section class="vision" id="vision" aria-labelledby="vision-title">
  <video class="vision-video" muted playsinline loop preload="none" tabindex="-1" aria-hidden="true" poster="<?= e(asset('img/vision-poster.webp')) ?>"
         data-src-d="<?= e(asset('video/vision-1280.mp4')) ?>" data-src-m="<?= e(asset('video/vision-540x960.mp4')) ?>" data-lazy-video></video>
  <div class="vision-shade" aria-hidden="true"></div>
  <div class="vision-copy">
    <h2 class="sr-only" id="vision-title">The vision</h2>
    <blockquote class="vision-quote" data-reveal><p><?= tie_last($D['vision']['quote']) ?></p></blockquote>
    <p class="vision-close" data-reveal><?= tie_last($D['vision']['close']) ?></p>
    <p class="vision-by" data-reveal><img src="<?= e(asset('img/aria-avatar.webp')) ?>" alt="" width="40" height="40" loading="lazy"><span>Aria Seif</span></p>
  </div>
</section>

<section class="contact" id="contact" aria-labelledby="contact-title">
  <div class="contact-grid">
    <div class="contact-intro">
      <h2 class="h-display" id="contact-title" data-reveal>Start a project</h2>
      <p class="contact-lead" data-reveal>Tell us about the property, the loan or the build. Your inquiry goes to the company that handles that stage.</p>
      <figure class="contact-portrait" data-reveal>
        <img src="<?= e(asset('img/aria-desk.webp')) ?>" alt="Aria Seif at his desk" width="900" height="1352" loading="lazy">
      </figure>
      <ul class="contact-meta" data-reveal>
        <li><?= icon('map-pin') ?><span>Southern California</span></li>
        <?php if ($CONFIG['public_phone'] !== ''): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $CONFIG['public_phone'])) ?>"><?= e($CONFIG['public_phone']) ?></a></li><?php endif; ?>
        <?php if ($CONFIG['public_email'] !== ''): ?><li><?= icon('envelope-simple') ?><a href="mailto:<?= e($CONFIG['public_email']) ?>"><?= e($CONFIG['public_email']) ?></a></li><?php endif; ?>
        <?php if ($CONFIG['public_phone'] === '' && $CONFIG['public_email'] === ''): ?><li class="pending"><?= icon('phone') ?><span>Phone and email to be confirmed</span></li><?php endif; ?>
      </ul>
    </div>

    <form class="form" method="post" action="contact.php" novalidate data-form>
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <p class="form-note">Name, email and what you are planning are required. Everything else helps us prepare.</p>
      <div class="hp" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <div class="form-row two">
        <div class="f"><label for="f-name">Full name</label><input id="f-name" name="name" type="text" autocomplete="name" autocapitalize="words" enterkeyhint="next" required maxlength="120" aria-describedby="e-name"><p class="f-err" id="e-name" hidden>Enter your name so we know who to reply to.</p></div>
        <div class="f"><label for="f-email">Email</label><input id="f-email" name="email" type="email" autocomplete="email" autocapitalize="none" autocorrect="off" spellcheck="false" enterkeyhint="next" required maxlength="160" aria-describedby="e-email"><p class="f-err" id="e-email" hidden>Enter an email address like name@example.com.</p></div>
      </div>
      <div class="form-row two">
        <div class="f"><label for="f-phone">Phone</label><input id="f-phone" name="phone" type="tel" autocomplete="tel" enterkeyhint="next" maxlength="40"></div>
        <div class="f"><label for="f-planning">What are you planning?</label>
          <div class="select"><select id="f-planning" name="planning" required aria-describedby="e-planning">
            <option value="">Choose a service</option>
            <?php foreach ($D['planning_options'] as $k => $o): ?><option value="<?= e($k) ?>"><?= e($o['label']) ?></option><?php endforeach; ?>
          </select><?= icon('caret-down') ?></div>
          <p class="f-err" id="e-planning" hidden>Choose what you are planning so the right company replies.</p>
          <p class="f-hint" data-route-hint aria-live="polite"></p>
        </div>
      </div>
      <div class="form-row three">
        <div class="f"><label for="f-city">Property city</label><input id="f-city" name="city" type="text" maxlength="80" list="city-list" autocomplete="address-level2" autocapitalize="words" enterkeyhint="next">
          <datalist id="city-list"><?php foreach ($D['cities'] as $city): ?><option value="<?= e($city) ?>"><?php endforeach; ?></datalist></div>
        <div class="f"><label for="f-start">Target start</label><input id="f-start" name="start" type="text" maxlength="40" placeholder="e.g. March 2027" enterkeyhint="next"></div>
        <div class="f"><label for="f-budget">Budget</label>
          <div class="select"><select id="f-budget" name="budget"><option value="">Choose</option>
            <?php foreach ($D['budget_options'] as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?>
          </select><?= icon('caret-down') ?></div></div>
      </div>
      <div class="f f-materials" data-form-materials hidden>
        <p class="f-label">Materials in your request</p>
        <ul class="chips" data-chips></ul>
      </div>
      <input type="hidden" name="materials" value="" data-materials-input>
      <div class="f"><label for="f-message">Project details</label><textarea id="f-message" name="message" rows="5" maxlength="3000" placeholder="Address or neighborhood, scope, timing, anything we should know."></textarea></div>
      <p class="form-consent">By submitting, you consent to be contacted by our team for follow-up and related communications.</p>
      <div class="form-foot">
        <button class="btn btn-primary" type="submit" data-submit><span class="btn-label">Send request</span><?= icon('circle-notch', 'i-spin') ?></button>
        <p class="form-status" role="status" aria-live="polite" data-status><?php if ($sent): ?>Thank you. Your request has been received.<?php elseif ($err !== ''): ?>Something went wrong sending your request. Please check the fields and try again.<?php endif; ?></p>
      </div>
    </form>
  </div>
</section>

</main>

<footer class="footer">
  <p class="footer-mark">Aria Seif</p>
  <p class="footer-tag">Real estate, lending, construction and design across Southern California.</p>
  <div class="footer-cols">
    <div class="footer-col">
      <h3>Companies</h3>
      <ul>
        <li><a href="#luxury-houses">Luxury Houses</a><span>DRE #<?= e($CONFIG['dre']) ?></span></li>
        <li><a href="#american-direct-lender">American Direct Lender</a><span>Equal Housing Opportunity. <?php if ($CONFIG['nmls'] !== ''): ?>NMLS #<?= e($CONFIG['nmls']) ?><?php else: ?>NMLS ID pending<?php endif; ?></span></li>
        <li><a href="#american-alliance-construction">American Alliance Construction</a><span>CA Lic. #<?= e($CONFIG['cslb']) ?></span></li>
        <li><a href="#aria-seif-group">Aria Seif Group</a><span>Consulting, design and advisory</span></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>On this page</h3>
      <ul>
        <li><a href="#founder">Founder</a></li>
        <li><a href="#companies">Our businesses</a></li>
        <li><a href="#materials">Materials</a></li>
        <li><a href="#record">Track record</a></li>
        <li><a href="#vision">Vision</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Contact</h3>
      <ul>
        <li><span>Based in Southern California</span></li>
        <?php if ($CONFIG['public_phone'] === '' && $CONFIG['public_email'] === ''): ?><li><span>Phone and email to be confirmed</span></li><?php endif; ?>
        <?php if ($CONFIG['public_phone'] !== ''): ?><li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $CONFIG['public_phone'])) ?>"><?= e($CONFIG['public_phone']) ?></a></li><?php endif; ?>
        <?php if ($CONFIG['public_email'] !== ''): ?><li><a href="mailto:<?= e($CONFIG['public_email']) ?>"><?= e($CONFIG['public_email']) ?></a></li><?php endif; ?>
        <li><a href="#contact">Start a project</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-base">
    <p>&copy; <?= date('Y') ?> Aria Seif Group. All rights reserved.</p>
    <p>Footage and photography are illustrative stock from Mixkit, Coverr and Burst.</p>
  </div>
</footer>

<div class="detail" id="detail" role="dialog" aria-modal="false" aria-labelledby="detail-title" hidden data-detail>
  <div class="detail-band" aria-hidden="true"></div>
  <div class="detail-scroll" data-detail-scroll>
    <div class="detail-wrap">
      <div class="detail-top">
        <nav class="crumbs" aria-label="Breadcrumb">
          <span class="nw"><a href="#top" data-detail-home>Home</a><span class="crumb-sep" aria-hidden="true">&rsaquo;</span></span>
          <span class="nw"><a href="#materials" data-detail-close>Materials</a><span class="crumb-sep" aria-hidden="true">&rsaquo;</span></span>
          <span aria-current="page" data-d-crumb></span>
        </nav>
        <button class="round-btn detail-close" type="button" data-detail-close aria-label="Close materials detail"><?= icon('x') ?></button>
      </div>
      <div class="detail-grid">
        <div class="detail-left">
          <div class="detail-main" data-d-main>
            <img class="d-lo" alt="" data-d-lo>
            <img class="d-hi" alt="" data-d-hi>
            <button class="heart" type="button" data-d-heart aria-pressed="false" aria-label="Add to your request"><?= icon('heart', 'i-heart') ?><?= icon('heart-fill', 'i-heart-fill') ?></button>
          </div>
          <div class="detail-thumbs" data-d-thumbs data-dstagger></div>
        </div>
        <div class="detail-right">
          <h2 class="detail-name" id="detail-title" data-d-name data-dstagger></h2>
          <p class="detail-host" data-dstagger>Sourced by <img src="<?= e(asset('img/aria-avatar.webp')) ?>" alt="" width="20" height="20"> <span>Aria Seif</span></p>
          <h3 class="detail-h" data-d-about-h data-dstagger></h3>
          <p class="detail-about" data-d-about data-dstagger></p>
          <div class="request-card" data-dstagger>
            <p class="rq-price">Quoted per project</p>
            <p class="rq-sub">Direct import pricing, confirmed after specification</p>
            <div class="rq-box">
              <label class="rq-field"><span>Project city</span><input type="text" maxlength="80" placeholder="Add city" data-d-city list="city-list" autocapitalize="words" enterkeyhint="next"></label>
              <label class="rq-field"><span>Target start</span><input type="text" maxlength="40" placeholder="Add month" data-d-start enterkeyhint="done"></label>
            </div>
            <div class="rq-qty">
              <span data-d-unit>Openings</span>
              <div class="stepper">
                <button type="button" class="step" data-d-minus aria-label="Decrease quantity"><?= icon('minus') ?></button>
                <output data-d-qty aria-live="polite">1</output>
                <button type="button" class="step" data-d-plus aria-label="Increase quantity"><?= icon('plus') ?></button>
              </div>
            </div>
            <button class="btn btn-primary btn-request" type="button" data-d-add><?= icon('check', 'i-check') ?><span data-d-add-label>Add to request</span></button>
          </div>
          <p class="advantages" data-dstagger>Imported direct, with no intermediaries in the price. Specifications, finishes and performance standards stay under Aria's control, so quality holds from one project to the next.</p>
          <h3 class="detail-h" data-dstagger>What we source</h3>
          <ul class="includes" data-d-includes data-dstagger></ul>
        </div>
      </div>
      <section class="detail-more" aria-labelledby="more-title" data-dstagger>
        <h3 class="detail-h" id="more-title">More materials</h3>
        <ul class="cards cards-more" data-d-more></ul>
      </section>
    </div>
  </div>
</div>

<div class="menu" id="menu" role="dialog" aria-modal="true" aria-label="Menu" hidden data-menu>
  <div class="menu-inner">
    <div class="menu-top">
      <a class="logo" href="#top" data-menu-link>Aria Seif</a>
      <button class="round-btn" type="button" data-menu-close aria-label="Close menu"><?= icon('x') ?></button>
    </div>
    <nav class="menu-links" aria-label="Menu">
      <a href="#companies" data-menu-link>Our businesses</a>
      <a href="#founder" data-menu-link>Founder</a>
      <a href="#materials" data-menu-link>Materials</a>
      <a href="#record" data-menu-link>Track record</a>
      <a href="#vision" data-menu-link>Vision</a>
      <a href="#contact" data-menu-link>Start a project</a>
    </nav>
    <ul class="menu-companies">
      <?php foreach ($C as $c): ?><li><a href="#<?= e($c['anchor']) ?>" data-menu-link><?= e($c['name']) ?></a><span><?= e($c['verb']) ?></span></li><?php endforeach; ?>
    </ul>
  </div>
</div>

<script id="site-data" type="application/json"><?= json_encode([
    'companies' => array_map(fn($c) => ['key' => $c['key'], 'name' => $c['name'], 'caption' => $c['caption']], $C),
    'planning'  => $D['planning_options'],
    'budget'    => $D['budget_options'],
    'cities'    => $D['cities'],
    'materials' => array_map(fn($k, $m) => [
        'key' => $k, 'name' => $m['name'], 'short' => $m['short'], 'about' => $m['about'], 'unit' => $m['unit'], 'alt' => $m['alt'],
        'card' => asset('img/mat-' . $k . '.webp'), 'large' => asset('img/mat-' . $k . '-lg.webp'),
        'gallery' => array_map(fn($g) => ['thumb' => asset('img/x-' . $g . '.webp'), 'large' => asset('img/x-' . $g . '-lg.webp')], $m['gallery']),
        'includes' => $m['includes'],
    ], array_keys($D['materials']), $D['materials']),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</body>
</html>
