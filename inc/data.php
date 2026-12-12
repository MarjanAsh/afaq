<?php
declare(strict_types=1);

/*
 * Page content. Company and founder copy is the client's own text (lightly trimmed);
 * licence numbers, project counts and outcomes come from Aria Seif's operating background (2025).
 */

/*
 * Where each company can be found. Everything is empty until the client sends it; an empty value hides
 * its button, and a company with nothing filled in shows no "Find us" section at all.
 *   google_business  link to the Google Business profile
 *   maps_embed       the src of Google Maps' own "Embed a map" iframe (https://www.google.com/maps/embed?...)
 *   maps_link        link that opens the place in Google Maps
 */
$contact = [
    'phone' => '', 'email' => '', 'address' => '',
    'google_business' => '', 'maps_embed' => '', 'maps_link' => '',
    'instagram' => '', 'facebook' => '', 'linkedin' => '', 'youtube' => '', 'tiktok' => '',
];

return [

    'site' => [
        'name'        => 'Aria Seif Group',
        'title'       => 'Aria Seif Group | Design, Construction, Lending and Real Estate in Southern California',
        'description' => 'Aria Seif Group, American Alliance Construction, American Direct Lender and Luxury Houses: luxury interiors and design, construction and remodeling, lending, and real estate across Southern California.',
    ],

    // Sections that are built but switched off for now (client, Dec 2026: hide materials for the time being).
    'show_materials' => false,

    // The page that carries the project bar and the Start a project form.
    'contact_slug' => 'american-alliance-construction',

    // The project bar inside that company's chapter on the homepage (client, Dec 2026: hide it there; the company page keeps its own).
    'show_chapter_bar' => false,

    // The four companies, in the order the client set (Dec 2026). 'deals' is the client's own one-line description.
    'companies' => [
        [
            'key'      => 'design',
            'verb'     => 'Design',
            'name'     => 'Aria Seif Group',
            'slug'     => 'aria-seif-group',
            'caption'  => 'Luxury interiors and design.',
            'video'    => 'design',
            'tags'     => ['Real Estate Investment Consulting', 'Interior & Exterior Design', 'Property Advisory'],
            'text'     => 'The company takes an A-to-Z approach, guiding clients through the complete property lifecycle and helping them make smarter property decisions.',
            'lifecycle'=> ['Find and purchase the property', 'Evaluate the investment', 'Plan improvements', 'Coordinate design and construction', 'Prepare the property for sale'],
            // Beside the homepage chapter: the design side of the client's own service list (client, Dec 2026: match "Luxury interiors and design").
            'points'   => ['Luxury interior design', 'Exterior architectural concepts', 'Custom material selection', 'Renovation planning', 'Resale preparation'],
            'list'     => ['Investment strategy', 'Property acquisition consulting', 'Luxury interior design', 'Exterior architectural concepts', 'Custom material selection', 'Renovation planning and resale preparation'],
            'list_label' => 'Services',
            'licence'  => 'Consulting, design and property advisory',
            'icon'     => 'compass',
            'cta'      => 'View Aria Seif Group',
            'icons'    => ['chart-line-up', 'magnifying-glass', 'armchair', 'blueprint', 'swatches', 'clipboard-text'],
            'gallery'  => ['A modern facade with pale plaster, timber fins and a reflecting pool', 'A kitchen with a long marble island, pale oak cabinetry and brass taps, open to a garden', 'Samples of travertine, marble, walnut and linen laid out on a stone table'],
            'contact'  => $contact,
        ],
        [
            'key'      => 'build',
            'verb'     => 'Build',
            'name'     => 'American Alliance Construction',
            'slug'     => 'american-alliance-construction',
            'caption'  => 'Construction and remodeling.',
            'video'    => 'build',
            'tags'     => ['Luxury Residential Construction', 'Custom Homes', 'Remodeling', 'Custom Furniture'],
            'text'     => 'American Alliance Construction specializes in high-end residential construction, luxury home renovations, custom home development, and architectural improvements.',
            'list'     => ['Major remodels and full property upgrades', 'Ground-up custom homes', 'Additions and structural expansions', 'Kitchen and bathroom renovations', 'Structural repairs and fire restoration', 'Luxury interiors and custom furniture'],
            'list_label' => 'Services',
            'licence'  => 'California Contractor License #1112370. Licensed, bonded and insured.',
            'icon'     => 'seal-check',
            'cta'      => 'View American Alliance Construction',
            'icons'    => ['hammer', 'crane', 'arrows-out', 'cooking-pot', 'fire', 'armchair'],
            'gallery'  => ['A finished modern home with stucco and timber cladding at golden hour', 'A freshly poured concrete foundation on a hillside lot', 'A kitchen in mid-remodel, with new oak cabinet frames and a marble slab waiting to be fitted'],
            // Accounts supplied by the client (Dec 2026). Service-area business: no street address or map.
            'contact'  => [
                'google_business' => 'https://maps.app.goo.gl/kJzCmMQYWQk8p4GEA',
                'instagram'       => 'https://www.instagram.com/americanallianceconstruction',
                'facebook'        => 'https://www.facebook.com/share/1MnvaUG46K/',
                'tiktok'          => 'https://www.tiktok.com/@americanalliance.la',
            ] + $contact,
        ],
        [
            'key'      => 'finance',
            'verb'     => 'Finance',
            'name'     => 'American Direct Lender',
            'slug'     => 'american-direct-lender',
            'caption'  => 'Lending for your business, home loans and no-doc loans.',
            'video'    => 'finance',
            'tags'     => ['Residential Mortgage Lending', 'Conventional Financing', 'Non-QM Loans'],
            'text'     => 'As a direct lender, the company offers residential mortgage products from traditional full-documentation loans to non-qualified mortgage (Non-QM) programs designed for borrowers with more complex financial profiles.',
            'list'     => ['Full-documentation loans, FHA and conforming', 'Bank statement loans', 'Asset-based loans', 'No-income-documentation loans', 'Bridge loans', 'Purchase, refinance and investment property financing'],
            'list_label' => 'Loan programs',
            'licence'  => 'Equal Housing Opportunity',
            'icon'     => 'house-line',
            'cta'      => 'View American Direct Lender',
            'icons'    => ['files', 'bank', 'vault', 'file-dashed', 'bridge', 'key'],
            'gallery'  => ['A quiet residential street of Mediterranean-style homes at dusk', 'An arched timber front door between two lit lanterns and potted olive trees at dusk', 'An empty, sunlit living room with oak floors and a stone fireplace'],
            // Accounts supplied by the client (Dec 2026).
            'contact'  => [
                'google_business' => 'https://maps.app.goo.gl/RxKtdSTGRe2Fm84K8',
                'instagram'       => 'https://www.instagram.com/americandirectlender1',
                'facebook'        => 'https://www.facebook.com/share/1A8MHReSQg/',
                'tiktok'          => 'https://www.tiktok.com/@ariawbfjkg',
            ] + $contact,
            /*
             * The lender's own page (client brief, 10 Dec 2026; sections/lender/). The wording follows the client's
             * current page and that brief, and the client approves it before launch. 'apply_url' is the client's
             * application portal; every Apply for Loan button leads to it.
             */
            'page' => [
                'apply_url'  => 'https://americandirectlender.floify.com/apply',
                'apply_host' => 'Floify',
                'hero'  => [
                    'line' => 'Flexible financing. Built around you.',
                    'lead' => 'Explore lending options for home buyers, investors and self-employed borrowers.',
                ],
                'about' => [
                    'heading' => 'Financing that understands your goals',
                    'text'    => 'Founded by Aria Seif, American Direct Lender provides flexible financing for individuals, self-employed borrowers and real estate investors. The firm serves both conventional and non-traditional borrowing needs, with options for purchases, refinancing and investment properties.',
                ],
                // Name, one line, icon, picture under assets/images/companies/finance/ ('' for none). The first five also sit on the back of the card.
                'programs' => [
                    ['Traditional loans', 'Full-documentation programs, including FHA and conforming options.', 'files', 's1'],
                    ['Alternative documentation', 'Options for borrowers whose income is not documented conventionally; program criteria apply.', 'file-dashed', 's4'],
                    ['Bank statement loans', 'Potential income assessment using eligible bank statement history.', 'bank', 's2'],
                    ['Asset-based loans', 'Financing options that consider qualifying assets under program guidelines.', 'vault', 's3'],
                    ['Bridge loans', 'Short-term financing for eligible transition or investment needs.', 'bridge', 's5'],
                    ['Not sure where to start?', 'Contact the lending team for a program discussion.', 'handshake', ''],
                ],
                // The card that turns as the page scrolls: heading, and the three words that pass behind it.
                'turn' => [
                    'heading' => 'A full spectrum of loan options.',
                    'lead'    => 'Whether you are purchasing, refinancing or investing.',
                    'words'   => ['Purchase', 'Refinance', 'Invest'],
                ],
                'approach' => [
                    'heading' => 'Lending built on relationships',
                    'blocks'  => [
                        ['Our approach', 'Every loan is designed around your situation, with personal service that keeps you informed from application to funding.', 'handshake'],
                        ['Why choose us', 'We bridge the gap between strict lending standards and real-world borrower needs, with flexible options and individual service for investors, entrepreneurs and borrowers outside conventional profiles.', 'scales'],
                    ],
                    'points'  => ['Relationship-led service', 'Financing suited to each borrower', 'Communication throughout the process'],
                ],
                'faq' => [
                    ['Who can apply?', 'Individuals, self-employed borrowers and real estate investors. American Direct Lender offers traditional full-documentation loans as well as programs for borrowers who do not fit the conventional model. Eligibility depends on the program.'],
                    ['What documents may be required?', 'That depends on the program. Traditional loans use full income documentation. Bank statement loans look at eligible bank statement history, and asset-based loans consider qualifying assets. The lending team confirms what your loan needs.'],
                    ['Can I refinance?', 'Yes. American Direct Lender finances purchases, refinances and investment properties. The refinance break-even calculator on this page gives a first estimate of how long a refinance takes to pay for itself.'],
                    ['How do I start my application?', 'Choose Apply for Loan. It opens American Direct Lender\'s secure application portal, hosted by Floify, where you create a sign-in and complete the application.'],
                    ['How do I contact the lending team?', 'Send a message with the form on this page, or use the accounts listed under Find us. Please leave account numbers and other sensitive financial details out of the message.'],
                ],
            ],
        ],
        [
            'key'      => 'invest',
            'verb'     => 'Acquire',
            'name'     => 'Luxury Houses',
            'slug'     => 'luxury-houses',
            'caption'  => 'Real estate and luxury homes, property investment and management.',
            'video'    => 'acquire',
            'tags'     => ['Real Estate Investment', 'Property Flipping', 'Short Sales', 'Fixer-Uppers'],
            'text'     => 'The focus is identifying undervalued properties, evaluating their investment potential, and transforming them into desirable homes through strategic acquisition, renovation, and resale.',
            'list'     => ['High-end property acquisitions', 'Investment property scouting', 'Off-market opportunities', 'Deal structuring', 'Renovation management', 'Resale strategy'],
            'list_label' => 'Services',
            'licence'  => 'Boutique real estate brokerage, DRE #02086522',
            'icon'     => 'seal-check',
            'cta'      => 'View Luxury Houses',
            'icons'    => ['diamond', 'binoculars', 'lock-key', 'handshake', 'wrench', 'trend-up'],
            'gallery'  => ['The terrace of a coastal estate at sunset, with a pool and the ocean beyond', 'A double-height entry foyer with a curved staircase', 'The garden side of a modern home at sunset, with olive trees and a long pool'],
            'contact'  => $contact,
        ],
    ],

    'planning_options' => [
        'invest'    => ['label' => 'Buy or invest',       'company' => 'Luxury Houses'],
        'finance'   => ['label' => 'Finance a property',  'company' => 'American Direct Lender'],
        'build'     => ['label' => 'Build or remodel',    'company' => 'American Alliance Construction'],
        'design'    => ['label' => 'Design and advisory', 'company' => 'Aria Seif Group'],
        'materials' => ['label' => 'Source materials',    'company' => 'International sourcing'],
    ],

    'budget_options' => [
        'u500'  => 'Under $500K',
        '500-1' => '$500K to $1M',
        '1-3'   => '$1M to $3M',
        '3-5'   => '$3M to $5M',
        '5p'    => '$5M and above',
    ],

    // Cities from the 2024 and 2025 project lists, in the order they first appear.
    'cities' => ['Woodland Hills', 'Encino', 'Calabasas', 'Bell Canyon', 'Laguna Beach', 'Pacific Palisades', 'Burbank', 'Chatsworth',
                 'Northridge', 'West Hills', 'Irvine', 'Glendale', 'Santa Clarita', 'Tujunga', 'Sunland', 'Sun Valley', 'Los Angeles',
                 'Lake Forest', 'Corona', 'Carson', 'Canoga Park', 'Simi Valley', 'Van Nuys'],

    'founder' => [
        'roles'   => ['Founder', 'Entrepreneur', 'Real Estate Investor', 'Developer', 'Luxury Design & Construction Specialist'],
        'tagline' => 'One Vision. Multiple Industries. Endless Opportunities.',
        'body'    => [
            'Aria Seif is a Southern California entrepreneur, real estate investor, developer, and business executive with more than two decades of combined experience spanning real estate, mortgage lending, construction, luxury design, property investment, and international sourcing.',
            'As the founder of multiple businesses, Aria has developed a distinctive business model that brings together the essential elements of real estate ownership, financing, development, construction, design, and investment under one unified vision.',
            'His business philosophy centers on identifying opportunities, maximizing property value, delivering exceptional craftsmanship, and creating long-term relationships with clients and business partners.',
        ],
        'facts' => [
            ['Acquiring and building as an owner-builder since', '2014'],
            ['Residential projects executed in 2025', '22+'],
            ['Project sites in 2024 and 2025', '32'],
            ['California contractor license', '#1112370'],
            ['California DRE license', '#02086522'],
        ],
    ],

    // International materials (cards + detail views).
    'materials' => [
        'windows' => [
            'name' => 'Aluminum window systems', 'short' => 'Custom aluminum windows',
            'about' => 'Custom aluminum windows and architectural window systems, imported directly from international manufacturers and made to order for each opening.',
            'unit' => 'Openings', 'includes' => [['frame-corners', 'Custom aluminum windows'], ['squares-four', 'Architectural window systems'], ['ruler', 'Made to order per opening']],
            'gallery' => ['desert-facade', 'window-room'],
            'alt' => 'Modern concrete house with full-height dark aluminum glazing at dusk',
        ],
        'sliding' => [
            'name' => 'Sliding door systems', 'short' => 'Aluminum doors and sliding glass walls',
            'about' => 'Aluminum doors and sliding door systems that open living spaces to the outdoors, sourced through Aria\'s direct import position.',
            'unit' => 'Openings', 'includes' => [['door-open', 'Sliding door systems'], ['frame-corners', 'Aluminum doors'], ['ruler', 'Specified to the opening']],
            'gallery' => ['family-room-with-large-screen-doors', 'white-doors-and-curtains-let-in-light-for-houseplants'],
            'alt' => 'Tall glass door open onto a living room with a lounge chair',
        ],
        'doors' => [
            'name' => 'Entry and pivot doors', 'short' => 'Pivot doors and oversized entries',
            'about' => 'Luxury pivot doors and oversized entry doors, the first architectural element a visitor touches, imported and specified for each home.',
            'unit' => 'Doors', 'includes' => [['door-open', 'Architectural pivot doors'], ['frame-corners', 'Oversized entry doors'], ['key', 'Specialty hardware and finishes']],
            'gallery' => ['a-white-door-at-the-end-of-a-long-white-hallway', 'arched-entry'],
            'alt' => 'Carved stone archway around a tall bronze entry door',
        ],
        'vanities' => [
            'name' => 'Stone vanities', 'short' => 'Marble and natural stone vanities',
            'about' => 'Custom marble and natural stone bathroom vanities, cut and finished by international manufacturers to the project\'s design.',
            'unit' => 'Pieces', 'includes' => [['bathtub', 'Custom marble vanities'], ['stack', 'Natural stone vanities'], ['ruler', 'Cut to the design']],
            'gallery' => ['modern-hotel-bathroom', 'bathroom-sink-faucet'],
            'alt' => 'Brass tap over a carved white stone basin',
        ],
        'kitchens' => [
            'name' => 'Kitchens and cabinetry', 'short' => 'Architectural kitchens',
            'about' => 'High-end custom kitchen cabinetry and architectural kitchens, sourced from manufacturers abroad and coordinated with the build.',
            'unit' => 'Kitchens', 'includes' => [['cooking-pot', 'Architectural kitchens'], ['squares-four', 'Custom cabinetry'], ['stack', 'Stone counters and backsplashes']],
            'gallery' => ['kitchen-cooktop', 'kitchen-window'],
            'alt' => 'Dark modern kitchen with an undermount sink, steel-edged counter and range hood',
        ],
        'sculpture' => [
            'name' => 'Sculpture and statement pieces', 'short' => 'Statues and sculptures',
            'about' => 'Decorative statues, sculptures and statement architectural pieces that give a property a signature moment.',
            'unit' => 'Pieces', 'includes' => [['diamond', 'Decorative statues'], ['sketch-logo', 'Sculptures'], ['house-line', 'Statement architectural pieces']],
            'gallery' => ['statue-in-centre-of-lushly-groomed-garden', 'a-marble-statue-of-a-man-in-a-little-wooden-niche'],
            'alt' => 'Close-up of a bronze statue in low light',
        ],
        'furniture' => [
            'name' => 'Custom furniture', 'short' => 'Designed pieces and interiors',
            'about' => 'Custom-designed furniture and specialty interior elements, plus staging through Aria\'s wholesale furniture and staging company.',
            'unit' => 'Pieces', 'includes' => [['armchair', 'Custom-designed furniture'], ['paint-roller', 'Specialty interior elements'], ['house-line', 'Wholesale staging']],
            'gallery' => ['mid-century-modern-wooden-furniture', 'a-counter-and-accompanying-stool'],
            'alt' => 'Two wooden chairs and side tables in a stone-walled room',
        ],
        'stone' => [
            'name' => 'Stone, flooring and finishes', 'short' => 'Made-to-order materials',
            'about' => 'Luxury architectural finishes, flooring products and made-to-order construction materials, chosen for each project rather than taken from a distributor\'s catalogue.',
            'unit' => 'Projects', 'includes' => [['stack', 'Natural stone and marble'], ['squares-four', 'Flooring products'], ['paint-roller', 'Architectural finishes']],
            'gallery' => ['abstract-white-marble-and-a-ladder', 'top-of-a-marble-quarry'],
            'alt' => 'White marble slab with dark grey veining',
        ],
    ],

    // Realized outcomes from the operating background. Street addresses are left out on purpose.
    'outcomes' => [
        ['place' => 'Bell Canyon',    'type' => 'Partnered project', 'from' => ['Purchased', '$1.2M', '2022'], 'to' => ['Sold', '$3.0M', '2025']],
        ['place' => 'Woodland Hills', 'type' => 'Partnered project', 'from' => ['Purchased', '$1.1M', '2018'], 'to' => ['Sold', '$2.6M', '2025']],
        ['place' => 'Burbank',        'type' => 'Partnered project', 'from' => ['Purchased', '$1.34M', '2023'], 'to' => ['Sold', '$2.5M', '2025']],
        ['place' => 'West Hills',     'type' => 'Partnered project', 'from' => ['Purchased', '$960K', '2020'], 'to' => ['Sold', '$1.9M', '2025']],
        ['place' => 'Encino',         'type' => 'Partnered project', 'from' => ['Purchased', '$2.5M', ''], 'to' => ['Refinanced after construction', '$5.3M', '2025']],
        ['place' => 'Laguna Beach',   'type' => 'Partnered project, SB9 lot split', 'from' => ['Purchased', '$3.25M', '2022'], 'to' => ['Second parcel listed', '$3.45M', '']],
    ],

    'vision' => [
        'quote' => 'Real estate is more than buying and selling. It is recognizing potential, creating value, and bringing the right expertise together to turn opportunities into successful projects.',
        'close' => 'From the first investment decision to the final architectural detail.',
    ],

    // The group card on the homepage (between Realized outcomes and The vision). The card itself is drawn in CSS;
    // 'ring' lists the company pictures that circle it, as [company key, picture name] under assets/images/companies/.
    'group_card' => [
        'heading'  => 'One Vision. Multiple Industries. Endless Opportunities.',
        'holder'   => ['Aria Seif', 'Founder'],
        'place'    => 'Southern California',
        'licences' => ['CSLB #1112370', 'DRE #02086522'],
        'ring'     => [
            ['design', 'g1'], ['build', 'g1'], ['finance', 's2'], ['invest', 's1'],
            ['design', 's2'], ['build', 's1'], ['finance', 'g1'], ['invest', 'g1'],
            ['design', 's6'], ['build', 's5'], ['finance', 's3'], ['invest', 'g2'],
        ],
    ],
];
