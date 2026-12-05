<?php

namespace App\Services;

use App\Models\Media;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileStorageService
{
    /**
     * Disks that uploaded files can live on. A file stays on the disk it was
     * uploaded to, even after FILESYSTEM_DISK is changed.
     */
    public const UPLOAD_DISKS = ['public', 's3'];

    private string $disk;

    public function __construct(private WebpConverter $webpConverter = new WebpConverter)
    {
        // FILESYSTEM_DISK in .env: "public" (this server) or "s3".
        $this->disk = config('filesystems.default');
    }

    public function disk(): string
    {
        return $this->disk;
    }

    /**
     * Store an uploaded file on the configured disk. JPEG, PNG and BMP images are
     * saved as WebP (see config/media.php); the result describes the stored file.
     */
    public function uploadFile(UploadedFile $file, string $directory, bool $convertImages = true): ?array
    {
        $converted = $convertImages ? $this->webpConverter->convert($file) : null;
        $stored = $converted ?? $file;
        $convertedPath = $converted?->getRealPath();

        try {
            $directory = 'uploads/'.trim($directory, '/');
            $filename = Str::uuid().'.'.$stored->getClientOriginalExtension();
            $storagePath = $stored->storeAs($directory, $filename, $this->disk);

            if ($storagePath === false) {
                throw new \RuntimeException('The storage driver rejected the upload.');
            }

            $mime = $stored->getClientMimeType();
            $dimensions = str_starts_with((string) $mime, 'image/') ? @getimagesize($stored->getRealPath()) : false;

            return [
                'disk' => $this->disk,
                'storage_path' => $storagePath,
                'public_path' => Storage::disk($this->disk)->url($storagePath),
                'mime' => $mime,
                'size' => $stored->getSize() ?: 0,
                'width' => $dimensions ? $dimensions[0] : null,
                'height' => $dimensions ? $dimensions[1] : null,
                'converted' => $converted !== null,
            ];
        } catch (\Throwable $exception) {
            Log::error('File upload failed.', ['disk' => $this->disk, 'exception' => $exception]);
            Toastr::error('Unable to upload the file. Please try again later.');

            return null;
        } finally {
            if ($convertedPath) {
                @unlink($convertedPath);
            }
        }
    }

    /**
     * Delete a file that was saved before the media library existed.
     * Files managed by the media library are left alone: they are removed from there.
     */
    public function deleteUnlessMedia(?string $filePath): bool
    {
        if (! $filePath || Media::withTrashed()->where('url', $filePath)->exists()) {
            return true;
        }

        return $this->deleteFile($filePath);
    }

    /**
     * Delete a file by its URL. The disk is worked out from the URL.
     */
    public function deleteFile(?string $filePath): bool
    {
        if (! $filePath) {
            return true;
        }

        [$disk, $path] = $this->resolveUrl($filePath);

        return $this->deleteFromDisk($disk, $path);
    }

    /**
     * Delete a file when its disk and path are known, as for media records.
     */
    public function deleteFromDisk(string $disk, ?string $path): bool
    {
        if (! $path) {
            return true;
        }

        try {
            $storage = Storage::disk($disk);

            return ! $storage->exists($path) || $storage->delete($path);
        } catch (\Throwable $exception) {
            Log::error('File deletion failed.', ['disk' => $disk, 'path' => $path, 'exception' => $exception]);

            return false;
        }
    }

    /**
     * Find which disk a stored URL belongs to, and the file's path on that disk.
     *
     * @return array{0: string, 1: string}
     */
    private function resolveUrl(string $filePath): array
    {
        foreach (self::UPLOAD_DISKS as $disk) {
            $baseUrl = $this->baseUrl($disk);

            if ($baseUrl !== null && str_starts_with($filePath, $baseUrl)) {
                return [$disk, ltrim(rawurldecode(substr($filePath, strlen($baseUrl))), '/')];
            }
        }

        // Relative or unknown URLs: files saved on this server, e.g. "/storage/uploads/...".
        $path = ltrim((string) (parse_url($filePath, PHP_URL_PATH) ?: $filePath), '/');

        return ['public', preg_replace('#^storage/#', '', $path)];
    }

    private function baseUrl(string $disk): ?string
    {
        if ($disk === 's3' && ! config('filesystems.disks.s3.bucket')) {
            return null;
        }

        try {
            return rtrim(Storage::disk($disk)->url(''), '/').'/';
        } catch (\Throwable) {
            return null;
        }
    }
}
