<?php
/*
 * The lender's hero (client, Dec 2026): a black stage. The card comes forward on its plinth as the page opens,
 * then Apply for Loan, Loan programs and Loan Calculator (which goes to the calculators further down) appear under it. The motion is CSS only; without JavaScript or with reduced motion the
 * card simply stands there. Below the hero, a strip of links to the parts of the page.
 */
require_once __DIR__ . '/card.php';
$links = ['about' => 'About', 'programs' => 'Loan programs', 'calculators' => 'Calculators', 'contact' => 'Contact'];
?>
<section class="lhero" aria-labelledby="page-title" data-lhero>
  <span class="lhero-glow" aria-hidden="true"></span>
  <div class="lhero-copy">
    <h1 class="lhero-title" id="page-title"><span class="lhero-name"><?= e($company['name']) ?></span> <span class="lhero-line"><?= str_replace('. ', '.<br>', e($lender['hero']['line'])) ?></span></h1>
    <p class="lhero-lead"><?= e($lender['hero']['lead']) ?></p>
  </div>
  <div class="lhero-stage" aria-hidden="true">
    <div class="lhero-set">
      <div class="lhero-rig" data-lean><?= lender_card($company, $lender, $D['site']['name']) ?></div>
      <span class="lhero-plinth"></span>
    </div>
  </div>
  <p class="lhero-actions">
    <?php if ($applyUrl !== ''): ?><a class="btn btn-primary" href="<?= e($applyUrl) ?>" target="_blank" rel="noopener noreferrer" data-apply-link><span>Apply for Loan<span class="sr-only"> (opens the secure application in a new tab)</span></span><?= icon('arrow-up-right') ?></a><?php endif; ?>
    <a class="btn btn-line" href="#programs"><span>Loan programs</span><?= icon('arrow-down') ?></a>
    <a class="btn btn-primary" href="#calculators" data-hero-calc><span>Loan Calculator</span><?= icon('arrow-down') ?></a>
  </p>
</section>

<nav class="lnav" aria-label="On this page" data-lnav>
  <ul>
    <?php foreach ($links as $id => $label): ?><li><a href="#<?= e($id) ?>"><?= e($label) ?></a></li><?php endforeach; ?>
    <li><a class="lnav-apply" href="#apply"><span>Apply for Loan</span><?= icon('arrow-right', 'i-xs') ?></a></li>
  </ul>
</nav>
