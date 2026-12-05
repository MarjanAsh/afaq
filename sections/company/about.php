<?php /* About: the company's own description, set large, with what it covers and its licence line. */ ?>
<section class="co-about" id="about" aria-labelledby="about-title">
  <div class="co-about-side" data-reveal>
    <h2 class="co-label" id="about-title"><span class="co-label-rule" aria-hidden="true"></span>About <?= e($company['name']) ?></h2>
    <ul class="co-tags" aria-label="What the company covers">
      <?php foreach ($company['tags'] as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?>
    </ul>
    <p class="co-licence"><?= icon($company['icon']) ?><span><?= nw_ids($company['licence']) ?><?php if ($company['key'] === 'finance'): ?>. <?php if ($CONFIG['nmls'] !== ''): ?><span class="nw">NMLS #<?= e($CONFIG['nmls']) ?></span><?php else: ?><span class="pending">NMLS ID pending</span><?php endif; ?><?php endif; ?></span></p>
  </div>
  <p class="co-statement" data-reveal><?= tie_last($company['text']) ?></p>
</section>
