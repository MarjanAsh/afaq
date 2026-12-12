<?php
/*
 * The same card again, turning as the page scrolls (client, Dec 2026). With JavaScript the section is a pinned
 * stage that lender.js drives from the scroll position: the card rises on its side, turns to show the loan
 * programs on its back, comes forward and settles over the heading. Without JavaScript, with reduced motion,
 * on data-saver or in a very short window it is a plain section: both faces side by side, then the heading.
 */
?>
<section class="lturn" id="card" aria-labelledby="turn-title" data-lturn>
  <div class="lturn-stage">
    <div class="lturn-words" aria-hidden="true">
      <?php foreach ($lender['turn']['words'] as $i => $word): ?><span style="--i: <?= (int) $i ?>"><?= e($word) ?></span><?php endforeach; ?>
    </div>
    <div class="lturn-rig" aria-hidden="true"><?= lender_card($company, $lender, $D['site']['name']) ?></div>
    <div class="lturn-copy">
      <h2 class="lturn-title" id="turn-title"><?= tie_last($lender['turn']['heading']) ?></h2>
      <p class="lturn-lead"><?= e($lender['turn']['lead']) ?></p>
      <p class="lturn-actions">
        <?php if ($applyUrl !== ''): ?><a class="btn btn-primary" href="<?= e($applyUrl) ?>" target="_blank" rel="noopener noreferrer" data-apply-link><span>Apply for Loan<span class="sr-only"> (opens the secure application in a new tab)</span></span><?= icon('arrow-up-right') ?></a><?php endif; ?>
        <a class="btn btn-line" href="#calculators"><span>Loan calculators</span><?= icon('arrow-down') ?></a>
      </p>
    </div>
  </div>
</section>
