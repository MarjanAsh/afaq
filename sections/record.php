<?php /* Track record: kept on the homepage (client, Dec 2026); only its nav link was removed. */ ?>
<section class="record" id="record" aria-labelledby="record-title">
  <div class="record-media" aria-hidden="true"><div class="record-pin"><?= bg_media('record', 'record') ?></div></div>
  <div class="record-shade" aria-hidden="true"></div>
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
          <td><span class="lg-value" data-count><?= e($o['from'][1]) ?></span><span class="lg-year"><?= $o['from'][2] !== '' ? e($o['from'][2]) : '&nbsp;' ?></span></td>
          <td class="lg-arrow" aria-hidden="true"><?= icon('arrow-right') ?></td>
          <td><span class="lg-label"><?= e($o['to'][0]) ?></span><span class="lg-value" data-count><?= e($o['to'][1]) ?></span><span class="lg-year"><?= $o['to'][2] !== '' ? e($o['to'][2]) : '&nbsp;' ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="built">
    <p class="built-lead" data-reveal><span class="num" data-count>32</span> project sites in <span class="num" data-count>23</span> Southern California cities across 2024 and 2025.</p>
    <?php $outcomeCities = array_column($D['outcomes'], 'place'); ?>
    <ul class="cities" aria-label="Cities with projects" data-reveal>
      <?php foreach ($D['cities'] as $city): ?><li<?= in_array($city, $outcomeCities, true) ? ' class="is-outcome"' : '' ?>><?= e($city) ?></li><?php endforeach; ?>
    </ul>
    <p class="cities-key" data-reveal>Cities in white have an outcome listed&nbsp;above.</p>
  </div>
</section>
