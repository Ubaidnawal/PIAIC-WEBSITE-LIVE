<?php
/**
 * seo.php — Central SEO configuration for the PVA Fast website.
 *
 * Every page renders through Website/header.php, which reads the current
 * page's filename and pulls its unique SEO data from this file.
 * No design/layout changes are made — only head meta, structured data,
 * canonical URLs and favicon/manifest links.
 */

/* ------------------------------------------------------------------ */
/* 1. Brand / site constants                                          */
/* ------------------------------------------------------------------ */
const PVA_BRAND    = 'PVA Fast';
const PVA_EMAIL    = 'pvafast947@gmail.com';
const PVA_WHATSAPP = 'https://wa.me/923141001807';
const PVA_TELEGRAM = 'https://t.me/pvafast947';
const PVA_OG_IMAGE = 'pexels-brettjordan-5417837(1).jpg';

const PVA_DEFAULT_KEYWORDS = 'PVA Social Media Accounts, Buy PVA Accounts, Gmail PVA Accounts, Facebook PVA Accounts, Instagram PVA Accounts, Outlook PVA Accounts, TikTok PVA Accounts, Threads PVA Accounts, Twitter PVA Accounts, Verified Social Media Accounts, Aged Accounts, Bulk PVA Accounts';

/* ------------------------------------------------------------------ */
/* 2. Per-page SEO data (keyed by script filename)                    */
/* ------------------------------------------------------------------ */
function pva_seo_data(): array {
    $base_title = ' | ' . PVA_BRAND;
    $product = 'Buy PVA Accounts Online with instant delivery';

    return [
        'index.php' => [
            'title'       => 'Buy PVA Accounts Online | PVA Fast – Verified Gmail, Facebook & Instagram PVA Accounts',
            'description' => 'Buy PVA Social Media Accounts online at PVA Fast. Get verified Gmail, Facebook, Instagram, TikTok, Outlook, Threads & Twitter PVA accounts with instant delivery, aged accounts, bulk pricing and 24/7 support.',
            'type'        => 'website',
            'schema'      => 'website',
            'breadcrumb'  => false,
        ],
        'about.php' => [
            'title'       => 'About Us | PVA Fast – Trusted PVA Accounts Provider',
            'description' => 'Learn about PVA Fast, the trusted provider of verified PVA Social Media Accounts. Trusted by 5000+ businesses worldwide for secure, instantly delivered Gmail, Facebook and Instagram PVA accounts.',
            'type'        => 'website',
            'schema'      => 'about',
            'breadcrumb'  => false,
        ],
        'services.php' => [
            'title'       => 'Our Services | PVA Fast – PVA Accounts & Aged Accounts',
            'description' => 'Explore PVA Fast services: Gmail PVA accounts, Facebook PVA accounts, Instagram PVA accounts, bulk PVA accounts and aged accounts with instant delivery and lifetime support.',
            'type'        => 'website',
            'schema'      => 'service',
            'breadcrumb'  => false,
        ],
        'contact.php' => [
            'title'       => 'Contact Us | PVA Fast – Buy PVA Accounts',
            'description' => 'Contact PVA Fast to buy verified PVA Social Media Accounts. Reach us by email, WhatsApp and Telegram — 24/7 support for bulk and aged PVA accounts.',
            'type'        => 'website',
            'schema'      => 'contact',
            'breadcrumb'  => false,
        ],
        'complain.php' => [
            'title'       => 'Submit a Complaint | PVA Fast Support',
            'description' => 'Have an issue with your PVA accounts order? Submit a complaint to PVA Fast and our support team will resolve it quickly with lifetime support.',
            'type'        => 'website',
            'schema'      => 'contact',
            'breadcrumb'  => false,
        ],
        'cart.php' => [
            'title'       => 'Shopping Cart | PVA Fast – Buy PVA Accounts',
            'description' => 'Review your PVA Social Media Accounts order in your cart and checkout securely at PVA Fast.',
            'type'        => 'website',
            'schema'      => null,
            'breadcrumb'  => false,
        ],
        'checkout.php' => [
            'title'       => 'Checkout | PVA Fast – Secure PVA Accounts Order',
            'description' => 'Complete your secure checkout to buy verified PVA accounts from PVA Fast with instant delivery.',
            'type'        => 'website',
            'schema'      => null,
            'breadcrumb'  => false,
        ],
        'order-confirmation.php' => [
            'title'       => 'Order Confirmation | PVA Fast – PVA Accounts',
            'description' => 'Your PVA accounts order has been confirmed. Thank you for choosing PVA Fast for verified PVA Social Media Accounts.',
            'type'        => 'website',
            'schema'      => null,
            'breadcrumb'  => false,
        ],
        'order-details.php' => [
            'title'       => 'Order Details | PVA Fast – PVA Accounts',
            'description' => 'View the details of your PVA accounts order at PVA Fast — verified PVA Social Media Accounts provider.',
            'type'        => 'website',
            'schema'      => null,
            'breadcrumb'  => false,
        ],
        'search.php' => [
            'title'       => 'Search PVA Accounts | PVA Fast',
            'description' => 'Search PVA Fast for Gmail, Facebook, Instagram, TikTok, Outlook, Threads and Twitter PVA accounts with instant delivery.',
            'type'        => 'website',
            'schema'      => null,
            'breadcrumb'  => false,
        ],
        'gmail.php' => [
            'title'       => 'Buy Gmail PVA Accounts | PVA Fast – Verified & Aged Gmail Accounts',
            'description' => 'Buy Gmail PVA accounts at PVA Fast. Verified, aged and bulk Gmail PVA accounts with instant delivery, secure recovery and 24/7 support.',
            'type'        => 'product',
            'schema'      => 'product',
            'breadcrumb'  => 'Gmail PVA Accounts',
        ],
        'facebook.php' => [
            'title'       => 'Buy Facebook PVA Accounts | PVA Fast – Verified Facebook Accounts',
            'description' => 'Buy Facebook PVA accounts online. Verified, aged and bulk Facebook PVA accounts with instant delivery from PVA Fast.',
            'type'        => 'product',
            'schema'      => 'product',
            'breadcrumb'  => 'Facebook PVA Accounts',
        ],
        'instagram.php' => [
            'title'       => 'Buy Instagram PVA Accounts | PVA Fast – Verified Instagram Accounts',
            'description' => 'Buy Instagram PVA accounts. Verified and aged Instagram PVA accounts with instant delivery and 24/7 support at PVA Fast.',
            'type'        => 'product',
            'schema'      => 'product',
            'breadcrumb'  => 'Instagram PVA Accounts',
        ],
        'instagram_tmp.php' => [
            'title'       => 'Buy Instagram PVA Accounts | PVA Fast – Verified Instagram Accounts',
            'description' => 'Buy Instagram PVA accounts. Verified and aged Instagram PVA accounts with instant delivery and 24/7 support at PVA Fast.',
            'type'        => 'product',
            'schema'      => 'product',
            'breadcrumb'  => 'Instagram PVA Accounts',
        ],
        'twitter.php' => [
            'title'       => 'Buy Twitter / X PVA Accounts | PVA Fast – Verified Twitter Accounts',
            'description' => 'Buy Twitter X PVA accounts. Verified, aged and bulk Twitter PVA accounts with instant delivery at PVA Fast.',
            'type'        => 'product',
            'schema'      => 'product',
            'breadcrumb'  => 'Twitter / X PVA Accounts',
        ],
        'outlook.php' => [
            'title'       => 'Buy Outlook PVA Accounts | PVA Fast – Verified Outlook Accounts',
            'description' => 'Buy Outlook PVA accounts. Verified and bulk Outlook PVA accounts with instant delivery and lifetime support at PVA Fast.',
            'type'        => 'product',
            'schema'      => 'product',
            'breadcrumb'  => 'Outlook PVA Accounts',
        ],
        'threads.php' => [
            'title'       => 'Buy Threads PVA Accounts | PVA Fast – Verified Threads Accounts',
            'description' => 'Buy Threads PVA accounts. Verified and aged Threads PVA accounts with instant delivery at PVA Fast.',
            'type'        => 'product',
            'schema'      => 'product',
            'breadcrumb'  => 'Threads PVA Accounts',
        ],
        'tiktok.php' => [
            'title'       => 'Buy TikTok PVA Accounts | PVA Fast – Verified TikTok Accounts',
            'description' => 'Buy TikTok PVA accounts. Verified, aged and bulk TikTok PVA accounts with instant delivery at PVA Fast.',
            'type'        => 'product',
            'schema'      => 'product',
            'breadcrumb'  => 'TikTok PVA Accounts',
        ],
        'gmail_artical.php' => [
            'title'       => 'Gmail PVA Accounts – Complete Guide | PVA Fast Blog',
            'description' => 'Everything you need to know about buying Gmail PVA accounts: verified, aged and bulk options, instant delivery and why PVA Fast is trusted.',
            'type'        => 'article',
            'schema'      => 'article',
            'breadcrumb'  => 'Gmail PVA Guide',
        ],
        'facebook_artical.php' => [
            'title'       => 'Facebook PVA Accounts – Complete Guide | PVA Fast Blog',
            'description' => 'Learn how to buy verified Facebook PVA accounts with instant delivery. Covers aged accounts, bulk options and security at PVA Fast.',
            'type'        => 'article',
            'schema'      => 'article',
            'breadcrumb'  => 'Facebook PVA Guide',
        ],
        'instagram_artical.php' => [
            'title'       => 'Instagram PVA Accounts – Complete Guide | PVA Fast Blog',
            'description' => 'Learn how to buy verified Instagram PVA accounts. Covers aged accounts, bulk options and instant delivery at PVA Fast.',
            'type'        => 'article',
            'schema'      => 'article',
            'breadcrumb'  => 'Instagram PVA Guide',
        ],
        'tiktok_rtical.php' => [
            'title'       => 'TikTok PVA Accounts – Complete Guide | PVA Fast Blog',
            'description' => 'Learn how to buy verified TikTok PVA accounts. Covers aged accounts, bulk options and instant delivery at PVA Fast.',
            'type'        => 'article',
            'schema'      => 'article',
            'breadcrumb'  => 'TikTok PVA Guide',
        ],
        'tiwitter_artical.php' => [
            'title'       => 'Twitter / X PVA Accounts – Complete Guide | PVA Fast Blog',
            'description' => 'Learn how to buy verified Twitter X PVA accounts. Covers aged accounts, bulk options and instant delivery at PVA Fast.',
            'type'        => 'article',
            'schema'      => 'article',
            'breadcrumb'  => 'Twitter PVA Guide',
        ],
        'cards.php' => [
            'title'       => 'PVA Accounts | PVA Fast',
            'description' => $product . ' from PVA Fast — verified Gmail, Facebook, Instagram, TikTok, Outlook, Threads and Twitter accounts.',
            'type'        => 'website',
            'schema'      => null,
            'breadcrumb'  => false,
        ],
        'productcards.php' => [
            'title'       => 'PVA Accounts | PVA Fast',
            'description' => $product . ' from PVA Fast — verified Gmail, Facebook, Instagram, TikTok, Outlook, Threads and Twitter accounts.',
            'type'        => 'website',
            'schema'      => null,
            'breadcrumb'  => false,
        ],
    ];
}

