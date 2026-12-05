<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
$D = require __DIR__ . '/inc/data.php';

/* Founder page: the "Meet Aria Seif" section, moved here from the homepage (client, Dec 2026). */
$PAGE = [
    'id'          => 'founder',
    'path'        => 'founder',
    'title'       => 'Aria Seif, Founder | ' . $D['site']['name'],
    'description' => $D['founder']['body'][0],
    'preload'     => null,
];
require __DIR__ . '/sections/head.php';
require __DIR__ . '/sections/header.php';
?>
<main id="main">
<?php require __DIR__ . '/sections/founder-bio.php'; ?>
<section class="page-next" aria-label="Next steps">
  <a class="btn btn-primary" href="<?= e(url('', 'companies')) ?>"><span>See the four companies</span><?= icon('arrow-right') ?></a>
  <a class="btn btn-line" href="<?= e(url($D['contact_slug'], 'contact')) ?>"><span>Start a project</span><?= icon('arrow-up-right') ?></a>
</section>
</main>
<?php require __DIR__ . '/sections/footer.php';
