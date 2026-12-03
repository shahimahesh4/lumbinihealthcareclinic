<?php

declare(strict_types=1);

$images = [
    'storage/app/public/doctors/dr-mazhar-khan.png' => 'storage/app/public/doctors/dr-mazhar-khan.jpg',
    'storage/app/public/doctors/dr-sushmita-adhikari.png' => 'storage/app/public/doctors/dr-sushmita-adhikari.jpg',
];

$targetBytes = 100 * 1024;

foreach ($images as $sourcePath => $destinationPath) {
    $source = imagecreatefrompng($sourcePath);

    if (! $source) {
        throw new RuntimeException("Unable to read {$sourcePath}");
    }

    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);
    $written = false;

    foreach ([[800, 72], [720, 66], [640, 60]] as [$maxWidth, $quality]) {
        $scale = min(1, $maxWidth / $sourceWidth);
        $width = (int) round($sourceWidth * $scale);
        $height = (int) round($sourceHeight * $scale);
        $canvas = imagecreatetruecolor($width, $height);

        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);
        imagejpeg($canvas, $destinationPath, $quality);
        imagedestroy($canvas);

        if (filesize($destinationPath) <= $targetBytes) {
            $written = true;
            break;
        }
    }

    imagedestroy($source);

    if (! $written) {
        throw new RuntimeException("{$destinationPath} could not be compressed below 100 KB.");
    }

    printf("%s: %.1f KB\n", basename($destinationPath), filesize($destinationPath) / 1024);
}
