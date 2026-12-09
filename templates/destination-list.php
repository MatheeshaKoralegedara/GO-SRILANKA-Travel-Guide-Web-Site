<?php
/**
 * @var array $allDestinations every published destination (for the map)
 * @var array $destinations    the ones matching the filters
 * @var array $interests
 * @var array $filters         ['q' => string, 'interest' => string, 'month' => ?int]
 */

$page = [
    'title'  => 'Destinations',
    'description' => 'Sri Lanka destinations on a map, with the best months to visit each one: Colombo, Kandy, Ella, Trincomalee, Hambantota and Kurunegala.',
    'css'    => ['cards', 'destinations'],
    'js'     => ['destinations'],
    'active' => 'destinations',
    // Interactive map (Leaflet + OpenStreetMap). Without it, the drawn island map below is shown.
    'cdn'    => [
        'css' => [['https://unpkg.com/leaflet@1.9.4/dist/leaflet.css', 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=']],
        'js'  => [['https://unpkg.com/leaflet@1.9.4/dist/leaflet.js', 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=']],
    ],
];
require __DIR__ . '/../includes/layout/header.php';

$month         = $filters['month'];
$visibleSlugs  = array_column($destinations, 'slug');
$hasFilters    = $filters['q'] !== '' || $filters['interest'] !== '' || $month !== null;
?>
<main id="main" tabindex="-1">
    <header class="page-header container">
        <p class="breadcrumb"><a href="start.php">Home</a> / Destinations</p>
        <h1>Destinations</h1>
        <p class="lead">Cities, coasts and hill country — filter by what you love and when you travel.</p>
    </header>

    <div class="container explore">
        <aside class="explore__side">
            <div class="map-card">
                <h2 class="map-card__title">On the map</h2>
                <div class="island-map" data-live-map>
                    <img src="assets/img/sri-lanka-map.svg" alt="" width="235" height="405">
                    <?php foreach ($allDestinations as $destination): ?>
                        <?php $pin = map_pin_position($destination); if (!$pin) { continue; } ?>
                        <a class="map-pin<?= $pin['left'] > 55 ? ' map-pin--label-left' : '' ?><?= in_array($destination['slug'], $visibleSlugs, true) ? '' : ' is-dimmed' ?>"
                           href="destination.php?slug=<?= e(rawurlencode($destination['slug'])) ?>"
                           data-lat="<?= e($destination['latitude']) ?>" data-lng="<?= e($destination['longitude']) ?>"
                           data-name="<?= e($destination['name']) ?>" data-province="<?= e($destination['province']) ?>"
                           style="left: <?= $pin['left'] ?>%; top: <?= $pin['top'] ?>%">
                            <span class="map-pin__dot" aria-hidden="true"></span>
                            <span class="map-pin__label"><?= e($destination['name']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <form class="filter-card card" action="destination.php" method="GET" data-auto-submit>
                <div class="filter-card__head">
                    <h2>Filters</h2>
                    <?php if ($hasFilters): ?>
                        <a href="destination.php">Reset</a>
                    <?php endif; ?>
                </div>

                <div class="field">
                    <label for="q">Search</label>
                    <input type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="City, beach, park…">
                </div>

                <fieldset class="field">
                    <legend>Interest</legend>
                    <div class="pill-group">
                        <?php foreach (array_merge([''], $interests) as $interest): ?>
                            <label class="pill pill-radio<?= $filters['interest'] === $interest ? ' is-active' : '' ?>">
                                <input type="radio" name="interest" value="<?= e($interest) ?>"<?= $filters['interest'] === $interest ? ' checked' : '' ?>>
                                <?= $interest === '' ? 'All' : e($interest) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div class="field">
                    <label for="month">Travel month</label>
                    <select id="month" name="month">
                        <option value="">Any month</option>
                        <?php foreach (MONTH_NAMES as $number => $name): ?>
                            <option value="<?= $number ?>"<?= $month === $number ? ' selected' : '' ?>><?= e($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn--primary btn--block" data-submit-button>Apply filters</button>
            </form>
        </aside>

        <section class="explore__results" aria-labelledby="results-count">
            <p class="results-count" id="results-count" role="status">
                <strong><?= count($destinations) ?></strong> <?= count($destinations) === 1 ? 'destination' : 'destinations' ?>
                <?php if ($month !== null): ?> · best matches for <?= e(MONTH_NAMES[$month]) ?> first<?php endif; ?>
            </p>

            <?php if ($destinations): ?>
                <div class="dest-grid">
                    <?php
                    $headingLevel = 2;
                    $showTags = true;
                    foreach ($destinations as $destination) {
                        require __DIR__ . '/partials/destination-card.php';
                    }
                    ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>No destinations match those filters.</p>
                    <p><a href="destination.php">Show all destinations</a></p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php require __DIR__ . '/../includes/layout/footer.php'; ?>