/* ------------------------------------------------------------------ */
/* 3. Helpers                                                         */
/* ------------------------------------------------------------------ */

/** Build the canonical base URL from the current request (works on any host). */
function pva_base_url(): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $https ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir    = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return $scheme . '://' . $host . $dir;
}

/** Absolute URL of the current page (canonical). */
function pva_canonical(): string {
    $file = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    if ($file === 'index.php') {
        return pva_base_url() . '/';
    }
    return pva_base_url() . '/' . $file;
}

/** Get SEO data for the current page, falling back to a default. */
function pva_page_seo(): array {
    $file = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $data = pva_seo_data();
    $row  = $data[$file] ?? [
        'title'       => 'Buy PVA Accounts Online | ' . PVA_BRAND,
        'description' => 'Buy verified PVA Social Media Accounts online at PVA Fast — Gmail, Facebook, Instagram, TikTok, Outlook, Threads and Twitter PVA accounts with instant delivery.',
        'type'        => 'website',
        'schema'      => null,
        'breadcrumb'  => false,
    ];
    $row['title']   = $row['title'] ?? ('Buy PVA Accounts Online | ' . PVA_BRAND);
    $row['desc']    = $row['description'];
    $row['keywords']= PVA_DEFAULT_KEYWORDS;
    $row['image']   = pva_base_url() . '/' . rawurlencode(PVA_OG_IMAGE);
    $row['url']     = pva_canonical();
    $row['page']    = $file;
    return $row;
}

