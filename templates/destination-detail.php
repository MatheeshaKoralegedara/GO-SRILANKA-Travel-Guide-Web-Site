<?php
/**
 * @var array    $destination from destination.php (includes facts, seasons, activities)
 * @var int|null $month       month from the search, highlighted in the season bar
 */

$page = [
    'title'       => $destination['title'],
    'description' => $destination['tagline'],
    'css'         => ['destination-detail'],
    'active'      => 'destinations',
];
require __DIR__ . '/../includes/layout/header.php';

$name       = $destination['name'];
$bestMonths = destination_months($destination);
$mapUrl     = 'https://maps.google.com/maps?q=' . rawurlencode($destination['map_query']) . '&z=12&output=embed';
$highlights = text_lines($destination['about_highlights']);
?>
<main>
    <section class="container detail-top">
        <p class="breadcrumb"><a href="start.php">Home</a> / <a href="destination.php">Destinations</a> / <?= e($name) ?></p>

        <div class="detail-hero">
            <img src="assets/img/<?= e($destination['image']) ?>" alt="" width="1600" height="900" fetchpriority="high">
            <div class="detail-hero__panel">
                <p class="eyebrow detail-hero__eyebrow"><?= e($destination['province']) ?></p>
                <h1><?= e($destination['title']) ?></h1>
                <p><?= e($destination['tagline']) ?></p>
            </div>
        </div>

        <?php if ($destination['facts']): ?>
            <dl class="fact-tiles">
                <?php foreach ($destination['facts'] as $fact): ?>
                    <div class="fact-tile">
                        <dt><?= e($fact['label']) ?></dt>
                        <dd><?= e($fact['value']) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
    </section>

    <div class="container detail-body">
        <div class="detail-main">
            <section aria-labelledby="about-title">
                <h2 id="about-title">About <?= e($name) ?></h2>
                <div class="prose">
                    <?php foreach (text_paragraphs($destination['about']) as $paragraph): ?>
                        <p><?= e($paragraph) ?></p>
                    <?php endforeach; ?>
                    <?php if ($highlights): ?>
                        <ul>
                            <?php foreach ($highlights as $highlight): ?>
                                <li><?= e($highlight) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </section>

            <?php if ($destination['activities']): ?>
                <section aria-labelledby="todo-title">
                    <h2 id="todo-title">Top things to do</h2>
                    <div class="activity-grid">
                        <?php foreach ($destination['activities'] as $activity): ?>
                            <article class="activity-card">
                                <img src="assets/img/<?= e($activity['image']) ?>" alt="<?= e($activity['image_alt']) ?>" loading="lazy" width="640" height="400">
                                <div class="activity-card__body">
                                    <h3><?= e($activity['title']) ?></h3>
                                    <p><?= e($activity['description']) ?></p>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <section aria-labelledby="when-title">
                <h2 id="when-title">When to visit</h2>
                <p class="muted">Best time: <?= e($destination['best_time']) ?></p>

                <?php if ($bestMonths): ?>
                    <ol class="season-bar" aria-label="Month by month">
                        <?php foreach (MONTH_NAMES as $number => $monthName): ?>
                            <?php $good = in_array($number, $bestMonths, true); ?>
                            <li class="season-bar__month<?= $good ? ' is-good' : '' ?><?= $month === $number ? ' is-selected' : '' ?>">
                                <span class="season-bar__block" aria-hidden="true"></span>
                                <abbr title="<?= e($monthName) ?>"><?= e($monthName[0]) ?></abbr>
                                <span class="visually-hidden"><?= e($monthName) ?>: <?= $good ? 'good time to visit' : 'off-season' ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    <p class="season-legend">
                        <span><i class="season-legend__swatch is-good" aria-hidden="true"></i>Good time to visit</span>
                        <span><i class="season-legend__swatch" aria-hidden="true"></i>Off-season</span>
                    </p>
                <?php endif; ?>

                <?php if ($destination['seasons']): ?>
                    <div class="season-cards">
                        <?php foreach ($destination['seasons'] as $season): ?>
                            <div class="season-card">
                                <h3><?= e($season['name']) ?></h3>
                                <p class="season-card__period"><?= e($season['period']) ?></p>
                                <p><?= e($season['description']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <section aria-labelledby="map-title">
                <h2 id="map-title">Map</h2>
                <?php if (!empty($destination['nearby'])): ?>
                    <p class="muted">Nearby: <?= e($destination['nearby']) ?></p>
                <?php endif; ?>
                <iframe class="detail-map" src="<?= e($mapUrl) ?>" title="Map of <?= e($name) ?>"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </section>
        </div>

        <aside class="booking-card card card--raised" aria-labelledby="plan-title">
            <h2 id="plan-title">Plan a <?= e($name) ?> trip</h2>
            <p class="muted"><?= e($destination['tour_name']) ?></p>
            <form action="booknow.php" method="GET" class="booking-card__form">
                <input type="hidden" name="destination" value="<?= e($name) ?>">
                <div class="field">
                    <label for="plan-date">Travel date</label>
                    <input type="date" id="plan-date" name="date" min="<?= e(date('Y-m-d')) ?>">
                </div>
                <div class="field">
                    <label for="plan-adults">Adults</label>
                    <input type="number" id="plan-adults" name="adults" min="1" max="50" value="2">
                </div>
                <button type="submit" class="btn btn--primary btn--large btn--block">Continue to booking</button>
            </form>
            <p class="booking-card__note">No payment now — our team confirms availability and price by email.</p>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/../includes/layout/footer.php'; ?>
