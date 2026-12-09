<?php
/*
 * Build the upload package for the live portfolio demo (e.g. on InfinityFree).
 *
 *   C:\xampp\php\php.exe tools\build-live.php
 *
 * Creates, in build/ (not committed):
 *   live/                  the files to upload into htdocs/ (only what the site needs)
 *   gosrilanka-live.zip    the same files as one zip
 *   live-database.sql      tables + destinations, to import with phpMyAdmin
 *   config.live.php        your live settings: created once, edit it, then build again.
 *                          It is copied to live/config.php on every build.
 * See docs/DEPLOY.md for the whole process.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root  = realpath(__DIR__ . '/..');
$build = $root . '/build';
$live  = $build . '/live';

// Files and folders the live site doesn't need.
const SKIP_FILES   = ['.gitignore', 'README.md', 'composer.json', 'composer.lock', 'config.example.php'];
const SKIP_FOLDERS = ['docs/', 'tools/', 'database/', 'build/'];

// ---------- 1. Settings for the live site ----------
$liveConfig = $build . '/config.live.php';
if (!is_dir($build)) {
    mkdir($build, 0775, true);
}
if (!is_file($liveConfig)) {
    file_put_contents($liveConfig, <<<'PHP'
<?php
/*
 * GO SRILANKA: settings for the LIVE demo site. Copied to config.php in the upload package.
 * Fill in the four database values from InfinityFree: Control Panel > MySQL Databases
 * (the password is your hosting account password, shown in the client area).
 */
return [
    'db_host'     => 'sqlXXX.infinityfree.com',
    'db_user'     => 'if0_00000000',
    'db_password' => 'YOUR-HOSTING-ACCOUNT-PASSWORD',
    'db_name'     => 'if0_00000000_gosrilanka',
    'timezone'    => 'Asia/Colombo',

    // Optional: your full address, e.g. 'https://gosrilanka.infinityfreeapp.com' (no slash at the end).
    'site_url'    => '',

    'debug'       => false,   // never show PHP errors to visitors
    'demo_mode'   => true,    // "portfolio demo" notices on every page
    'project_url' => 'https://github.com/MatheeshaKoralegedara/GO-SRILANKA-Travel-Guide-Web-Site',

    // Placeholder details: the demo isn't a real business. Empty values are hidden.
    'contact' => [
        'phone'   => '',
        'email'   => 'demo@example.com',
        'address' => 'Sri Lanka (portfolio demo)',
        'hours'   => '',
    ],

    'mail' => ['driver' => 'off'],   // no emails, and nothing saved, on the public demo
];
PHP);
    echo "Created build/config.live.php: fill in your InfinityFree database details, then run this again.\n\n";
}

$settings = require $liveConfig;
$placeholders = array_filter(
    ['db_host', 'db_user', 'db_password', 'db_name'],
    fn ($key) => preg_match('/XXX|00000000|YOUR-/', (string) ($settings[$key] ?? '')) === 1
);

// ---------- 2. Copy the site files ----------
remove_folder($live);
mkdir($live, 0775, true);

$listed = shell_exec('git -C ' . escapeshellarg($root) . ' ls-files --cached --others --exclude-standard');
if (!is_string($listed) || trim($listed) === '') {
    fwrite(STDERR, "Could not list the project files with git. Run this from the project folder, with git installed.\n");
    exit(1);
}

$copied = 0;
foreach (explode("\n", trim($listed)) as $file) {
    $file = trim($file);
    if ($file === '' || in_array($file, SKIP_FILES, true) || !is_file($root . '/' . $file)) {
        continue;
    }
    foreach (SKIP_FOLDERS as $folder) {
        if (str_starts_with($file, $folder)) {
            continue 2;
        }
    }
    $target = $live . '/' . $file;
    if (!is_dir(dirname($target))) {
        mkdir(dirname($target), 0775, true);
    }
    copy($root . '/' . $file, $target);
    $copied++;
}

// On the live site the files sit at the top of the domain, so the 404 page is /404.php.
$htaccess = file_get_contents($live . '/.htaccess');
$htaccess = preg_replace('/^ErrorDocument 404 .*$/m', 'ErrorDocument 404 /404.php', $htaccess);
file_put_contents($live . '/.htaccess', $htaccess);

copy($liveConfig, $live . '/config.php');

// ---------- 3. Database file for phpMyAdmin ----------
// Free hosts create the database for you, so CREATE DATABASE / USE lines are removed.
$sql = "-- GO SRILANKA: tables and destination content for the live demo.\n"
     . "-- In phpMyAdmin, select your database on the left, then Import this file.\n\n";
foreach (['schema.sql', 'seed.sql'] as $part) {
    $text = file_get_contents($root . '/database/' . $part);
    $text = preg_replace('/CREATE DATABASE.*?;\s*/s', '', $text);
    $text = preg_replace('/^USE\s+\w+;\s*$/m', '', $text);
    $sql .= "-- ===== database/$part =====\n" . $text . "\n";
}
file_put_contents($build . '/live-database.sql', $sql);

// ---------- 4. Zip ----------
$zipFile = $build . '/gosrilanka-live.zip';
@unlink($zipFile);
$zip = new ZipArchive();
$zip->open($zipFile, ZipArchive::CREATE);
$items = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($live, FilesystemIterator::SKIP_DOTS));
foreach ($items as $item) {
    $zip->addFile($item->getPathname(), str_replace('\\', '/', substr($item->getPathname(), strlen($live) + 1)));
}
$zip->close();

// ---------- Summary ----------
printf("Copied %d files to build/live/\n", $copied);
printf("Zip:      build/gosrilanka-live.zip (%.1f MB)\n", filesize($zipFile) / 1048576);
printf("Database: build/live-database.sql\n");
if ($placeholders) {
    echo "\nNOT READY: set " . implode(', ', $placeholders) . " in build/config.live.php, then run this again.\n";
    exit(2);
}
echo "\nReady to upload. Next steps: docs/DEPLOY.md\n";

function remove_folder(string $folder): void
{
    if (!is_dir($folder)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($folder);
}
