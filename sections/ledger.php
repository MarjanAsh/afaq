<?php /* Purchase-to-outcome table; used on the homepage and on the Luxury Houses page. */ ?>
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
