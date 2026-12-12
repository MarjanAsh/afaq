<?php
/*
 * Loan programs: the categories from the client's own page, one card each (client brief, Dec 2026). A card shows
 * its picture when it has one; the last card is the way in for a borrower who does not know which program fits.
 */
?>
<section class="co-services lprograms" id="programs" aria-labelledby="programs-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="programs-title"><?= e($company['list_label']) ?></h2>
    <p class="sec-lead"><?= e($company['caption']) ?></p>
  </header>
  <ul class="co-cards">
    <?php foreach ($lender['programs'] as $i => [$title, $text, $glyph, $shot]):
        $img = $shot !== '' ? pic($imgDir . $shot, '', '(max-width: 640px) 92vw, (max-width: 1000px) 46vw, 30vw', 'co-card-img') : '';
        $ask = $shot === ''; ?>
    <li class="co-card lprogram<?= $img === '' ? ' co-card--plain' : '' ?><?= $ask ? ' lprogram--ask' : '' ?>" data-reveal style="--col: <?= $i % 3 ?>">
      <?php if ($img !== ''): ?><div class="co-card-media"><?= $img ?></div><?php endif; ?>
      <div class="co-card-body">
        <span class="co-card-icon" aria-hidden="true"><?= icon($glyph) ?></span>
        <p class="co-card-num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></p>
        <h3 class="co-card-title"><?= e($title) ?></h3>
        <p class="lprogram-text"><?= e($text) ?></p>
        <p class="lprogram-go"><a href="#contact"><span><?= $ask ? 'Talk to the lending team' : 'Discuss this program' ?></span><?= icon('arrow-right') ?></a></p>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
  <p class="co-programs-note" data-reveal><?= icon('house-line') ?><span><?= e($company['list'][5]) ?>. Programs are subject to eligibility and program criteria. Equal Housing Opportunity. <?php if ($CONFIG['nmls'] !== ''): ?><span class="nw">NMLS #<?= e($CONFIG['nmls']) ?></span><?php else: ?><span class="pending">NMLS ID pending</span><?php endif; ?>.</span></p>
</section>
