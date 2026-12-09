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
];
$page['cdn'] += ['css' => [], 'js' => []];

$fullTitle = $page['title'] === '' ? 'GO SRILANKA' : $page['title'] . ' - GO SRILANKA';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($page['description']) ?>">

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
<?php require __DIR__ . '/nav.php'; ?>
