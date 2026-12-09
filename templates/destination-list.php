<?php
/** @var array $destinations from destination.php */

$page = [
    'title'     => 'Destinations',
    'css'       => ['destinations'],
    'active'    => 'destinations',
    'bodyClass' => 'page-destinations',
];
require __DIR__ . '/../includes/layout/header.php';
?>
<main class="destinations-section">
    <h1 class="visually-hidden">Destinations</h1>
    <div class="destinations-grid">
        <?php foreach ($destinations as $destination): ?>
            <?php $detailUrl = 'destination.php?slug=' . rawurlencode($destination['slug']); ?>
            <article class="destination-card">
                <img src="assets/img/<?= e($destination['image']) ?>" alt="<?= e($destination['name']) ?>" loading="lazy" width="400" height="180">
                <span class="province-tag"><?= e($destination['province']) ?></span>
                <h2><?= e($destination['name']) ?></h2>
                <p><?= e($destination['card_summary']) ?></p>
                <ul>
                    <?php foreach (text_lines($destination['card_highlights']) as $highlight): ?>
                        <li><?= e($highlight) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p><strong>Best time:</strong> <?= e($destination['best_time']) ?></p>
                <?php if (!empty($destination['nearby'])): ?>
                    <p><strong>Nearby:</strong> <?= e($destination['nearby']) ?></p>
                <?php endif; ?>
                <a href="<?= e($detailUrl) ?>" class="details-button">View Details<span class="visually-hidden"> about <?= e($destination['name']) ?></span></a>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (!$destinations): ?>
        <p class="destinations-empty">No destinations have been published yet.</p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/../includes/layout/footer.php'; ?>