/** Render the page-specific JSON-LD block. */
function pva_json_ld(array $seo): string {
    $json = [];

    // Organization — every page
    $json[] = [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => PVA_BRAND,
        'url'      => pva_base_url() . '/',
        'email'    => PVA_EMAIL,
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'customer support',
            'email'       => PVA_EMAIL,
            'url'         => PVA_WHATSAPP,
            'availableLanguage' => 'English',
        ],
        'sameAs' => [PVA_TELEGRAM, PVA_WHATSAPP],
    ];

    // WebSite — only homepage
    if ($seo['schema'] === 'website' && $seo['page'] === 'index.php') {
        $json[] = [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => PVA_BRAND,
            'url'      => pva_base_url() . '/',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => pva_base_url() . '/search.php?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    // Product — product pages
    if ($seo['schema'] === 'product') {
        $label = trim((string)($seo['breadcrumb'] ?? ''), " \n\r\t");
        $json[] = [
            '@context' => 'https://schema.org',
            '@type'    => 'Product',
            'name'     => $label !== '' ? $label : $seo['title'],
            'image'    => $seo['image'],
            'description' => $seo['description'],
            'brand'    => ['@type' => 'Brand', 'name' => PVA_BRAND],
            'offers'   => [
                '@type' => 'Offer',
                'priceCurrency' => 'USD',
                'availability'  => 'https://schema.org/InStock',
                'seller'        => ['@type' => 'Organization', 'name' => PVA_BRAND],
            ],
        ];
    }

    // Article — blog/guide pages
    if ($seo['schema'] === 'article') {
        $json[] = [
            '@context' => 'https://schema.org',
            '@type'    => 'Article',
            'headline' => $seo['title'],
            'description' => $seo['description'],
            'image'    => $seo['image'],
            'author'   => ['@type' => 'Organization', 'name' => PVA_BRAND],
            'publisher'=> ['@type' => 'Organization', 'name' => PVA_BRAND],
            'mainEntityOfPage' => $seo['url'],
        ];
    }

    // BreadcrumbList — product & article pages
    if (!empty($seo['breadcrumb'])) {
        $json[] = [
            '@context' => 'https://schema.org',
            '@type'    => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => pva_base_url() . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Accounts', 'item' => pva_base_url() . '/services.php'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $seo['breadcrumb'], 'item' => $seo['url']],
            ],
        ];
    }

    $out = '';
    foreach ($json as $block) {
        $out .= "\n<script type=\"application/ld+json\">" . json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>";
    }
    return $out;
}
