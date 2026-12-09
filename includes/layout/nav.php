<?php
/*
 * Site navigation, the same on every page. Included by header.php.
 * Guests who click Sign in / Book a trip go to login.php and come back here afterwards.
 */

$navLinks = [
    'home'         => ['start.php', 'Home'],
    'destinations' => ['destination.php', 'Destinations'],
    'book'         => ['booknow.php', 'Plan a trip'],
    'contact'      => ['contact.php', 'Contact'],
];
$overlay = $page['navOverlay'];
?>
<header class="site-header<?= $overlay ? ' site-header--overlay' : '' ?>">
    <?= $overlay ? $demoBanner : '' ?>
    <div class="container site-header__inner">
        <a href="start.php" class="site-logo">
            <svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="<?= $overlay ? '#F2A93B' : '#C98516' ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2c3 4 5 7 5 11a5 5 0 0 1-10 0c0-4 2-7 5-11z"/><path d="M12 22v-6"/></svg>
            GO SRILANKA
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Main">
            <ul class="site-nav__links">
                <?php foreach ($navLinks as $key => [$href, $label]): ?>
                    <li><a href="<?= e($href) ?>"<?= $page['active'] === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>

            <div class="site-nav__actions">
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <a href="admin/index.php" class="site-nav__link">Admin</a>
                    <?php endif; ?>
                    <a href="my-trips.php" class="site-nav__account"<?= $page['active'] === 'trips' ? ' aria-current="page"' : '' ?>>
                        <span class="site-nav__avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($_SESSION['username'], 0, 1))) ?></span>
                        My trips
                    </a>
                    <a href="logout.php" class="btn <?= $overlay ? 'btn--ghost-light' : 'btn--outline' ?>">Log out</a>
                <?php else: ?>
                    <a href="<?= e(login_url()) ?>" class="btn <?= $overlay ? 'btn--ghost-light' : 'btn--outline' ?>">Sign in</a>
                <?php endif; ?>
                <a href="booknow.php" class="btn btn--accent">Book a trip</a>
            </div>
        </nav>
    </div>
</header>
