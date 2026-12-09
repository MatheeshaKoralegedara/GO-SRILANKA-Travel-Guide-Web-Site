<?php
require_once __DIR__ . '/../includes/admin.php';

// Publish or hide a destination
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_require_post();
    $id        = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $published = ($_POST['is_published'] ?? '') === '1' ? 1 : 0;
    if ($id !== false) {
        $stmt = $conn->prepare('UPDATE destinations SET is_published = ? WHERE id = ?');
        $stmt->bind_param('ii', $published, $id);
        $stmt->execute();
        $stmt->close();
        admin_flash($published ? 'Destination is visible on the site.' : 'Destination is hidden from the site.');
    }
    admin_redirect('destinations.php');
}

$destinations = $conn->query(
    'SELECT id, slug, name, province, image, is_published, sort_order, updated_at
     FROM destinations ORDER BY sort_order, name'
)->fetch_all(MYSQLI_ASSOC);

$page = ['title' => 'Destinations', 'section' => 'destinations'];
require __DIR__ . '/../includes/layout/admin-header.php';
?>
<p class="admin-intro">Edit the text, best months and map position of each destination. Photos, facts, seasons and activities are in <code>database/seed.sql</code>.</p>

<table class="admin-table">
    <thead>
        <tr><th scope="col"><span class="visually-hidden">Photo</span></th><th scope="col">Destination</th><th scope="col">Order</th><th scope="col">On the site</th><th scope="col">Last changed</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr>
    </thead>
    <tbody>
        <?php foreach ($destinations as $destination): ?>
            <tr>
                <td><img class="admin-thumb" src="../assets/img/<?= e($destination['image']) ?>" alt="" width="64" height="48" loading="lazy"></td>
                <td>
                    <strong><?= e($destination['name']) ?></strong><br>
                    <span class="muted"><?= e($destination['province']) ?></span>
                </td>
                <td><?= (int) $destination['sort_order'] ?></td>
                <td>
                    <form method="POST" action="destinations.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $destination['id'] ?>">
                        <?php if ($destination['is_published']): ?>
                            <span class="status status--confirmed">Visible</span>
                            <button type="submit" name="is_published" value="0" class="admin-link-btn">Hide</button>
                        <?php else: ?>
                            <span class="status status--cancelled">Hidden</span>
                            <button type="submit" name="is_published" value="1" class="admin-link-btn">Show</button>
                        <?php endif; ?>
                    </form>
                </td>
                <td><?= e(date('j M Y', strtotime($destination['updated_at']))) ?></td>
                <td class="admin-table__actions">
                    <a class="btn btn--outline" href="destination-edit.php?id=<?= (int) $destination['id'] ?>">Edit</a>
                    <?php if ($destination['is_published']): ?>
                        <a href="../destination.php?slug=<?= e(rawurlencode($destination['slug'])) ?>">View</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../includes/layout/admin-footer.php'; ?>
