<?php
/*
 * Heart button that saves a destination to the wishlist.
 * Needs: $destination (with slug and name), $savedSlugs (from wishlist_slugs()).
 * Guests get a link to sign in; it works without JavaScript (main.js makes it instant).
 */

$isSaved    = in_array($destination['slug'], $savedSlugs ?? [], true);
$heartIcon  = '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7.5-4.6-9.6-9.3C.9 8.2 3 4.5 6.6 4.5c2.1 0 3.6 1.2 5.4 3.3 1.8-2.1 3.3-3.3 5.4-3.3 3.6 0 5.7 3.7 4.2 7.2C19.5 16.4 12 21 12 21z"/></svg>';
?>
<?php if (is_logged_in()): ?>
    <form class="save-form" action="wishlist_toggle.php" method="POST" data-save-form>
        <?= csrf_field() ?>
        <input type="hidden" name="slug" value="<?= e($destination['slug']) ?>">
        <input type="hidden" name="return" value="<?= e(current_page()) ?>">
        <button type="submit" class="save-btn" data-save-slug="<?= e($destination['slug']) ?>"
                aria-pressed="<?= $isSaved ? 'true' : 'false' ?>" aria-label="Save <?= e($destination['name']) ?>"
                title="Save to your wishlist"><?= $heartIcon ?></button>
    </form>
<?php else: ?>
    <a class="save-btn" href="<?= e(login_url()) ?>" aria-label="Sign in to save <?= e($destination['name']) ?>"
       title="Sign in to save"><?= $heartIcon ?></a>
<?php endif; ?>
