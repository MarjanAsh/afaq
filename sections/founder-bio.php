<section class="founder" id="founder" aria-labelledby="founder-title">
  <div class="founder-grid">
    <figure class="founder-portrait" data-reveal>
      <img src="<?= e(asset('images/founder/aria-portrait.webp')) ?>" srcset="<?= e(asset('images/founder/aria-portrait-sm.webp')) ?> 600w, <?= e(asset('images/founder/aria-portrait.webp')) ?> 1000w" sizes="(max-width: 1000px) 90vw, 36vw" alt="Aria Seif in a dark suit" width="1000" height="1498" loading="lazy">
    </figure>
    <div class="founder-copy">
      <h1 class="h-display" id="founder-title" data-reveal>Meet Aria Seif</h1>
      <p class="founder-roles" data-reveal><?= slash_list($D['founder']['roles']) ?></p>
      <p class="founder-tagline" data-reveal><?= e($D['founder']['tagline']) ?></p>
      <div class="founder-body" data-reveal>
        <?php foreach ($D['founder']['body'] as $p): ?><p><?= tie_last($p) ?></p><?php endforeach; ?>
      </div>
      <dl class="plate" data-reveal>
        <?php foreach ($D['founder']['facts'] as [$label, $value]): ?>
        <div class="plate-row"><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>
</section>
