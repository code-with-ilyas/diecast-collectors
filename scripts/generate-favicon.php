<?php

/**
 * Faizan Diecasts favicon PNG/ICO generator (GD).
 *
 * Chalayen:  php scripts/generate-favicon.php
 *
 * Ye public/ mein ye files banata hai:
 *   - favicon-32x32.png
 *   - apple-touch-icon.png (180x180)
 *   - favicon.ico (16/32/48/64 PNG entries)
 *
 * Design: kaale background par "FD" monogram (F safed, D laal) + laal bar —
 * public/favicon.svg jaisa hi design.
 */

$size = 512;
$img = imagecreatetruecolor($size, $size);
imagealphablending($img, false);
imagesavealpha($img, true);
$transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
imagefilledrectangle($img, 0, 0, $size, $size, $transparent);
imagealphablending($img, true);

$black = imagecolorallocate($img, 17, 17, 17);
$white = imagecolorallocate($img, 255, 255, 255);
$red = imagecolorallocate($img, 220, 38, 38);

// Rounded black background
$r = 110;
imagefilledrectangle($img, $r, 0, $size - $r, $size, $black);
imagefilledrectangle($img, 0, $r, $size, $size - $r, $black);
foreach ([[$r, $r], [$size - $r, $r], [$r, $size - $r], [$size - $r, $size - $r]] as [$cx, $cy]) {
    imagefilledellipse($img, $cx, $cy, $r * 2, $r * 2, $black);
}

// F (safed) — teen rectangles
imagefilledrectangle($img, 118, 148, 160, 364, $white); // vertical bar
imagefilledrectangle($img, 118, 148, 240, 190, $white); // top bar
imagefilledrectangle($img, 118, 236, 220, 274, $white); // middle bar

// D (laal) — vertical bar + aadha ellipse, beech mein counter
imagefilledrectangle($img, 268, 148, 310, 364, $red);
imagefilledarc($img, 310, 256, 172, 216, -90, 90, $red, IMG_ARC_PIE);
imagefilledarc($img, 310, 256, 88, 134, -90, 90, $black, IMG_ARC_PIE);

// Laal accent bar
imagefilledrectangle($img, 118, 392, 396, 416, $red);

$public = __DIR__ . '/../public';

function savePng(GdImage $master, int $target, string $path, bool $squareBg = false): void
{
    $out = imagecreatetruecolor($target, $target);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    $transparent = imagecolorallocatealpha($out, 0, 0, 0, 127);
    imagefilledrectangle($out, 0, 0, $target, $target, $transparent);

    if ($squareBg) {
        // Apple touch icon: poora square kaala background (iOS khud corners round karta hai)
        $black = imagecolorallocate($out, 17, 17, 17);
        imagefilledrectangle($out, 0, 0, $target, $target, $black);
    }

    imagecopyresampled($out, $master, 0, 0, 0, 0, $target, $target, imagesx($master), imagesy($master));
    imagepng($out, $path);
    imagedestroy($out);
    echo "Ban gaya: {$path}\n";
}

savePng($img, 32, $public . '/favicon-32x32.png');
savePng($img, 180, $public . '/apple-touch-icon.png', squareBg: true);

// favicon.ico — PNG entries ke sath (modern browsers support karte hain)
$sizes = [16, 32, 48, 64];
$pngs = [];
foreach ($sizes as $s) {
    $tmp = tempnam(sys_get_temp_dir(), 'ico');
    savePng($img, $s, $tmp);
    $pngs[$s] = file_get_contents($tmp);
    unlink($tmp);
}

$ico = pack('vvv', 0, 1, count($sizes));
$offset = 6 + 16 * count($sizes);
foreach ($sizes as $s) {
    $ico .= pack('CCCCvvVV', $s >= 256 ? 0 : $s, $s >= 256 ? 0 : $s, 0, 0, 1, 32, strlen($pngs[$s]), $offset);
    $offset += strlen($pngs[$s]);
}
foreach ($sizes as $s) {
    $ico .= $pngs[$s];
}
file_put_contents($public . '/favicon.ico', $ico);
echo "Ban gaya: {$public}/favicon.ico\n";

imagedestroy($img);
echo "Favicon tayyar hai.\n";
