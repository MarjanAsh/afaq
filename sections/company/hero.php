<?php /* Company page hero: the company's own footage, its name large, its verb small. */ ?>
<section class="page-hero<?= $hasContact ? ' has-intent' : '' ?>" aria-labelledby="page-title">
  <div class="page-hero-media" aria-hidden="true"><?= bg_media($company['video'], 'page', true) ?></div>
  <div class="page-hero-shade" aria-hidden="true"></div>
  <div class="page-hero-copy">
    <p class="page-eyebrow"><span class="slide-num"><?= sprintf('%02d', $index + 1) ?></span><span class="slide-rule" aria-hidden="true"></span><span><?= e($company['verb']) ?></span></p>
    <h1 class="page-title<?= strlen($company['name']) > 18 ? ' is-long' : '' ?>" id="page-title"><?= e($company['name']) ?></h1>
    <p class="page-lead"><?= e($company['caption']) ?></p>
    <p class="page-actions">
      <a class="btn btn-primary" href="<?= e($coStart) ?>"><span>Start a project</span><?= icon('arrow-right') ?></a>
      <a class="btn btn-line" href="#services"><span><?= e($company['list_label']) ?></span><?= icon('arrow-down') ?></a>
    </p>
  </div>
<?php if ($hasContact) require dirname(__DIR__) . '/intent-bar.php'; ?>
</section>
