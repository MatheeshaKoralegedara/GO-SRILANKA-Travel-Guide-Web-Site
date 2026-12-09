<?php
/*
 * Admin page start: <head> and the sidebar. Set $page = ['title' => ..., 'section' => key of ADMIN_SECTIONS].
 * Pages in admin/ link to the main site with "../".
 */

$page = ($page ?? []) + ['title' => 'Admin', 'section' => ''];
$adminFlash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($page['title']) ?> - GO SRILANKA admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="../<?= e(asset('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="../<?= e(asset('assets/css/admin.css')) ?>">
</head>
<body class="admin">
<a class="skip-link" href="#main">Skip to main content</a>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="index.php" class="admin-sidebar__brand">GO SRILANKA <span>Admin</span></a>
        <nav aria-label="Admin">
            <ul>
                <?php foreach (ADMIN_SECTIONS as $key => [$href, $label]): ?>
                    <li><a href="<?= e($href) ?>"<?= $page['section'] === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <div class="admin-sidebar__footer">
            <span>Signed in as <strong><?= e($_SESSION['username']) ?></strong></span>
            <a href="../start.php">View site</a>
            <a href="../logout.php">Log out</a>
        </div>
    </aside>

    <main id="main" tabindex="-1" class="admin-main">
        <h1><?= e($page['title']) ?></h1>
        <?php if ($adminFlash): ?>
            <div class="notice notice--<?= $adminFlash[0] === 'success' ? 'success' : 'error' ?>" role="<?= $adminFlash[0] === 'success' ? 'status' : 'alert' ?>"><?= e($adminFlash[1]) ?></div>
        <?php endif; ?>
