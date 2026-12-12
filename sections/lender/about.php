<?php /* About the lender: the client's own description, what the company covers, its licence line, and the founder. */ ?>
<section class="labout" id="about" aria-labelledby="about-title">
  <div class="labout-copy">
    <p class="co-label" data-reveal><span class="co-label-rule" aria-hidden="true"></span>About <?= e($company['name']) ?></p>
    <h2 class="h-display labout-title" id="about-title" data-reveal><?= tie_last($lender['about']['heading']) ?></h2>
    <p class="labout-text" data-reveal><?= tie_last($lender['about']['text']) ?></p>
    <ul class="co-tags" aria-label="What the company covers" data-reveal>
      <?php foreach ($company['tags'] as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?>
    </ul>
    <p class="co-licence" data-reveal><?= icon($company['icon']) ?><span><?= nw_ids($company['licence']) ?>. <?php if ($CONFIG['nmls'] !== ''): ?><span class="nw">NMLS #<?= e($CONFIG['nmls']) ?></span><?php else: ?><span class="pending">NMLS ID pending</span><?php endif; ?></span></p>
    <p class="labout-actions" data-reveal><a class="btn btn-line" href="#programs"><span>Explore loan programs</span><?= icon('arrow-down') ?></a></p>
  </div>
  <figure class="labout-founder" data-reveal>
    <a href="<?= e(url('founder')) ?>">
      <img src="<?= e(asset('images/founder/aria-portrait-sm.webp')) ?>" alt="Aria Seif" width="600" height="899" loading="lazy" decoding="async">
      <figcaption><b>Aria Seif</b><span>Founder</span><?= icon('arrow-up-right') ?></figcaption>
    </a>
  </figure>
</section>
