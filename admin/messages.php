<?php
require_once __DIR__ . '/../includes/admin.php';

// Delete a message
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_require_post();
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id !== false) {
        $stmt = $conn->prepare('DELETE FROM contacts WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
        admin_flash('Message deleted.');
    }
    admin_redirect('messages.php');
}

$messages = $conn->query('SELECT * FROM contacts ORDER BY created_at DESC, id DESC LIMIT 300')->fetch_all(MYSQLI_ASSOC);

$page = ['title' => 'Messages', 'section' => 'messages'];
require __DIR__ . '/../includes/layout/admin-header.php';
?>
<?php if ($messages): ?>
    <ul class="admin-messages">
        <?php foreach ($messages as $message): ?>
            <li class="admin-message">
                <div class="admin-message__head">
                    <div>
                        <h2><?= e($message['subject']) ?></h2>
                        <p><?= e($message['full_name']) ?> · <a href="mailto:<?= e($message['email']) ?>?subject=<?= e(rawurlencode('Re: ' . $message['subject'])) ?>"><?= e($message['email']) ?></a></p>
                    </div>
                    <time datetime="<?= e(date('c', strtotime($message['created_at']))) ?>"><?= e(date('j M Y, H:i', strtotime($message['created_at']))) ?></time>
                </div>
                <p class="admin-message__body"><?= nl2br(e($message['message'])) ?></p>
                <div class="admin-message__actions">
                    <a class="btn btn--primary" href="mailto:<?= e($message['email']) ?>?subject=<?= e(rawurlencode('Re: ' . $message['subject'])) ?>">Reply by email</a>
                    <form method="POST" action="messages.php" data-confirm="Delete this message from <?= e($message['full_name']) ?>?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $message['id'] ?>">
                        <button type="submit" class="btn btn--danger-outline">Delete</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p class="admin-empty">No messages yet.</p>
<?php endif; ?>
<?php require __DIR__ . '/../includes/layout/admin-footer.php'; ?>
