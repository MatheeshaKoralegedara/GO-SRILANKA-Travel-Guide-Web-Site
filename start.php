<?php
require_once __DIR__ . '/includes/security.php';

// Old links (before the sign-in page existed) opened a login popup here.
if (isset($_GET['login_required'])) {
    header('Location: ' . login_url('destination.php'));
    exit;
}

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/destinations.php';
require_once __DIR__ . '/includes/wishlist.php';
require_once __DIR__ . '/includes/reviews.php';

$savedSlugs   = wishlist_slugs($conn);
$ratings      = rating_summaries($conn);
$destinations = get_published_destinations($conn);
$interests    = all_interests($destinations);
$month        = (int) date('n');

// Destinations that are ideal this month come first.
usort($destinations, fn ($a, $b) =>
    (int) in_array($month, destination_months($b), true) <=> (int) in_array($month, destination_months($a), true));

$page = [
    'title'      => 'Explore the Beauty of Sri Lanka',
    'css'        => ['cards', 'home'],
    'js'         => ['home'],
    'active'     => 'home',
    'navOverlay' => true,
    'bodyClass'  => 'page-home',
    'description' => 'Plan a Sri Lanka trip by season: beaches, hill country, ancient cities and wildlife, with the best months for each place and easy trip requests.',
    // Tell search engines about the business; left out on the portfolio demo, which isn't a real one.
    'jsonLd'     => is_demo() ? [] : [
        array_filter([
            '@context'    => 'https://schema.org',
            '@type'       => 'TravelAgency',
            'name'        => 'GO SRILANKA',
            'url'         => site_url('start.php'),
            'logo'        => site_url('assets/img/favicon.svg'),
            'image'       => site_url('assets/img/ella.webp'),
            'telephone'   => contact_info()['phone'] ?: null,
            'email'       => contact_info()['email'] ?: null,
            'address'     => ['@type' => 'PostalAddress', 'addressLocality' => 'Kelaniya', 'addressCountry' => 'LK'],
            'areaServed'  => 'Sri Lanka',
        ], fn ($value) => $value !== null),
    ],
];
require __DIR__ . '/includes/layout/header.php';
?>
<main id="main" tabindex="-1">
    <!-- HERO + SEARCH -->
    <section class="hero">
        <img class="hero__image" src="assets/img/ella.webp" alt="" width="1920" height="986" fetchpriority="high">
        <div class="container hero__content">
            <p class="eyebrow hero__eyebrow">Your island travel guide</p>
            <h1 class="hero__title">Explore the Beauty of Sri Lanka</h1>
            <p class="hero__text">Beaches, hill country, ancient cities and wildlife — find the right place for the month you travel, then book it in a few steps.</p>

            <form class="search-bar" action="destination.php" method="GET" role="search" aria-label="Find a destination">
                <label class="search-bar__field">
                    <span>Where to?</span>
                    <select name="slug">
                        <option value="">Anywhere in Sri Lanka</option>
                        <?php foreach ($destinations as $destination): ?>
                            <option value="<?= e($destination['slug']) ?>"><?= e($destination['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="search-bar__field">
                    <span>When</span>
                    <select name="month">
                        <option value="">Any month</option>
                        <?php foreach (MONTH_NAMES as $number => $name): ?>
                            <option value="<?= $number ?>"<?= $number === $month ? ' selected' : '' ?>><?= e($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="search-bar__field">
                    <span>Interested in</span>
                    <select name="interest">
                        <option value="">Everything</option>
                        <?php foreach ($interests as $interest): ?>
                            <option value="<?= e($interest) ?>"><?= e($interest) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit" class="btn btn--primary search-bar__submit">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    Search
                </button>
            </form>
        </div>
    </section>

    <!-- SEASON-AWARE PICKS -->
    <section class="section container" aria-labelledby="season-title">
        <div class="section-head">
            <div>
                <p class="eyebrow">Plan by season</p>
                <h2 id="season-title">Where to go in <span data-month-name><?= e(MONTH_NAMES[$month]) ?></span></h2>
            </div>
            <p>Sri Lanka has two monsoons, so the best coast changes through the year. Pick a month and filter by what you love.</p>
        </div>

        <div class="season-filters">
            <div class="pill-group" role="group" aria-label="Travel month">
                <?php foreach (MONTH_NAMES as $number => $name): ?>
                    <button type="button" class="pill" data-month="<?= $number ?>" aria-pressed="<?= $number === $month ? 'true' : 'false' ?>">
                        <abbr title="<?= e($name) ?>"><?= e(substr($name, 0, 3)) ?></abbr>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="pill-group" role="group" aria-label="Interest">
                <button type="button" class="pill pill--accent" data-interest="" aria-pressed="true">All</button>
                <?php foreach ($interests as $interest): ?>
                    <button type="button" class="pill pill--accent" data-interest="<?= e($interest) ?>" aria-pressed="false"><?= e($interest) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="dest-grid" data-season-grid aria-live="polite">
            <?php
            $headingLevel = 3;
            foreach ($destinations as $destination) {
                require __DIR__ . '/templates/partials/destination-card.php';
            }
            ?>
        </div>
        <p class="empty-state" data-season-empty hidden>No destinations match that interest yet.</p>
    </section>

    <!-- WHY US -->
    <section class="container features" aria-label="Why plan with GO SRILANKA">
        <div class="feature">
            <svg aria-hidden="true" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
            <h3>Plan by season</h3>
            <p>Every destination shows its best months, so you never land on a rainy coast.</p>
        </div>
        <div class="feature">
            <svg aria-hidden="true" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2-6-2z"/><path d="M9 4v14M15 6v14"/></svg>
            <h3>See it on the map</h3>
            <p>Find where each city sits on the island and pick places that fit one route.</p>
        </div>
        <div class="feature">
            <svg aria-hidden="true" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            <h3>Book in 4 steps</h3>
            <p>Choose your trip, travellers and extras, then send a request — no payment up front.</p>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="container cta-band">
        <div>
            <h2>Not sure where to start?</h2>
            <p>Tell us when you’re coming and what you love, and our team will suggest a route.</p>
        </div>
        <a href="booknow.php" class="btn btn--accent btn--large">Start planning</a>
    </section>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
