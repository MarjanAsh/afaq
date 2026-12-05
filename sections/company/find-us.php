<?php
/*
 * Find us: Google Business profile, Google Map, social accounts, phone and email (client, Dec 2026).
 * Values come from the company's 'contact' entry in inc/data.php. An empty value hides its item and a
 * company with nothing filled in shows no section. The map is only fetched from Google when the
 * visitor asks for it.
 */
$ct = $company['contact'] ?? [];
$phone = trim((string) ($ct['phone'] ?? ''));
$email = filter_var(trim((string) ($ct['email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: '';
$address = trim((string) ($ct['address'] ?? ''));
$gbp = safe_link((string) ($ct['google_business'] ?? ''));
$mapEmbed = safe_link((string) ($ct['maps_embed'] ?? ''), ['https://www.google.com/maps/embed']);
$mapLink = safe_link((string) ($ct['maps_link'] ?? ''));
$socialNames = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'];
$social = [];
foreach ($socialNames as $k => $label) {
    $u = safe_link((string) ($ct[$k] ?? ''));
    if ($u !== '') {
        $social[$k] = [$label, $u];
    }
}
if ($phone === '' && $email === '' && $address === '' && $gbp === '' && $mapEmbed === '' && $mapLink === '' && !$social) {
    return;
}
?>
<section class="co-find<?= $mapEmbed !== '' ? ' has-map' : '' ?>" id="find-us" aria-labelledby="find-title">
  <div class="co-find-copy">
    <h2 class="h-display" id="find-title" data-reveal>Find us</h2>
    <ul class="co-find-list" data-reveal>
      <?php if ($address !== ''): ?><li><?= icon('map-pin') ?><span><?= e($address) ?></span></li><?php endif; ?>
      <?php if ($phone !== ''): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a></li><?php endif; ?>
      <?php if ($email !== ''): ?><li><?= icon('envelope-simple') ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li><?php endif; ?>
    </ul>
    <?php if ($gbp !== '' || $mapLink !== ''): ?>
    <p class="co-find-actions" data-reveal>
      <?php if ($gbp !== ''): ?><a class="btn btn-primary" href="<?= e($gbp) ?>" target="_blank" rel="noopener noreferrer"><?= icon('google-logo') ?><span>Google Business profile<span class="sr-only"> (opens in a new tab)</span></span></a><?php endif; ?>
      <?php if ($mapLink !== ''): ?><a class="btn btn-line" href="<?= e($mapLink) ?>" target="_blank" rel="noopener noreferrer"><?= icon('navigation-arrow') ?><span>Directions<span class="sr-only"> (opens in a new tab)</span></span></a><?php endif; ?>
    </p>
    <?php endif; ?>
    <?php if ($social): ?>
    <ul class="co-social" aria-label="<?= e($company['name']) ?> on social media" data-reveal>
      <?php foreach ($social as $k => [$label, $u]): ?>
      <li><a href="<?= e($u) ?>" target="_blank" rel="noopener noreferrer"><?= icon($k . '-logo') ?><span><?= e($label) ?><span class="sr-only"> (opens in a new tab)</span></span></a></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
  <?php if ($mapEmbed !== ''): ?>
  <div class="co-map" data-map="<?= e($mapEmbed) ?>" data-map-title="Map: <?= e($company['name']) ?>" data-reveal>
    <span class="co-map-grid" aria-hidden="true"></span>
    <button class="co-map-load" type="button" data-map-load><?= icon('map-trifold') ?><span>Show the map</span><small>Loads Google Maps</small></button>
    <noscript><a class="btn btn-line" href="<?= e($mapLink !== '' ? $mapLink : $mapEmbed) ?>">Open the map</a></noscript>
  </div>
  <?php endif; ?>
</section>
