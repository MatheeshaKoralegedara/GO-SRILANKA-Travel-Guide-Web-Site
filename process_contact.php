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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $errors ? 'Message not sent' : 'Message sent' ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            padding: 40px;
            text-align: center;
        }
        .message {
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 500px;
            margin: 40px auto;
            font-size: 18px;
        }
        .message ul {
            text-align: left;
            font-size: 16px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<?php if ($errors): ?>
    <div class="message error">
        Your message was not sent:
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <a href="contact.php">← Back to the contact form</a>
    </div>
<?php else: ?>
    <div class="message success">
        Message sent successfully!<br>
        <a href="start.php">Back to Home</a>
    </div>
<?php endif; ?>
</body>
</html>
