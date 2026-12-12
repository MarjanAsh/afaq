<?php
/*
 * Closing blocks: on the three pages without the form, a band that opens the form with this company's
 * service chosen; then the other companies in the group and the next page in the client's order.
 */
$others = array_values(array_filter($D['companies'], fn($o) => $o['slug'] !== $slug));
?>
<?php if (!$hasContact && empty($lender)): /* the lender's page has its own inquiry form */ ?>
<section class="co-start" aria-labelledby="start-title">
  <div class="co-start-inner" data-reveal>
    <h2 class="h-display" id="start-title">Start a project with <?= e($company['name']) ?></h2>
    <p class="sec-lead">Tell us about the property, the loan or the build. Your inquiry goes to the company that handles that stage.</p>
    <p class="co-start-actions">
      <a class="btn btn-primary" href="<?= e($coStart) ?>"><span>Start a project</span><?= icon('arrow-right') ?></a>
    </p>
  </div>
</section>
<?php endif; ?>

<section class="co-group" aria-labelledby="group-title">
  <header class="sec-head" data-reveal>
    <h2 class="h-display" id="group-title">One group, four companies</h2>
    <p class="sec-lead">All led by Aria Seif. Each one handles its own stage of a property.</p>
  </header>
  <ul class="co-sibs">
    <?php foreach ($others as $i => $o): $n = array_search($o['slug'], array_column($D['companies'], 'slug'), true); ?>
    <li data-reveal style="--col: <?= $i ?>">
      <a class="co-sib" href="<?= e(url($o['slug'])) ?>">
        <span class="co-sib-media">
          <picture>
            <source type="image/avif" srcset="<?= e(asset('images/posters/' . $o['video'] . '.avif')) ?>">
            <img src="<?= e(asset('images/posters/' . $o['video'] . '.webp')) ?>" alt="" width="1920" height="1080" loading="lazy" decoding="async">
          </picture>
        </span>
        <span class="co-sib-body">
          <span class="co-sib-verb"><span class="slide-num"><?= sprintf('%02d', $n + 1) ?></span><span><?= e($o['verb']) ?></span></span>
          <span class="co-sib-name"><?= e($o['name']) ?></span>
          <span class="co-sib-text"><?= e($o['caption']) ?></span>
        </span>
        <span class="co-sib-go" aria-hidden="true"><?= icon('arrow-up-right') ?></span>
      </a>
    </li>
    <?php endforeach; ?>
  </ul>
  <p class="co-next" data-reveal>
    <a class="btn btn-line" href="<?= e(url()) ?>"><?= icon('arrow-left') ?><span>Homepage</span></a>
    <a class="btn btn-primary" href="<?= e(url($nextCompany['slug'])) ?>"><span>Next: <?= e($nextCompany['name']) ?></span><?= icon('arrow-right') ?></a>
  </p>
</section>
