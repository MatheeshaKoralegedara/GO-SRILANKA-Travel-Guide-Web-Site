<?php
/*
 * Site navigation, the same on every page. Included by header.php.
 * Guests who click Login / Book Now go to the home page, where the login popup opens.
 * (On the home page itself, assets/js/auth-modal.js opens the popup without reloading.)
 */

$loginUrl = 'start.php?login_required=true';
$navLinks = [
    'home'         => ['start.php', 'Home'],
    'destinations' => ['destination.php', 'Destinations'],
    'contact'      => ['contact.php', 'Contact Us'],
];
?>
<header class="site-header<?= $page['navOverlay'] ? ' site-header--overlay' : '' ?>">
    <div class="container site-header__inner">
        <a href="start.php" class="site-logo">GO SRILANKA</a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>

        <nav id="site-nav" class="site-nav" aria-label="Main">
            <ul class="site-nav__links">
                <?php foreach ($navLinks as $key => [$href, $label]): ?>
                    <li>
                        <a href="<?= e($href) ?>"<?= $page['active'] === $key ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>

                <?php if (is_logged_in()): ?>
                    <li><a href="logout.php">Logout (<?= e($_SESSION['username']) ?>)</a></li>
                <?php else: ?>
                    <li><a href="<?= e($loginUrl) ?>" class="js-open-login">Login</a></li>
                <?php endif; ?>
            </ul>

            <?php if (is_logged_in()): ?>
                <a href="booknow.php" class="btn btn--accent site-nav__cta"<?= $page['active'] === 'book' ? ' aria-current="page"' : '' ?>>Book Now</a>
            <?php else: ?>
                <a href="<?= e($loginUrl) ?>" class="btn btn--accent site-nav__cta js-open-login">Book Now</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
