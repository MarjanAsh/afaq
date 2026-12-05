<?php
declare(strict_types=1);

/*
 * Site settings. Copy to inc/config.php and fill in. The live inc/config.php stays on the server
 * and is never committed or overwritten by a deploy; inc/secret.php (returns one long random
 * string that signs the form token) is handled the same way.
 */
return [
    'site_title'   => 'Aria Seif Group | Design, Construction, Lending and Real Estate in Southern California',
    'description'  => 'Aria Seif Group, American Alliance Construction, American Direct Lender and Luxury Houses: luxury design, construction, lending and real estate across Southern California.',
    'indexable'    => false,   // false keeps a noindex tag on every page
    'nmls'         => '',      // American Direct Lender NMLS ID; empty shows "NMLS ID pending" and keeps noindex
    'dre'          => '02086522',
    'cslb'         => '1112370',
    'public_phone' => '',
    'public_email' => '',

    // Contact form
    'mail_to'             => '',   // empty: enquiries are stored only, no notification email
    'mail_from'           => '',
    'token_ttl_seconds'   => 7200,
    'min_fill_seconds'    => 3,
    'rate_limit_per_hour' => 6,
    'storage_dir'         => dirname(__DIR__, 2) . '/storage',
    'storage_fallback'    => dirname(__DIR__) . '/storage',
];
