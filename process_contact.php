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
        <div class="notice notice--error" role="alert">
            Your message was not sent:
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <p style="text-align: center"><a class="text-link" href="contact.php">← Back to the contact form</a></p>
    <?php else: ?>
        <div class="notice notice--success" role="status">Message sent successfully! We'll get back to you soon.</div>
        <p style="text-align: center"><a class="text-link" href="start.php">Back to Home</a></p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
