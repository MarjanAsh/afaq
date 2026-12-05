<?php /* International materials and its detail view. Switched off by 'show_materials' in inc/data.php (client, Dec 2026: hide for now). */ ?>
<section class="materials" id="materials" aria-labelledby="materials-title">
  <div class="band">
    <div class="band-media" aria-hidden="true"><?= bg_media('quarry', 'band') ?></div>
    <div class="band-shade" aria-hidden="true"></div>
    <div class="band-copy" data-reveal>
      <h2 class="h-display" id="materials-title">International architectural materials</h2>
      <p>Aria sources and imports specialty architectural products and luxury construction materials directly from international manufacturers, then specifies them for each residential project.</p>
    </div>
  </div>
  <div class="materials-body">
    <div class="materials-head" data-reveal>
      <p class="materials-note">Buying direct removes the distributor margin and keeps specifications, finishes and performance standards under his control on every project.</p>
      <a class="pill" href="#contact" data-request-pill>Your request <span class="pill-count" data-request-count>0</span></a>
    </div>
    <ul class="cards" data-cards>
      <?php $n = 0; foreach ($D['materials'] as $key => $m): ?>
      <li class="card" data-card="<?= e($key) ?>" data-reveal style="--col: <?= $n % 4 ?>">
        <button class="card-open" type="button" data-open="<?= e($key) ?>" aria-haspopup="dialog">
          <img class="card-img" src="<?= e(asset('images/materials/mat-' . $key . '.webp')) ?>" alt="<?= e($m['alt']) ?>" width="700" height="924" loading="lazy">
          <span class="card-shade" aria-hidden="true"></span>
          <span class="card-text"><span class="card-name"><?= e($m['name']) ?></span><span class="card-short"><?= e($m['short']) ?></span></span>
        </button>
        <button class="heart" type="button" data-heart="<?= e($key) ?>" aria-pressed="false" aria-label="Add <?= e($m['name']) ?> to your request"><?= icon('heart', 'i-heart') ?><?= icon('heart-fill', 'i-heart-fill') ?></button>
      </li>
      <?php $n++; endforeach; ?>
    </ul>
  </div>
</section>
<div class="detail" id="detail" role="dialog" aria-modal="false" aria-labelledby="detail-title" hidden data-detail>
  <div class="detail-band" aria-hidden="true"></div>
  <div class="detail-scroll" data-detail-scroll>
    <div class="detail-wrap">
      <div class="detail-top">
        <nav class="crumbs" aria-label="Breadcrumb">
          <span class="nw"><a href="#top" data-detail-home>Home</a><span class="crumb-sep" aria-hidden="true">&rsaquo;</span></span>
          <span class="nw"><a href="#materials" data-detail-close>Materials</a><span class="crumb-sep" aria-hidden="true">&rsaquo;</span></span>
          <span aria-current="page" data-d-crumb></span>
        </nav>
        <button class="round-btn detail-close" type="button" data-detail-close aria-label="Close materials detail"><?= icon('x') ?></button>
      </div>
      <div class="detail-grid">
        <div class="detail-left">
          <div class="detail-main" data-d-main>
            <img class="d-lo" alt="" data-d-lo>
            <img class="d-hi" alt="" data-d-hi>
            <button class="heart" type="button" data-d-heart aria-pressed="false" aria-label="Add to your request"><?= icon('heart', 'i-heart') ?><?= icon('heart-fill', 'i-heart-fill') ?></button>
          </div>
          <div class="detail-thumbs" data-d-thumbs data-dstagger></div>
        </div>
        <div class="detail-right">
          <h2 class="detail-name" id="detail-title" data-d-name data-dstagger></h2>
          <p class="detail-host" data-dstagger>Sourced by <img src="<?= e(asset('images/founder/aria-avatar.webp')) ?>" alt="" width="20" height="20"> <span>Aria Seif</span></p>
          <h3 class="detail-h" data-d-about-h data-dstagger></h3>
          <p class="detail-about" data-d-about data-dstagger></p>
          <div class="request-card" data-dstagger>
            <p class="rq-price">Quoted per project</p>
            <p class="rq-sub">Direct import pricing, confirmed after specification</p>
            <div class="rq-box">
              <label class="rq-field"><span>Project city</span><input type="text" maxlength="80" placeholder="Add city" data-d-city list="city-list" autocapitalize="words" enterkeyhint="next"></label>
              <label class="rq-field"><span>Target start</span><input type="text" maxlength="40" placeholder="Add month" data-d-start enterkeyhint="done"></label>
            </div>
            <div class="rq-qty">
              <span data-d-unit>Openings</span>
              <div class="stepper">
                <button type="button" class="step" data-d-minus aria-label="Decrease quantity"><?= icon('minus') ?></button>
                <output data-d-qty aria-live="polite">1</output>
                <button type="button" class="step" data-d-plus aria-label="Increase quantity"><?= icon('plus') ?></button>
              </div>
            </div>
            <button class="btn btn-primary btn-request" type="button" data-d-add><?= icon('check', 'i-check') ?><span data-d-add-label>Add to request</span></button>
          </div>
          <p class="advantages" data-dstagger>Imported direct, with no intermediaries in the price. Specifications, finishes and performance standards stay under Aria's control, so quality holds from one project to the next.</p>
          <h3 class="detail-h" data-dstagger>What we source</h3>
          <ul class="includes" data-d-includes data-dstagger></ul>
        </div>
      </div>
      <section class="detail-more" aria-labelledby="more-title" data-dstagger>
        <h3 class="detail-h" id="more-title">More materials</h3>
        <ul class="cards cards-more" data-d-more></ul>
      </section>
    </div>
  </div>
</div>
