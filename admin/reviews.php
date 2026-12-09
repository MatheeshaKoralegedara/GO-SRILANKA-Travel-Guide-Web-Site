<?php
require_once __DIR__ . '/../includes/admin.php';
require_once __DIR__ . '/../includes/reviews.php';

// Remove a review (spam or abuse)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_require_post();
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id !== false) {
        $stmt = $conn->prepare('DELETE FROM reviews WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        admin_flash('Review removed.');
    }
    admin_redirect('reviews.php');
}

$reviews = $conn->query(
    'SELECT r.*, u.username, d.name AS destination_name
     FROM reviews r
     JOIN users u ON u.id = r.user_id
     LEFT JOIN destinations d ON d.slug = r.destination_slug
     ORDER BY r.created_at DESC, r.id DESC
     LIMIT 300'
)->fetch_all(MYSQLI_ASSOC);

$page = ['title' => 'Reviews', 'section' => 'reviews'];
require __DIR__ . '/../includes/layout/admin-header.php';
?>
<?php if ($reviews): ?>
    <table class="admin-table">
        <thead>
            <tr><th scope="col">Destination</th><th scope="col">Traveller</th><th scope="col">Rating</th><th scope="col">Review</th><th scope="col">Date</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr>
        </thead>
        <tbody>
            <?php foreach ($reviews as $review): ?>
                <tr>
                    <td><a href="../destination.php?slug=<?= e(rawurlencode($review['destination_slug'])) ?>#reviews"><?= e($review['destination_name'] ?? $review['destination_slug']) ?></a></td>
                    <td><?= e($review['username']) ?></td>
                    <td><?= stars_html((float) $review['rating']) ?></td>
                    <td class="admin-table__text"><?= nl2br(e($review['comment'])) ?></td>
                    <td><?= e(date('j M Y', strtotime($review['created_at']))) ?></td>
                    <td>
                        <form method="POST" action="reviews.php" data-confirm="Remove this review by <?= e($review['username']) ?>?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $review['id'] ?>">
                            <button type="submit" class="btn btn--danger-outline">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="admin-empty">No reviews yet.</p>
<?php endif; ?>
<?php require __DIR__ . '/../includes/layout/admin-footer.php'; ?>
