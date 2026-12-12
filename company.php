<?php
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
$D = require __DIR__ . '/inc/data.php';

/*
 * One company's page, assembled from the partials in sections/company/. The page named in 'contact_slug'
 * (American Alliance Construction) also carries the project bar and the Start a project form; the other
 * three send their enquiries to that form with their own service already chosen.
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
$count = count($D['companies']);
$nextCompany = $D['companies'][($index + 1) % $count];
$hasContact = $slug === $D['contact_slug'];
// Link to the form with this company's service chosen (planning_options are keyed like the companies).
$coStart = $hasContact ? '#contact' : $D['contact_slug'] . (isset($D['planning_options'][$company['key']]) ? '?plan=' . $company['key'] : '') . '#contact';
$imgDir = 'images/companies/' . $company['key'] . '/';
$token = form_token($SECRET);
$sent = isset($_GET['sent']);
$err = isset($_GET['error']) ? (string) $_GET['error'] : '';
// The lender has a page of its own (sections/lender/): its card, loan calculators and the application portal.
$lender = $company['page'] ?? null;

$PAGE = [
    'id'          => 'company',
    'path'        => $slug,
    'title'       => $company['name'] . ' | ' . $D['site']['name'],
    'description' => $company['name'] . ': ' . $company['caption'] . ' Part of ' . $D['site']['name'] . ', Southern California.',
    'preload'     => $company['video'],
];
if ($lender) {
    $applyUrl = safe_link($lender['apply_url']);
    $PAGE['title'] = $company['name'] . ': loan programs, calculators and application | ' . $D['site']['name'];
    $PAGE['description'] = $company['name'] . ': ' . $lender['hero']['lead'] . ' Loan programs, loan calculators and the online application. Part of ' . $D['site']['name'] . ', Southern California.';
    $PAGE['preload'] = null;                       // the hero is a drawn card, not footage
    $PAGE['css'] = ['css/lender.css'];
    $PAGE['js'] = ['js/lender.js'];
    $PAGE['cta'] = ['Apply for Loan', '#apply'];   // the header button on this page
}
require __DIR__ . '/sections/head.php';
require __DIR__ . '/sections/header.php';
?>
<main id="main" class="co co--<?= e($company['key']) ?>">
<?php
if ($lender) {
    foreach (['hero', 'about', 'programs', 'turn', 'calculators', 'approach'] as $part) {
        require __DIR__ . '/sections/lender/' . $part . '.php';
    }
    require __DIR__ . '/sections/company/gallery.php';
    require __DIR__ . '/sections/lender/apply.php';
    require __DIR__ . '/sections/lender/faq.php';
    require __DIR__ . '/sections/company/find-us.php';
    require __DIR__ . '/sections/company/siblings.php';
    echo "</main>\n";
    require __DIR__ . '/sections/footer.php';
    return;
}
require __DIR__ . '/sections/company/hero.php';
require __DIR__ . '/sections/company/about.php';
require __DIR__ . '/sections/company/services.php';
require __DIR__ . '/sections/company/feature.php';
require __DIR__ . '/sections/company/gallery.php';
require __DIR__ . '/sections/company/find-us.php';
if ($hasContact) require __DIR__ . '/sections/contact-form.php';
require __DIR__ . '/sections/company/siblings.php';
?>
</main>
<?php require __DIR__ . '/sections/footer.php';
