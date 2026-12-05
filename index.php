<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
$D = require __DIR__ . '/inc/data.php';

$PAGE = [
    'id'          => 'home',
    'path'        => '',
    'title'       => $D['site']['title'],
    'description' => $D['site']['description'],
    'preload'     => $D['companies'][0]['video'],
];
require __DIR__ . '/sections/head.php';
require __DIR__ . '/sections/header.php';
?>
<main id="main">
<?php
require __DIR__ . '/sections/hero.php';
require __DIR__ . '/sections/businesses.php';
if ($D['show_materials']) require __DIR__ . '/sections/materials.php';
require __DIR__ . '/sections/record.php';
require __DIR__ . '/sections/group-card.php';
require __DIR__ . '/sections/vision.php';
?>
</main>
<?php require __DIR__ . '/sections/footer.php';
