<?php
/* The group card: one metal card for the whole group, drawn in CSS. With JavaScript it is scroll-driven: the card
 * stands on its plinth, lifts and turns (the back lists the four companies) while the company pictures circle
 * behind it. Without JavaScript, with reduced motion or on data-saver it is a plain section: both faces side by
 * side and the pictures in a row. The pictures are decoration; the names below the card are the links. */
$gc = $D['group_card'];
?>
<section class="gcard" id="group-card" aria-labelledby="gcard-title" data-gcard>
  <div class="gcard-stage">
    <div class="gcard-ring" aria-hidden="true">
      <?php foreach ($gc['ring'] as $i => [$coKey, $shot]): ?>
      <div class="gcard-tile" style="--i:<?= (int) $i ?>"><?= pic('images/companies/' . $coKey . '/' . $shot, '', '(max-width: 640px) 34vw, 240px') ?></div>
      <?php endforeach; ?>
    </div>
    <span class="gcard-plinth" aria-hidden="true"></span>
    <div class="gcard-card" aria-hidden="true">
      <span class="gcard-edge"></span><span class="gcard-edge"></span><span class="gcard-edge"></span>
      <div class="gcard-face gcard-front">
        <span class="gcard-sheen"></span>
        <p class="gcard-word"><?= e($D['site']['name']) ?></p>
        <p class="gcard-mark"><span>AS</span></p>
        <p class="gcard-holder"><b><?= e($gc['holder'][0]) ?></b><small><?= e($gc['holder'][1]) ?></small></p>
        <p class="gcard-place"><?= e($gc['place']) ?></p>
      </div>
      <div class="gcard-face gcard-back">
        <span class="gcard-sheen"></span>
        <ul class="gcard-list">
          <?php foreach ($D['companies'] as $c): ?><li><small><?= e($c['verb']) ?></small><b><?= e($c['name']) ?></b></li><?php endforeach; ?>
        </ul>
        <p class="gcard-foot"><?php foreach ($gc['licences'] as $l): ?><span><?= e($l) ?></span><?php endforeach; ?></p>
      </div>
    </div>
    <div class="gcard-copy">
      <h2 class="gcard-title" id="gcard-title"><?= tie_last($gc['heading']) ?></h2>
      <ul class="gcard-links">
        <?php foreach ($D['companies'] as $c): ?>
        <li><a href="<?= e(url($c['slug'])) ?>"><small><?= e($c['verb']) ?></small><span><?= e($c['name']) ?></span><?= icon('arrow-up-right', 'i-xs') ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
