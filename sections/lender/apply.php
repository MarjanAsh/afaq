<?php
/*
 * The loan application (client, Dec 2026): the lender's own portal, hosted by its application provider. The
 * portal is only fetched when the visitor asks to open it here, and the link that opens it in a new tab is
 * always there, because sign-in inside a frame fails in browsers that block third-party cookies. Nothing
 * entered in the application passes through or is stored on this site.
 */
if ($applyUrl === '') {
    return;
}
?>
<section class="lapply" id="apply" aria-labelledby="apply-title">
  <div class="lapply-copy">
    <h2 class="h-display" id="apply-title" data-reveal>Start your loan application</h2>
    <p class="sec-lead" data-reveal>Continue to the secure application portal.</p>
    <ul class="lapply-points" data-reveal>
      <li><?= icon('lock-key') ?><span>The application is hosted by <?= e($lender['apply_host']) ?>, <?= e($company['name']) ?>'s application portal.</span></li>
      <li><?= icon('shield-check') ?><span>Nothing you enter there is stored on this website.</span></li>
    </ul>
    <p class="lapply-actions" data-reveal>
      <a class="btn btn-primary" href="<?= e($applyUrl) ?>" target="_blank" rel="noopener noreferrer" data-apply-link><span>Open secure application<span class="sr-only"> (opens in a new tab)</span></span><?= icon('arrow-up-right') ?></a>
    </p>
  </div>
  <div class="lapply-frame" data-apply="<?= e($applyUrl) ?>" data-apply-title="<?= e($company['name']) ?> loan application" data-reveal>
    <span class="lapply-grid" aria-hidden="true"></span>
    <div class="lapply-ask">
      <span class="lapply-icon" aria-hidden="true"><?= icon('files') ?></span>
      <p class="lapply-name">Apply for Loan</p>
      <button class="btn btn-line" type="button" data-apply-load><span>Open the application here</span><?= icon('arrow-down') ?></button>
      <p class="lapply-small">Loads the <?= e($lender['apply_host']) ?> portal on this page. If sign-in does not work here, open it in a new tab.</p>
    </div>
  </div>
</section>
