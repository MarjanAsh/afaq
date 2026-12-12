<?php /* Our approach and why choose us: the client's own two paragraphs, lightly trimmed, and three short points. */ ?>
<section class="co-feature lapproach" id="approach" aria-labelledby="approach-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="approach-title"><?= e($lender['approach']['heading']) ?></h2>
  </header>
  <div class="lapproach-grid">
    <?php foreach ($lender['approach']['blocks'] as $i => [$title, $text, $glyph]): ?>
    <article class="co-program lapproach-block" data-reveal style="--col: <?= (int) $i ?>">
      <span class="co-program-icon" aria-hidden="true"><?= icon($glyph) ?></span>
      <h3><?= e($title) ?></h3>
      <p><?= tie_last($text) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
  <ul class="lapproach-points" data-reveal>
    <?php foreach ($lender['approach']['points'] as $point): ?><li><?= icon('check-circle') ?><span><?= e($point) ?></span></li><?php endforeach; ?>
  </ul>
</section>
