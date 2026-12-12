<?php
/* Top navigation and the full-screen menu. Client, Dec 2026: Founder and Start a project only; no Materials, no Track record. */
$isHome = $PAGE['id'] === 'home';
$onContact = $PAGE['path'] === $D['contact_slug'];
$homeHref = $isHome ? '#top' : url();
$startHref = $onContact ? '#contact' : url($D['contact_slug'], 'contact');
$bizHref = $isHome ? '#companies' : url('', 'companies');
// A page may name its own header button (the lender's page: Apply for Loan); the menu keeps Start a project.
[$ctaLabel, $ctaHref] = $PAGE['cta'] ?? ['Start a project', $startHref];
?>
<header class="nav" data-nav>
  <div class="nav-left">
    <a class="logo" href="<?= e($homeHref) ?>"<?= $isHome ? ' data-home' : '' ?>><?= e($D['site']['name']) ?></a>
    <span class="nav-divider" aria-hidden="true"></span>
    <div class="nav-drop" data-drop>
      <button class="nav-drop-btn" type="button" aria-expanded="false" aria-controls="nav-companies">Companies <?= icon('caret-down', 'i-xs') ?></button>
      <div class="nav-drop-panel" id="nav-companies" hidden>
        <?php foreach ($D['companies'] as $c): ?>
        <a href="<?= e(url($c['slug'])) ?>"<?= $PAGE['path'] === $c['slug'] ? ' aria-current="page"' : '' ?>><span><?= e($c['name']) ?></span><small><?= e($c['verb']) ?></small></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <nav class="nav-center" aria-label="Main">
    <a href="<?= e(url('founder')) ?>"<?= $PAGE['path'] === 'founder' ? ' aria-current="page"' : '' ?>>Founder</a>
  </nav>
  <div class="nav-right">
    <a class="nav-cta" href="<?= e($ctaHref) ?>" data-cta><span><?= e($ctaLabel) ?></span><?= icon('arrow-up-right', 'i-xs') ?></a>
    <button class="nav-pill" type="button" aria-expanded="false" aria-controls="menu" data-menu-open>
      <?= icon('list') ?>
      <span class="nav-avatar"><img src="<?= e(asset('images/founder/aria-avatar.webp')) ?>" alt="" width="44" height="44"></span>
      <span class="sr-only">Open menu</span>
    </button>
  </div>
</header>

<div class="menu" id="menu" role="dialog" aria-modal="true" aria-label="Menu" hidden data-menu>
  <div class="menu-inner">
    <div class="menu-top">
      <a class="logo" href="<?= e($homeHref) ?>" data-menu-link><?= e($D['site']['name']) ?></a>
      <button class="round-btn" type="button" data-menu-close aria-label="Close menu"><?= icon('x') ?></button>
    </div>
    <nav class="menu-links" aria-label="Menu">
      <a href="<?= e($bizHref) ?>" data-menu-link>Our businesses</a>
      <a href="<?= e(url('founder')) ?>" data-menu-link>Founder</a>
      <a href="<?= e($startHref) ?>" data-menu-link>Start a project</a>
    </nav>
    <ul class="menu-companies">
      <?php foreach ($D['companies'] as $c): ?><li><a href="<?= e(url($c['slug'])) ?>" data-menu-link><?= e($c['name']) ?></a><span><?= e($c['caption']) ?></span></li><?php endforeach; ?>
    </ul>
  </div>
</div>
