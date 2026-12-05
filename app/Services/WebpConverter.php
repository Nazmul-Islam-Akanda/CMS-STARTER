<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

/**
 * Converts uploaded JPEG, PNG and BMP images to WebP without visible quality loss:
 * PNG and BMP become lossless WebP (identical pixels), JPEG becomes WebP at a high
 * quality setting. Anything that cannot be converted safely keeps its original file.
 */
class WebpConverter
{
    /** Image types that are converted, by MIME type => GD reader. */
    private const READERS = [
        'image/jpeg' => 'imagecreatefromjpeg',
        'image/png' => 'imagecreatefrompng',
        'image/bmp' => 'imagecreatefrombmp',
        'image/x-ms-bmp' => 'imagecreatefrombmp',
    ];

    public static function isAvailable(): bool
    {
        return extension_loaded('gd') && function_exists('imagewebp') && (imagetypes() & IMG_WEBP);
    }

    /**
     * Returns the converted file, or null to keep the original: the feature is off,
     * the file is not a convertible image, conversion failed, or WebP was not smaller.
     * The caller deletes the returned temporary file once it is stored.
     */
    public function convert(UploadedFile $file): ?UploadedFile
    {
        if (! config('media.webp.enabled')) {
            return null;
        }

        $source = $file->getRealPath();
        $info = $source ? @getimagesize($source) : false;
        $reader = $info ? (self::READERS[$info['mime']] ?? null) : null;

        if (! $reader) {
            return null;
        }

        if (! self::isAvailable()) {
            Log::warning('WebP conversion skipped: the PHP GD extension with WebP support is not installed.');

            return null;
        }

        [$width, $height] = $info;

        if ($width * $height > (int) config('media.webp.max_pixels')) {
            return null;
        }

        $target = null;

        try {
            $image = @$reader($source);

            if (! $image instanceof GdImage) {
                return null;
            }

            $isJpeg = $info['mime'] === 'image/jpeg';

            if ($isJpeg) {
                $image = $this->applyExifOrientation($image, $source);
            }

            if (! imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }

            imagealphablending($image, false);
            imagesavealpha($image, true);

            // JPEG has already lost detail, so lossless WebP would only be bigger: use high quality instead.
            $quality = $isJpeg ? (int) config('media.webp.quality') : IMG_WEBP_LOSSLESS;
            $target = tempnam(sys_get_temp_dir(), 'webp');

            if (! imagewebp($image, $target, $quality)) {
                throw new \RuntimeException('imagewebp() returned false.');
            }

            clearstatcache(true, $target);
            $convertedSize = (int) filesize($target);

            if ($convertedSize === 0 || $convertedSize >= (int) filesize($source)) {
                @unlink($target);

                return null;
            }

            $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME).'.webp';

            return new UploadedFile($target, $name, 'image/webp', null, true);
        } catch (\Throwable $exception) {
            if ($target) {
                @unlink($target);
            }

            Log::warning('WebP conversion failed; the original file is kept.', [
                'file' => $file->getClientOriginalName(),
                'exception' => $exception,
            ]);

            return null;
        }
    }

    /**
     * Phone cameras save photos sideways with an EXIF "Orientation" flag. GD ignores
     * that flag, and WebP drops the EXIF data, so the pixels are turned upright here.
     */
    private function applyExifOrientation(GdImage $image, string $path): GdImage
    {
        $exif = function_exists('exif_read_data') ? @exif_read_data($path) : false;
        $orientation = (int) ($exif['Orientation'] ?? 1);

        // imagerotate() turns counter-clockwise.
        $angle = match ($orientation) {
            3, 4 => 180,
            5, 6 => 270,
            7, 8 => 90,
            default => 0,
        };

        if ($angle !== 0) {
            $rotated = imagerotate($image, $angle, 0);

            if ($rotated instanceof GdImage) {
                $image = $rotated;
            }
        }

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return $image;
    }
}
