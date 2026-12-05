<?php
/*
 * Services (loan programs for the lender): the client's own list, one card each. A card shows its
 * picture when one has been made for it (assets/images/companies/<key>/s1..s6) and stands on its icon until then.
 */
?>
<section class="co-services" id="services" aria-labelledby="services-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="services-title"><?= e($company['list_label']) ?></h2>
    <p class="sec-lead"><?= e($company['caption']) ?></p>
  </header>
  <ul class="co-cards">
    <?php foreach ($company['list'] as $i => $item):
        $img = pic($imgDir . 's' . ($i + 1), '', '(max-width: 640px) 92vw, (max-width: 1000px) 46vw, 30vw', 'co-card-img'); ?>
    <li class="co-card<?= $img === '' ? ' co-card--plain' : '' ?>" data-reveal style="--col: <?= $i % 3 ?>">
      <?php if ($img !== ''): ?><div class="co-card-media"><?= $img ?></div><?php endif; ?>
      <div class="co-card-body">
        <span class="co-card-icon" aria-hidden="true"><?= icon($company['icons'][$i] ?? 'sparkle') ?></span>
        <p class="co-card-num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></p>
        <h3 class="co-card-title"><?= e($item) ?></h3>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
