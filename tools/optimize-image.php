<?php
/*
 * Resize an image and save it as WebP for the website.
 *
 * Usage:  php tools/optimize-image.php <input> <output.webp> [maxWidth=1600] [quality=78]
 * Example: php tools/optimize-image.php ~/Downloads/galle.jpg assets/img/galle.webp
 *
 * Needs the PHP GD extension with WebP support (php -m should list "gd").
 */

if (PHP_SAPI !== 'cli') {
    exit('Run this from the command line.');
}
if ($argc < 3) {
    fwrite(STDERR, "Usage: php tools/optimize-image.php <input> <output.webp> [maxWidth] [quality]\n");
    exit(1);
}
if (!function_exists('imagewebp')) {
    fwrite(STDERR, "GD with WebP support is required (enable extension=gd in php.ini).\n");
    exit(1);
}

[$input, $output] = [$argv[1], $argv[2]];
$maxWidth = (int) ($argv[3] ?? 1600);
$quality  = (int) ($argv[4] ?? 78);

$data = @file_get_contents($input);
$src  = $data === false ? false : @imagecreatefromstring($data);
if (!$src) {
    fwrite(STDERR, "Cannot read image: $input\n");
    exit(1);
}

// Respect the camera's rotation flag on JPEG photos.
if (function_exists('exif_read_data') && preg_match('/\.jpe?g$/i', $input)) {
    $exif = @exif_read_data($input);
    $rotate = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
    if ($rotate) {
        $src = imagerotate($src, $rotate, 0);
    }
}

$width  = imagesx($src);
$height = imagesy($src);
if ($width > $maxWidth) {
    $newHeight = (int) round($height * $maxWidth / $width);
    $resized = imagecreatetruecolor($maxWidth, $newHeight);
    imagecopyresampled($resized, $src, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);
    $src = $resized;
}

if (!is_dir(dirname($output))) {
    mkdir(dirname($output), 0777, true);
}
imagewebp($src, $output, $quality);

printf("%-32s %7.0f KB -> %-28s %5.0f KB  (%dx%d)\n",
    basename($input), filesize($input) / 1024,
    basename($output), filesize($output) / 1024,
    imagesx($src), imagesy($src));
