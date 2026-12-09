<?php
/*
 * Give a user access to the admin area (or take it away).
 *
 *   C:\xampp\php\php.exe tools\make-admin.php <username>          -> make admin
 *   C:\xampp\php\php.exe tools\make-admin.php <username> --remove -> back to a normal user
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$username = $argv[1] ?? '';
if ($username === '') {
    fwrite(STDERR, "Usage: php tools/make-admin.php <username> [--remove]\n");
    exit(1);
}
$role = in_array('--remove', $argv, true) ? 'user' : 'admin';

require __DIR__ . '/../db_connect.php';

$stmt = $conn->prepare('UPDATE users SET role = ? WHERE username = ?');
$stmt->bind_param('ss', $role, $username);
$stmt->execute();

$check = $conn->prepare('SELECT role FROM users WHERE username = ?');
$check->bind_param('s', $username);
$check->execute();
$current = $check->get_result()->fetch_column();

if ($current === false) {
    fwrite(STDERR, "No user called \"$username\".\n");
    exit(1);
}

echo $current === 'admin'
    ? "$username can now open the admin area (admin/). They may need to sign in again to see the Admin link.\n"
    : "$username is a normal user now.\n";
