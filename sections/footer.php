<?php
/* Footer, the page data that site.js reads, and the end of the document. */
$isHome = $PAGE['id'] === 'home';
$startHref = $PAGE['path'] === $D['contact_slug'] ? '#contact' : url($D['contact_slug'], 'contact');
$licence = [
    'design'  => 'Luxury interiors and design',
    'build'   => 'CA Lic. #' . $CONFIG['cslb'],
    'finance' => 'Equal Housing Opportunity. ' . ($CONFIG['nmls'] !== '' ? 'NMLS #' . $CONFIG['nmls'] : 'NMLS ID pending'),
    'invest'  => 'DRE #' . $CONFIG['dre'],
];
?>
<footer class="footer">
  <p class="footer-mark"><?= e($D['site']['name']) ?></p>
  <p class="footer-tag">Design, construction, lending and real estate across Southern California.</p>
  <div class="footer-cols">
    <div class="footer-col">
      <h3>Companies</h3>
      <ul>
        <?php foreach ($D['companies'] as $c): ?>
        <li><a href="<?= e(url($c['slug'])) ?>"><?= e($c['name']) ?></a><span><?= e($licence[$c['key']]) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Explore</h3>
      <ul>
        <li><a href="<?= e($isHome ? '#companies' : url('', 'companies')) ?>">Our businesses</a></li>
        <li><a href="<?= e($isHome ? '#record' : url('', 'record')) ?>">Realized outcomes</a></li>
        <li><a href="<?= e($isHome ? '#vision' : url('', 'vision')) ?>">Vision</a></li>
        <li><a href="<?= e(url('founder')) ?>">Founder</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h3>Contact</h3>
      <ul>
        <li><span>Based in Southern California</span></li>
        <?php if ($CONFIG['public_phone'] === '' && $CONFIG['public_email'] === ''): ?><li><span>Phone and email to be confirmed</span></li><?php endif; ?>
        <?php if ($CONFIG['public_phone'] !== ''): ?><li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $CONFIG['public_phone'])) ?>"><?= e($CONFIG['public_phone']) ?></a></li><?php endif; ?>
        <?php if ($CONFIG['public_email'] !== ''): ?><li><a href="mailto:<?= e($CONFIG['public_email']) ?>"><?= e($CONFIG['public_email']) ?></a></li><?php endif; ?>
        <li><a href="<?= e($startHref) ?>">Start a project</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-base">
    <p>&copy; <?= date('Y') ?> <?= e($D['site']['name']) ?>. All rights reserved.</p>
    <p>Background footage and pictures are illustrative and computer-generated; they do not show actual projects.</p>
  </div>
</footer>

<script id="site-data" type="application/json"><?= json_encode([
    'contact'   => url($D['contact_slug'], 'contact'),
    'onContact' => $PAGE['path'] === $D['contact_slug'],
    'companies' => array_map(fn($c) => ['key' => $c['key'], 'name' => $c['name'], 'caption' => $c['caption']], $D['companies']),
    'planning'  => $D['planning_options'],
    'budget'    => $D['budget_options'],
    'cities'    => $D['cities'],
    'materials' => !$D['show_materials'] ? [] : array_map(fn($k, $m) => [
        'key' => $k, 'name' => $m['name'], 'short' => $m['short'], 'about' => $m['about'], 'unit' => $m['unit'], 'alt' => $m['alt'],
        'card' => asset('images/materials/mat-' . $k . '.webp'), 'large' => asset('images/materials/mat-' . $k . '-lg.webp'),
        'gallery' => array_map(fn($g) => ['thumb' => asset('images/materials/x-' . $g . '.webp'), 'large' => asset('images/materials/x-' . $g . '-lg.webp')], $m['gallery']),
        'includes' => $m['includes'],
    ], array_keys($D['materials']), $D['materials']),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?php foreach ($PAGE['js'] ?? [] as $script): ?>
<script src="<?= e(asset($script)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
