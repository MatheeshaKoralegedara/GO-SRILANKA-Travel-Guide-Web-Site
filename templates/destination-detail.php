<?php
/** @var array $destination from destination.php (includes facts, seasons, activities) */

$page = [
    'title'       => $destination['title'],
    'description' => $destination['tagline'],
    'css'         => ['destination-detail'],
    'active'      => 'destinations',
    'bodyClass'   => 'page-destination',
];
require __DIR__ . '/../includes/layout/header.php';

$name     = $destination['name'];
$bookUrl  = 'booknow.php?destination=' . rawurlencode($name);
$mapUrl   = 'https://maps.google.com/maps?q=' . rawurlencode($destination['map_query']) . '&z=12&output=embed';
?>
<section class="destination-hero" style="--hero-image: url('assets/img/<?= e($destination['image']) ?>')">
    <div class="destination-hero__content">
        <h1><?= e($destination['title']) ?></h1>
        <p><?= e($destination['tagline']) ?></p>
        <a href="<?= e($bookUrl) ?>" class="btn btn--success btn--large">Explore <?= e($name) ?></a>
    </div>
</section>

<?php if ($destination['facts']): ?>
    <section class="info-bar container" aria-label="Quick facts">
        <?php foreach ($destination['facts'] as $fact): ?>
            <div class="info-item">
                <p class="info-item__value"><?= e($fact['value']) ?></p>
                <p class="info-item__label"><?= e($fact['label']) ?></p>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<main class="main-content container">
    <section class="content-section">
        <h2 class="section-heading">About <?= e($destination['title']) ?></h2>
        <?php foreach (text_paragraphs($destination['about']) as $paragraph): ?>
            <p><?= e($paragraph) ?></p>
        <?php endforeach; ?>
        <?php $highlights = text_lines($destination['about_highlights']); ?>
        <?php if ($highlights): ?>
            <ul class="highlight-list">
                <?php foreach ($highlights as $highlight): ?>
                    <li><?= e($highlight) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <?php if ($destination['seasons']): ?>
        <section class="content-section">
            <h2 class="section-heading">Best Time to Visit</h2>
            <div class="season-grid">
                <?php foreach ($destination['seasons'] as $season): ?>
                    <div class="season-card">
                        <h3><?= e($season['name']) ?></h3>
                        <p class="season-card__period"><?= e($season['period']) ?></p>
                        <p><?= e($season['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($destination['activities']): ?>
        <section class="content-section">
            <h2 class="section-heading">Featured Activities</h2>
            <div class="activity-grid">
                <?php foreach ($destination['activities'] as $activity): ?>
                    <article class="activity-card">
                        <img src="assets/img/<?= e($activity['image']) ?>" alt="<?= e($activity['image_alt']) ?>" loading="lazy" width="400" height="200">
                        <div class="activity-card__content">
                            <h3><?= e($activity['title']) ?></h3>
                            <p><?= e($activity['description']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="map-section">
        <h2 class="section-heading">Map of <?= e($name) ?></h2>
        <iframe src="<?= e($mapUrl) ?>" title="Map of <?= e($name) ?>" width="100%" height="350"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </section>
</main>
<?php require __DIR__ . '/../includes/layout/footer.php'; ?>
