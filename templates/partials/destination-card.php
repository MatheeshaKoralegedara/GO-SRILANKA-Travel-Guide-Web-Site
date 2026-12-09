<?php
/*
 * One destination card (home page and destinations list).
 * Needs: $destination (row from get_published_destinations), $month (1–12 or null),
 *        $headingLevel (2 or 3), optional $showTags (bool),
 *        $savedSlugs (from wishlist_slugs()) and $ratings (from rating_summaries()).
 */

$tags      = destination_tags($destination);
$months    = destination_months($destination);
$ideal     = $month !== null && in_array($month, $months, true);
$detailUrl = 'destination.php?slug=' . rawurlencode($destination['slug']);
$h         = 'h' . ($headingLevel ?? 3);
$rating    = $ratings[$destination['slug']] ?? null;
?>
<article class="dest-card<?= $month !== null && !$ideal ? ' is-off-season' : '' ?>"
         data-tags="<?= e(implode('|', $tags)) ?>"
         data-months="<?= e(implode(',', $months)) ?>"
         data-name="<?= e(strtolower($destination['name'] . ' ' . $destination['province'])) ?>">
    <div class="dest-card__media">
        <img src="assets/img/<?= e($destination['image']) ?>" alt="" loading="lazy" width="640" height="480">
        <?php if ($month !== null): ?>
            <span class="dest-card__badge badge<?= $ideal ? '' : ' badge--dark' ?>">
                <?= $ideal ? 'Ideal in ' . e(substr(MONTH_NAMES[$month], 0, 3)) : 'Off-season' ?>
            </span>
        <?php endif; ?>
        <?php require __DIR__ . '/save-button.php'; ?>
    </div>
    <div class="dest-card__body">
        <span class="dest-card__province"><?= e($destination['province']) ?></span>
        <<?= $h ?> class="dest-card__title">
            <a href="<?= e($detailUrl) ?>" class="dest-card__link"><?= e($destination['name']) ?></a>
        </<?= $h ?>>
        <?php if ($rating): ?>
            <p class="dest-card__rating"><?= stars_html($rating['average']) ?> <?= e($rating['average']) ?> <span>(<?= $rating['count'] ?>)</span></p>
        <?php endif; ?>
        <p class="dest-card__summary"><?= e($destination['card_summary']) ?></p>
        <?php if (!empty($showTags) && $tags): ?>
            <div class="dest-card__tags">
                <?php foreach ($tags as $tag): ?>
                    <span class="tag"><?= e($tag) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p class="dest-card__best">Best: <?= e($destination['best_time']) ?></p>
    </div>
</article>
