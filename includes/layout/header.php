<?php
/*
 * Page start: <head>, stylesheets and the site navigation.
 *
 * Set $page before including, for example:
 *   $page = [
 *       'title'      => 'Contact Us',          // shown as "Contact Us - GO SRILANKA"
 *       'css'        => ['contact'],           // loads assets/css/contact.css after base.css
 *       'js'         => ['home'],              // loads assets/js/home.js (in footer.php)
 *       'active'     => 'contact',             // highlights the nav link: home|destinations|book|contact
 *       'navOverlay' => false,                 // true = transparent header over a hero image
 *       'bodyClass'  => 'page-contact',
 *       'cdn'        => ['css' => [[url, integrity]], 'js' => [[url, integrity]]],   // third-party files
 *
 *       // Search engines and link previews (Facebook, WhatsApp, X ...):
 *       'description' => 'One or two sentences about the page.',
 *       'canonical'   => 'destination.php?slug=kandy',   // the page's main address (default: this file, no query)
 *       'image'       => 'assets/img/kandy.webp',        // preview picture
 *       'noindex'     => true,                           // keep private/utility pages out of search results
 *       'jsonLd'      => [[...schema.org data...]],      // structured data
 *   ];
 *   require __DIR__ . '/includes/layout/header.php';
 */

require_once __DIR__ . '/../security.php';

$page = ($page ?? []) + [
    'title'       => '',
    'description' => 'GO SRILANKA – a travel guide to Sri Lanka’s cities, beaches, hill country and wildlife.',
    'css'         => [],
    'js'          => [],
    'active'      => '',
    'navOverlay'  => false,
    'bodyClass'   => '',
    'cdn'         => [],
    'canonical'   => basename($_SERVER['SCRIPT_NAME'] ?? 'start.php'),
    'image'       => 'assets/img/ella.webp',
    'noindex'     => false,
    'jsonLd'      => [],
    'baseHref'    => false,   // true = resolve relative links from the site root (404.php)
];
$page['cdn'] += ['css' => [], 'js' => []];

$fullTitle    = $page['title'] === '' ? 'GO SRILANKA' : $page['title'] . ' - GO SRILANKA';
$canonicalUrl = site_url($page['canonical']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($page['baseHref']): ?>
        <base href="<?= e(site_url()) ?>">
    <?php endif; ?>
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($page['description']) ?>">
    <?php if ($page['noindex']): ?>
        <meta name="robots" content="noindex, nofollow">
    <?php else: ?>
        <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <?php endif; ?>
    <meta name="theme-color" content="#0e4a3f">
    <link rel="icon" href="<?= e(asset('assets/img/favicon.svg')) ?>" type="image/svg+xml">

    <!-- Link previews (Open Graph / X) -->
    <meta property="og:site_name" content="GO SRILANKA">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($page['title'] === '' ? 'GO SRILANKA – Sri Lanka travel guide' : $page['title']) ?>">
    <meta property="og:description" content="<?= e($page['description']) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
    <meta property="og:image" content="<?= e(site_url($page['image'])) ?>">
    <meta name="twitter:card" content="summary_large_image">

    <?php foreach ($page['jsonLd'] as $data): ?>
        <script type="application/ld+json"><?= json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
    <?php endforeach; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <?php foreach ($page['cdn']['css'] as [$url, $integrity]): ?>
        <link rel="stylesheet" href="<?= e($url) ?>" integrity="<?= e($integrity) ?>" crossorigin="anonymous">
    <?php endforeach; ?>

    <link rel="stylesheet" href="<?= e(asset('assets/css/base.css')) ?>">
    <?php foreach ($page['css'] as $stylesheet): ?>
        <link rel="stylesheet" href="<?= e(asset('assets/css/' . $stylesheet . '.css')) ?>">
    <?php endforeach; ?>
</head>
<body class="<?= e($page['bodyClass']) ?>">
<a class="skip-link" href="<?= $page['baseHref'] ? e(strtok($_SERVER['REQUEST_URI'] ?? '', '#')) : '' ?>#main">Skip to main content</a>
<?php
// Portfolio demo notice. Pages with the see-through header (home) show it inside the header (nav.php),
// because that header is positioned over the hero photo.
$demoBanner = is_demo()
    ? '<p class="demo-banner"><strong>Portfolio demo:</strong> this isn’t a real travel agency. Bookings and messages aren’t real, so please don’t enter real personal details.</p>'
    : '';
if (!$page['navOverlay']) {
    echo $demoBanner;
}
?>
<?php require __DIR__ . '/nav.php'; ?>
