<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
$D = require __DIR__ . '/inc/data.php';

/*
 * One company's page. For now a placeholder (client, Dec 2026: blank pages so the homepage cards have
 * somewhere to go); the page named in 'contact_slug' also carries the project bar and the Start a project form.
 */
$slug = (string) ($_GET['c'] ?? '');
$index = array_search($slug, array_column($D['companies'], 'slug'), true);
if ($index === false) {
    http_response_code(404);
    $PAGE = ['id' => 'missing', 'path' => '', 'title' => 'Page not found | ' . $D['site']['name'], 'description' => $D['site']['description'], 'preload' => null, 'noindex' => true];
    require __DIR__ . '/sections/head.php';
    require __DIR__ . '/sections/header.php';
    ?>
<main id="main">
<section class="page-hero page-hero--plain">
  <div class="page-hero-copy">
    <p class="page-eyebrow"><span>404</span></p>
    <h1 class="page-title">This page is not here.</h1>
    <p class="page-lead">The link may be old. The four companies are on the homepage.</p>
    <p class="page-actions"><a class="btn btn-primary" href="<?= e(url()) ?>"><?= icon('arrow-left') ?><span>Back to the homepage</span></a></p>
  </div>
</section>
</main>
    <?php
    require __DIR__ . '/sections/footer.php';
    return;
}

$company = $D['companies'][$index];
$hasContact = $slug === $D['contact_slug'];
$token = form_token($SECRET);
$sent = isset($_GET['sent']);
$err = isset($_GET['error']) ? (string) $_GET['error'] : '';

$PAGE = [
    'id'          => 'company',
    'path'        => $slug,
    'title'       => $company['name'] . ' | ' . $D['site']['name'],
    'description' => $company['name'] . ': ' . $company['caption'] . ' Part of ' . $D['site']['name'] . ', Southern California.',
    'preload'     => $company['video'],
];
require __DIR__ . '/sections/head.php';
require __DIR__ . '/sections/header.php';
?>
<main id="main">
<section class="page-hero<?= $hasContact ? ' has-intent' : '' ?>" aria-labelledby="page-title">
  <div class="page-hero-media" aria-hidden="true"><?= bg_media($company['video'], 'page', true) ?></div>
  <div class="page-hero-shade" aria-hidden="true"></div>
  <div class="page-hero-copy">
    <p class="page-eyebrow"><span class="slide-num"><?= sprintf('%02d', $index + 1) ?></span><span class="slide-rule" aria-hidden="true"></span><span><?= e($company['verb']) ?></span></p>
    <h1 class="page-title" id="page-title"><?= e($company['name']) ?></h1>
    <p class="page-lead"><?= e($company['caption']) ?></p>
    <p class="page-note"><?= icon('sparkle') ?><span>The full <?= e($company['name']) ?> page is being prepared.</span></p>
    <p class="page-actions">
      <a class="btn btn-primary" href="<?= e($hasContact ? '#contact' : url($D['contact_slug'], 'contact')) ?>"><span>Start a project</span><?= icon('arrow-right') ?></a>
      <a class="btn btn-line" href="<?= e(url('', 'companies')) ?>"><?= icon('arrow-left') ?><span>All companies</span></a>
    </p>
  </div>
<?php if ($hasContact) require __DIR__ . '/sections/intent-bar.php'; ?>
</section>
<?php if ($hasContact) require __DIR__ . '/sections/contact-form.php'; ?>
</main>
<?php require __DIR__ . '/sections/footer.php';
