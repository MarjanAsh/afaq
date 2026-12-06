<?php
/*
 * Homepage hero: one slide per company, in the client's order. The company name is the big line and
 * the verb (Design, Build, Finance, Acquire) is the small label above it (client, Dec 2026).
 */
$C = $D['companies'];
?>
<section class="hero" id="top" aria-roledescription="carousel" aria-label="<?= e($D['site']['name']) ?> companies" data-hero>
  <h1 class="sr-only"><?= e($D['site']['name']) ?>: luxury interiors and design, construction and remodeling, lending, and real estate in Southern California</h1>
  <div class="slides" data-slides>
    <?php foreach ($C as $i => $c): ?>
    <div class="slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide="<?= $i ?>" role="group" aria-roledescription="slide" aria-label="<?= $i + 1 ?> of <?= count($C) ?>: <?= e($c['name']) ?>"<?= $i ? ' aria-hidden="true"' : '' ?>>
      <div class="slide-media" data-media><?= bg_media($c['video'], 'slide', $i === 0, false, $i > 0) ?></div>
      <div class="slide-tint" aria-hidden="true"></div>
      <div class="slide-copy">
        <p class="slide-verb"><span class="slide-num"><?= sprintf('%02d', $i + 1) ?></span><span class="slide-rule" aria-hidden="true"></span><span><?= e($c['verb']) ?></span></p>
        <h2 class="slide-name<?= strlen($c['name']) > 18 ? ' is-long' : '' ?>"><?= e($c['name']) ?></h2>
        <p class="slide-desc"><?= e($c['caption']) ?></p>
        <a class="btn btn-primary slide-cta" href="<?= e(url($c['slug'])) ?>"><span>Explore<span class="sr-only"> <?= e($c['name']) ?></span></span><?= icon('arrow-right') ?></a>
      </div>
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
    <?php foreach ($C as $s => $c): ?>
    <button class="thumb<?= $s === 0 ? ' is-active' : '' ?>" type="button" data-thumb="<?= $s ?>" aria-pressed="<?= $s === 0 ? 'true' : 'false' ?>" aria-label="Show <?= e($c['name']) ?>">
      <?php $th = 'images/posters/' . $c['video'] . '-thumb'; ?>
      <img src="<?= e(asset($th . '.webp')) ?>"<?php if (is_file(dirname(__DIR__) . '/assets/' . $th . '-240.webp')): ?> srcset="<?= e(asset($th . '-240.webp')) ?> 240w, <?= e(asset($th . '.webp')) ?> 360w" sizes="(max-width: 640px) 80px, 260px"<?php endif; ?> alt="" width="400" height="400" decoding="async" fetchpriority="low">
      <span class="thumb-label" aria-hidden="true"><?= e($c['name']) ?></span>
    </button>
    <?php endforeach; ?>
  </div>

  <button class="hero-pause" type="button" data-pause aria-pressed="false">
    <span class="hero-pause-icon" aria-hidden="true"><?= icon('pause', 'i-pause') ?><?= icon('play', 'i-play') ?></span>
    <span class="sr-only" data-pause-label>Pause the slideshow</span>
  </button>

  <a class="hero-cue" href="#companies" data-cue>
    <span>Our businesses</span><span class="hero-cue-icon" aria-hidden="true"><?= icon('arrow-down') ?></span>
  </a>
</section>
