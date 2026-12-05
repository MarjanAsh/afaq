<?php
/*
 * The block that differs per company. Every figure and line here is taken from inc/data.php
 * (the client's own text and Aria Seif's operating background); nothing is added to it.
 */
$key = $company['key'];
?>
<?php if ($key === 'design'): ?>
<section class="co-feature co-feature--flow" aria-labelledby="feature-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="feature-title">The A-to-Z approach</h2>
    <p class="sec-lead">One team guides the complete property lifecycle, from the purchase to the sale.</p>
  </header>
  <ol class="co-flow">
    <?php foreach ($company['lifecycle'] as $i => $step): ?>
    <li data-reveal style="--col: <?= $i ?>"><span class="co-flow-num"><?= sprintf('%02d', $i + 1) ?></span><span class="co-flow-dot" aria-hidden="true"></span><span class="co-flow-text"><?= e($step) ?></span></li>
    <?php endforeach; ?>
  </ol>
</section>

<?php elseif ($key === 'build'): ?>
<section class="co-feature co-feature--built" aria-labelledby="feature-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="feature-title">Built across Southern California</h2>
    <p class="sec-lead">Figures from Aria Seif's 2024 and 2025 project lists.</p>
  </header>
  <dl class="co-stats">
    <div data-reveal style="--col: 0"><dt>Residential projects executed in 2025</dt><dd><span data-count>22+</span></dd></div>
    <div data-reveal style="--col: 1"><dt>Project sites in 2024 and 2025</dt><dd><span data-count>32</span></dd></div>
    <div data-reveal style="--col: 2"><dt>Southern California cities</dt><dd><span data-count><?= count($D['cities']) ?></span></dd></div>
    <div data-reveal style="--col: 3"><dt>California contractor license</dt><dd class="co-stat-id">#1112370</dd></div>
  </dl>
  <ul class="cities" aria-label="Cities with projects" data-reveal>
    <?php foreach ($D['cities'] as $city): ?><li><?= e($city) ?></li><?php endforeach; ?>
  </ul>
</section>

<?php elseif ($key === 'finance'): ?>
<section class="co-feature co-feature--programs" aria-labelledby="feature-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="feature-title">From full documentation to Non-QM</h2>
    <p class="sec-lead">Traditional loans, and programs designed for borrowers with more complex financial profiles.</p>
  </header>
  <div class="co-programs">
    <article class="co-program" data-reveal style="--col: 0">
      <span class="co-program-icon" aria-hidden="true"><?= icon('files') ?></span>
      <h3>Traditional</h3>
      <ul><?php foreach (array_slice($company['list'], 0, 1) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
    </article>
    <article class="co-program" data-reveal style="--col: 1">
      <span class="co-program-icon" aria-hidden="true"><?= icon('scales') ?></span>
      <h3>Non-QM and specialty</h3>
      <ul><?php foreach (array_slice($company['list'], 1, 4) as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
    </article>
  </div>
  <p class="co-programs-note" data-reveal><?= icon('house-line') ?><span><?= e($company['list'][5]) ?>. Equal Housing Opportunity. <?php if ($CONFIG['nmls'] !== ''): ?><span class="nw">NMLS #<?= e($CONFIG['nmls']) ?></span><?php else: ?><span class="pending">NMLS ID pending</span><?php endif; ?>.</span></p>
</section>

<?php elseif ($key === 'invest'): ?>
<section class="co-feature co-feature--ledger" aria-labelledby="feature-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="feature-title">Realized outcomes</h2>
    <p class="sec-lead">Selected partnered projects with purchase and sale figures, as reported in Aria Seif's 2025 operating background.</p>
  </header>
<?php require dirname(__DIR__) . '/ledger.php'; ?>
</section>
<?php endif; ?>
