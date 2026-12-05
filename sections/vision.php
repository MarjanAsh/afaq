<?php
/* Vision: Aria's quote over footage, closing with the one route into a project (the form itself lives on the contact page). */
$startHref = $PAGE['path'] === $D['contact_slug'] ? '#contact' : url($D['contact_slug'], 'contact');
?>
<section class="vision" id="vision" aria-labelledby="vision-title">
  <div class="vision-media" aria-hidden="true"><?= bg_media('vision', 'vision') ?></div>
  <div class="vision-shade" aria-hidden="true"></div>
  <div class="vision-copy">
    <h2 class="vision-kicker" id="vision-title" data-reveal>The vision</h2>
    <blockquote class="vision-quote" data-reveal><p><?= tie_last($D['vision']['quote']) ?></p></blockquote>
    <p class="vision-close" data-reveal><?= tie_last($D['vision']['close']) ?></p>
    <p class="vision-by" data-reveal><img src="<?= e(asset('images/founder/aria-avatar.webp')) ?>" alt="" width="48" height="48" loading="lazy"><span><b>Aria Seif</b><small>Founder, <?= e($D['site']['name']) ?></small></span></p>
    <p class="vision-cta" data-reveal><a class="btn btn-primary" href="<?= e($startHref) ?>"><span>Start a project</span><?= icon('arrow-right') ?></a></p>
  </div>
</section>
