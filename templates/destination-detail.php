<?php
/**
 * @var array    $destination from destination.php (includes facts, seasons, activities)
 * @var int|null $month       month from the search, highlighted in the season bar
 */

$detailPath = 'destination.php?slug=' . rawurlencode($destination['slug']);
$page = [
    'title'       => $destination['title'],
    'description' => $destination['card_summary'],
    'css'         => ['destination-detail'],
    'active'      => 'destinations',
    'canonical'   => $detailPath,
    'image'       => 'assets/img/' . $destination['image'],
    'jsonLd'      => [
        array_filter([
            '@context'    => 'https://schema.org',
            '@type'       => 'TouristDestination',
            'name'        => $destination['name'],
            'description' => $destination['tagline'],
            'url'         => site_url($detailPath),
            'image'       => site_url('assets/img/' . $destination['image']),
            'address'     => ['@type' => 'PostalAddress', 'addressRegion' => $destination['province'], 'addressCountry' => 'LK'],
            'geo'         => $destination['latitude'] === null ? null : [
                '@type'     => 'GeoCoordinates',
                'latitude'  => (float) $destination['latitude'],
                'longitude' => (float) $destination['longitude'],
            ],
            'touristType' => destination_tags($destination) ?: null,
        ], fn ($value) => $value !== null),
        [
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('start.php')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Destinations', 'item' => site_url('destination.php')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $destination['name'], 'item' => site_url($detailPath)],
            ],
        ],
    ],
];
require __DIR__ . '/../includes/layout/header.php';

$name       = $destination['name'];
$bestMonths = destination_months($destination);
$mapUrl     = 'https://maps.google.com/maps?q=' . rawurlencode($destination['map_query']) . '&z=12&output=embed';
$highlights = text_lines($destination['about_highlights']);

// Reviews
$reviews       = destination_reviews($conn, $destination['slug']);
$ratingSummary = $ratings[$destination['slug']] ?? null;
$userId        = is_logged_in() ? (int) $_SESSION['user_id'] : 0;
$canReview     = $userId && user_can_review($conn, $userId, $name);
$myReview      = current(array_filter($reviews, fn ($r) => (int) $r['user_id'] === $userId)) ?: null;
$reviewFlash   = $_SESSION['review_flash'] ?? null;
unset($_SESSION['review_flash']);
$reviewOld     = $reviewFlash['old'] ?? ['rating' => $myReview['rating'] ?? '', 'comment' => $myReview['comment'] ?? ''];
?>
<main id="main" tabindex="-1">
    <section class="container detail-top">
        <p class="breadcrumb"><a href="start.php">Home</a> / <a href="destination.php">Destinations</a> / <?= e($name) ?></p>

        <div class="detail-hero">
            <img src="assets/img/<?= e($destination['image']) ?>" alt="" width="1600" height="900" fetchpriority="high">
            <div class="detail-hero__panel">
                <p class="eyebrow detail-hero__eyebrow"><?= e($destination['province']) ?></p>
                <h1><?= e($destination['title']) ?></h1>
                <p><?= e($destination['tagline']) ?></p>
                <div class="detail-hero__meta">
                    <?php if ($ratingSummary): ?>
                        <a class="detail-hero__rating" href="#reviews">
                            <?= stars_html($ratingSummary['average']) ?>
                            <?= e($ratingSummary['average']) ?> · <?= $ratingSummary['count'] ?> <?= $ratingSummary['count'] === 1 ? 'review' : 'reviews' ?>
                        </a>
                    <?php endif; ?>
                    <?php require __DIR__ . '/partials/save-button.php'; ?>
                </div>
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

            <section id="reviews" class="reviews" aria-labelledby="reviews-title">
                <div class="reviews__head">
                    <h2 id="reviews-title">Traveller reviews</h2>
                    <?php if ($ratingSummary): ?>
                        <p class="reviews__summary">
                            <?= stars_html($ratingSummary['average']) ?>
                            <strong><?= e($ratingSummary['average']) ?></strong> out of 5 · <?= $ratingSummary['count'] ?> <?= $ratingSummary['count'] === 1 ? 'review' : 'reviews' ?>
                        </p>
                    <?php endif; ?>
                </div>

                <?php if ($reviewFlash && isset($reviewFlash['success'])): ?>
                    <div class="notice notice--success" role="status"><?= e($reviewFlash['success']) ?></div>
                <?php endif; ?>

                <?php if ($canReview): ?>
                    <form class="card review-form" action="review_submit.php" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="slug" value="<?= e($destination['slug']) ?>">
                        <h3><?= $myReview ? 'Update your review' : 'How was your trip?' ?></h3>

                        <?php if ($reviewFlash && isset($reviewFlash['errors'])): ?>
                            <div class="notice notice--error" role="alert">
                                <ul>
                                    <?php foreach ($reviewFlash['errors'] as $error): ?>
                                        <li><?= e($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <fieldset class="star-input">
                            <legend class="field__label">Your rating</legend>
                            <div class="star-input__options">
                                <?php for ($star = 5; $star >= 1; $star--): ?>
                                    <input type="radio" id="rating-<?= $star ?>" name="rating" value="<?= $star ?>"
                                           <?= (int) $reviewOld['rating'] === $star ? 'checked' : '' ?> required>
                                    <label for="rating-<?= $star ?>" title="<?= $star ?> <?= $star === 1 ? 'star' : 'stars' ?>">
                                        <span aria-hidden="true">★</span><span class="visually-hidden"><?= $star ?> <?= $star === 1 ? 'star' : 'stars' ?></span>
                                    </label>
                                <?php endfor; ?>
                            </div>
                        </fieldset>

                        <div class="field">
                            <label for="review-comment">Your review</label>
                            <textarea id="review-comment" name="comment" rows="4" required
                                      minlength="<?= REVIEW_MIN_LENGTH ?>" maxlength="<?= REVIEW_MAX_LENGTH ?>"
                                      placeholder="What did you enjoy? Any tips for other travellers?"><?= e($reviewOld['comment']) ?></textarea>
                        </div>
                        <button type="submit" class="btn btn--primary"><?= $myReview ? 'Update review' : 'Post review' ?></button>
                    </form>
                <?php elseif ($userId): ?>
                    <p class="reviews__note">Reviews come from travellers with a confirmed trip to <?= e($name) ?>. You can add yours once your trip has started.</p>
                <?php else: ?>
                    <p class="reviews__note">Travelled here with us? <a href="<?= e(login_url()) ?>">Sign in</a> to write a review.</p>
                <?php endif; ?>

                <?php if ($reviews): ?>
                    <ul class="review-list">
                        <?php foreach ($reviews as $review): ?>
                            <li class="review">
                                <div class="review__head">
                                    <span class="review__avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($review['username'], 0, 1))) ?></span>
                                    <div>
                                        <strong><?= e($review['username']) ?></strong>
                                        <span class="review__date"><?= e(date('F Y', strtotime($review['created_at']))) ?></span>
                                    </div>
                                    <?= stars_html((float) $review['rating']) ?>
                                </div>
                                <p><?= nl2br(e($review['comment'])) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif (!$canReview): ?>
                    <p class="muted">No reviews yet.</p>
                <?php endif; ?>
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
