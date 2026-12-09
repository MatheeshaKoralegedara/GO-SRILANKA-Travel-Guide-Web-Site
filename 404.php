<?php
/* "Page not found" (Apache shows it for unknown addresses: see ErrorDocument in .htaccess). */

require_once __DIR__ . '/includes/security.php';

http_response_code(404);

// Apache may show this page for an address in another folder (e.g. /site/old/page.html),
// so 'baseHref' makes every link and stylesheet start from the site root.
$page = ['title' => 'Page not found', 'noindex' => true, 'baseHref' => true];
require __DIR__ . '/includes/layout/header.php';
?>
<main id="main" tabindex="-1" class="narrow-page">
    <h1>We couldn’t find that page</h1>
    <p class="lead">The link may be old, or the page has moved. Try one of these instead:</p>
    <div class="actions">
        <a class="btn btn--primary" href="destination.php">Browse destinations</a>
        <a class="btn btn--outline" href="start.php">Go to the home page</a>
    </div>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
