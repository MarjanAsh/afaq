<?php
/*
 * Our businesses: four full-bleed chapters in the client's order, every one on the same left line.
 * The whole chapter is a link to the company's page; the Services list, the button and the project bar sit above that link.
 */
$C = $D['companies'];
?>
<section class="companies" id="companies" aria-labelledby="companies-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="companies-title">Our businesses</h2>
    <p class="sec-lead">Four companies under one group, all led by Aria Seif. Choose one to see its page.</p>
  </header>
  <div class="stack" data-stack>
    <?php foreach ($C as $i => $c): ?>
    <article class="chapter chapter--<?= e($c['key']) ?>" id="<?= e($c['slug']) ?>" aria-labelledby="co-<?= $i ?>" data-company>
      <div class="chapter-media" aria-hidden="true"><?= bg_media($c['video'], 'chapter') ?></div>
      <div class="chapter-shade" aria-hidden="true"></div>
      <div class="chapter-body">
        <p class="chapter-eyebrow"><span class="chapter-num"><?= sprintf('%02d', $i + 1) ?></span><span class="chapter-rule" aria-hidden="true"></span><span><?= e($c['verb']) ?></span></p>
        <h3 class="chapter-name" id="co-<?= $i ?>"><a class="chapter-link" href="<?= e(url($c['slug'])) ?>"><?= e($c['name']) ?></a></h3>
        <p class="chapter-lead"><?= e($c['caption']) ?></p>
        <p class="chapter-text"><?= e($c['text']) ?></p>
        <details class="chapter-more">
          <summary><span><?= e($c['list_label']) ?></span><?= icon('plus', 'i-more') ?></summary>
          <ul class="chapter-list">
            <?php foreach ($c['list'] as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
          </ul>
        </details>
        <p class="chapter-licence"><?= icon($c['icon']) ?><span><?= nw_ids($c['licence']) ?><?php if ($c['key'] === 'finance'): ?>. <?php if ($CONFIG['nmls'] !== ''): ?><span class="nw">NMLS #<?= e($CONFIG['nmls']) ?></span><?php else: ?><span class="pending">NMLS ID pending</span><?php endif; ?><?php endif; ?></span></p>
        <a class="btn btn-primary chapter-cta" href="<?= e(url($c['slug'])) ?>" tabindex="-1" aria-hidden="true"><span>View company</span><?= icon('arrow-right') ?></a>
      </div>
      <?php if ($D['show_chapter_bar'] && $c['slug'] === $D['contact_slug']): /* switched off in inc/data.php; the company page carries the bar */ ?>
      <div class="chapter-start">
        <p class="chapter-start-title"><span class="chapter-start-dot" aria-hidden="true"></span>Start a project</p>
<?php require __DIR__ . '/intent-bar.php'; ?>
      </div>
      <?php endif; ?>
      <?php if (!empty($c['points'])): ?>
      <ul class="lifecycle" aria-label="Design services">
        <?php foreach ($c['points'] as $point): ?><li><?= e($point) ?></li><?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </article>
    <?php endforeach; ?>
  </div>
</section>
