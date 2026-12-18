<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageCompressor
{
    /**
     * Store an uploaded file on the target disk, compressing images toward ~50% of original size.
     */
    public static function store(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $ext = mb_strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: '');

        if (! self::isCompressibleImage($ext) || ! function_exists('imagecreatefromstring')) {
            return $file->store($directory, $disk);
        }

        $raw = @file_get_contents($file->getRealPath());
        if ($raw === false || $raw === '') {
            return $file->store($directory, $disk);
        }

        $source = @imagecreatefromstring($raw);
        if ($source === false) {
            return $file->store($directory, $disk);
        }

        $originalSize = strlen($raw);
        $targetSize = (int) floor($originalSize * 0.55);

        $source = self::normalizeOrientation($source, $file->getRealPath(), $ext);
        $result = self::compressToTarget($source, $ext, $targetSize, $originalSize);
        imagedestroy($source);

        if ($result === null || strlen($result['bytes']) >= $originalSize) {
            return $file->store($directory, $disk);
        }

        $filename = Str::random(40) . '.' . $result['ext'];
        $path = trim($directory, '/') . '/' . $filename;

        Storage::disk($disk)->put($path, $result['bytes']);

        return $path;
    }

    private static function isCompressibleImage(string $ext): bool
    {
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true);
    }

    /**
     * Compress the GD image resource using adaptive quality and optional downscaling until ~50% size.
     *
     * @return array{bytes: string, ext: string}|null
     */
    private static function compressToTarget($source, string $ext, int $targetSize, int $originalSize): ?array
    {
        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= 0 || $height <= 0) {
            return null;
        }

        // Convert PNGs without alpha transparency to JPEG for much better ~50% compression
        $encodeAs = ($ext === 'png' && ! self::hasTransparency($source, $width, $height)) ? 'jpg' : $ext;
        if ($encodeAs === 'jpeg') {
            $encodeAs = 'jpg';
        }

        $best = null;
        $scales = [1.0, 0.8, 0.65, 0.5];
        $qualities = [72, 58, 45, 32];

        foreach ($scales as $scale) {
            $working = $scale < 1.0
                ? self::resizeImage($source, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)), $encodeAs)
                : $source;

            if ($encodeAs === 'png') {
                $pngCopy = self::resizeImage($working, imagesx($working), imagesy($working), 'png');
                if (function_exists('imagetruecolortopalette')) {
                    @imagetruecolortopalette($pngCopy, false, 128);
                }
                $bytes = self::encode($pngCopy, 'png', 9);
                imagedestroy($pngCopy);

                if ($bytes !== null && ($best === null || strlen($bytes) < strlen($best['bytes']))) {
                    $best = ['bytes' => $bytes, 'ext' => 'png'];
                }

                if ($working !== $source) {
                    imagedestroy($working);
                }

                if ($best !== null && strlen($best['bytes']) <= $targetSize) {
                    return $best;
                }

                continue;
            }

            foreach ($qualities as $quality) {
                $bytes = self::encode($working, $encodeAs, $quality);
                if ($bytes === null) {
                    continue;
                }

                if ($best === null || strlen($bytes) < strlen($best['bytes'])) {
                    $best = ['bytes' => $bytes, 'ext' => $encodeAs];
                }

                if (strlen($bytes) <= $targetSize) {
                    if ($working !== $source) {
                        imagedestroy($working);
                    }

                    return ['bytes' => $bytes, 'ext' => $encodeAs];
                }
            }

            if ($working !== $source) {
                imagedestroy($working);
            }
        }

        if ($best !== null && strlen($best['bytes']) < $originalSize) {
            return $best;
        }

        return null;
    }

    private static function encode($image, string $ext, int $quality): ?string
    {
        ob_start();
        $ok = match ($ext) {
            'webp' => function_exists('imagewebp') ? @imagewebp($image, null, $quality) : @imagejpeg($image, null, $quality),
            'png' => @imagepng($image, null, 9),
            default => @imagejpeg($image, null, $quality),
        };
        $data = ob_get_clean();

        return ($ok && is_string($data) && $data !== '') ? $data : null;
    }

    private static function resizeImage($source, int $newWidth, int $newHeight, string $ext)
    {
        $dest = imagecreatetruecolor($newWidth, $newHeight);

        if ($ext === 'png' || $ext === 'webp') {
            imagealphablending($dest, false);
            imagesavealpha($dest, true);
            $transparent = imagecolorallocatealpha($dest, 0, 0, 0, 127);
            imagefilledrectangle($dest, 0, 0, $newWidth, $newHeight, $transparent);
        } else {
            $white = imagecolorallocate($dest, 255, 255, 255);
            imagefilledrectangle($dest, 0, 0, $newWidth, $newHeight, $white);
        }

        imagecopyresampled($dest, $source, 0, 0, 0, 0, $newWidth, $newHeight, imagesx($source), imagesy($source));

        return $dest;
    }

    private static function hasTransparency($image, int $width, int $height): bool
    {
        $stepX = max(1, (int) floor($width / 20));
        $stepY = max(1, (int) floor($height / 20));

        for ($x = 0; $x < $width; $x += $stepX) {
            for ($y = 0; $y < $height; $y += $stepY) {
                $rgba = imagecolorat($image, $x, $y);
                $alpha = ($rgba >> 24) & 0x7F;
                if ($alpha > 0) {
                    return true;
                }
            }
        }

        return false;
    }

    private static function normalizeOrientation($image, string $path, string $ext)
    {
        if (! in_array($ext, ['jpg', 'jpeg'], true) || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = $exif['Orientation'] ?? null;

        return match ($orientation) {
            3 => imagerotate($image, 180, 0) ?: $image,
            6 => imagerotate($image, -90, 0) ?: $image,
            8 => imagerotate($image, 90, 0) ?: $image,
            default => $image,
        };
    }
}
