<?php
require_once __DIR__ . '/includes/security.php';
require_valid_post();
require_once __DIR__ . '/db_connect.php';

$fullName = trim((string) ($_POST['contactFullName'] ?? ''));
$email    = trim((string) ($_POST['contactEmail'] ?? ''));
$subject  = trim((string) ($_POST['contactSubject'] ?? ''));
$message  = trim((string) ($_POST['contactMessage'] ?? ''));

$errors = [];
if ($fullName === '' || mb_strlen($fullName) > 100) {
    $errors[] = 'Please enter your full name (up to 100 characters).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($subject === '' || mb_strlen($subject) > 150) {
    $errors[] = 'Please enter a subject (up to 150 characters).';
}
if ($message === '' || mb_strlen($message) > 5000) {
    $errors[] = 'Please enter a message (up to 5000 characters).';
}

if (!$errors) {
    $stmt = $conn->prepare('INSERT INTO contacts (full_name, email, subject, message) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $fullName, $email, $subject, $message);
    $stmt->execute();
    $stmt->close();
}

$page = ['title' => $errors ? 'Message not sent' : 'Message sent', 'active' => 'contact'];
require __DIR__ . '/includes/layout/header.php';
?>
<main class="narrow-page">
    <?php if ($errors): ?>
        <h1>Message not sent</h1>
        <div class="notice notice--error" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="actions"><a class="btn btn--primary" href="contact.php">Back to the contact form</a></div>
    <?php else: ?>
        <h1>Message sent</h1>
        <div class="notice notice--success" role="status">Thanks, <?= e($fullName) ?>. We’ll reply to <?= e($email) ?> soon.</div>
        <div class="actions">
            <a class="btn btn--primary" href="destination.php">Explore destinations</a>
            <a class="btn btn--outline" href="start.php">Back to home</a>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
