<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ImageOptimizer
{
    /** Resize oversized local uploads and recompress them without changing their public path. */
    public function optimize(?string $path, int $maxWidth = 1600, int $quality = 82): void
    {
        if (blank($path) || str_starts_with($path, 'http') || ! Storage::disk('public')->exists($path)) {
            return;
        }

        $fullPath = Storage::disk('public')->path($path);
        $details = @getimagesize($fullPath);

        if ($details === false) {
            return;
        }

        [$width, $height, $type] = $details;
        $source = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($fullPath),
            IMAGETYPE_PNG => @imagecreatefrompng($fullPath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($fullPath),
            default => null,
        };

        if (! $source) {
            return;
        }

        $targetWidth = min($width, $maxWidth);
        $targetHeight = max(1, (int) round($height * ($targetWidth / $width)));
        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        if (in_array($type, [IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        }

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        match ($type) {
            IMAGETYPE_JPEG => imagejpeg($canvas, $fullPath, $quality),
            IMAGETYPE_PNG => imagepng($canvas, $fullPath, 7),
            IMAGETYPE_WEBP => imagewebp($canvas, $fullPath, $quality),
        };

        imagedestroy($canvas);
        imagedestroy($source);
    }

    /** @param array<int, string>|null $paths */
    public function optimizeMany(?array $paths, int $maxWidth = 1600): void
    {
        foreach ($paths ?? [] as $path) {
            $this->optimize($path, $maxWidth);
        }
    }
}
