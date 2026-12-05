<?php /* Track record: kept on the homepage (client, Dec 2026); only its nav link was removed. */ ?>
<section class="record" id="record" aria-labelledby="record-title">
  <div class="record-media" aria-hidden="true"><div class="record-pin"><?= bg_media('record', 'record') ?></div></div>
  <div class="record-shade" aria-hidden="true"></div>
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="record-title">Realized outcomes</h2>
    <p class="sec-lead">Selected partnered projects with purchase and sale figures, as reported in Aria Seif's 2025 operating background.</p>
  </header>
<?php require __DIR__ . '/ledger.php'; ?>
  <div class="built">
    <p class="built-lead" data-reveal><span class="num" data-count>32</span> project sites in <span class="num" data-count>23</span> Southern California cities across 2024 and 2025.</p>
    <?php $outcomeCities = array_column($D['outcomes'], 'place'); ?>
    <ul class="cities" aria-label="Cities with projects" data-reveal>
      <?php foreach ($D['cities'] as $city): ?><li<?= in_array($city, $outcomeCities, true) ? ' class="is-outcome"' : '' ?>><?= e($city) ?></li><?php endforeach; ?>
    </ul>
    <p class="cities-key" data-reveal>Cities in white have an outcome listed&nbsp;above.</p>
  </div>
</section>
