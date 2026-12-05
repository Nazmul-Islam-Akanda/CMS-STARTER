<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Services\FileStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileStorageServiceTest extends TestCase
{
    use RefreshDatabase;

    private const S3_URL = 'https://test-bucket.s3.amazonaws.com';

    protected function setUp(): void
    {
        parent::setUp();

        config(['filesystems.disks.s3.bucket' => 'test-bucket', 'filesystems.disks.s3.url' => self::S3_URL]);
        Storage::fake('public', ['url' => 'http://localhost/storage']);
        Storage::fake('s3', ['url' => self::S3_URL]);
    }

    private function service(string $disk): FileStorageService
    {
        config(['filesystems.default' => $disk]);

        return new FileStorageService;
    }

    public function test_uploads_to_the_local_public_disk(): void
    {
        $upload = $this->service('public')->uploadFile(UploadedFile::fake()->create('doc.pdf', 10), 'media');

        $this->assertSame('public', $upload['disk']);
        Storage::disk('public')->assertExists($upload['storage_path']);
        Storage::disk('s3')->assertMissing($upload['storage_path']);
        $this->assertStringStartsWith('http://localhost/storage/uploads/media/', $upload['public_path']);
    }

    public function test_uploads_to_s3(): void
    {
        $upload = $this->service('s3')->uploadFile(UploadedFile::fake()->create('doc.pdf', 10), 'media');

        $this->assertSame('s3', $upload['disk']);
        Storage::disk('s3')->assertExists($upload['storage_path']);
        Storage::disk('public')->assertMissing($upload['storage_path']);
        $this->assertStringStartsWith(self::S3_URL.'/uploads/media/', $upload['public_path']);
    }

    public function test_delete_by_url_finds_the_right_disk_after_the_setting_changes(): void
    {
        $local = $this->service('public')->uploadFile(UploadedFile::fake()->create('a.jpg', 5, 'image/jpeg'), 'users');
        $s3 = $this->service('s3')->uploadFile(UploadedFile::fake()->create('b.jpg', 5, 'image/jpeg'), 'users');

        // The setting now points to S3, but the local file is still removed from this server.
        $service = $this->service('s3');
        $this->assertTrue($service->deleteFile($local['public_path']));
        $this->assertTrue($service->deleteFile($s3['public_path']));

        Storage::disk('public')->assertMissing($local['storage_path']);
        Storage::disk('s3')->assertMissing($s3['storage_path']);
    }

    public function test_delete_from_disk_uses_the_given_disk(): void
    {
        Storage::disk('public')->put('uploads/media/x.txt', 'local');
        Storage::disk('s3')->put('uploads/media/x.txt', 's3');

        $this->service('public')->deleteFromDisk('s3', 'uploads/media/x.txt');

        Storage::disk('s3')->assertMissing('uploads/media/x.txt');
        Storage::disk('public')->assertExists('uploads/media/x.txt');
    }

    public function test_delete_unless_media_keeps_media_library_files(): void
    {
        $upload = $this->service('s3')->uploadFile(UploadedFile::fake()->create('c.jpg', 5, 'image/jpeg'), 'media');

        Media::create([
            'name' => 'c', 'file_name' => 'c.jpg', 'disk' => $upload['disk'],
            'path' => $upload['storage_path'], 'url' => $upload['public_path'],
        ]);

        $this->service('s3')->deleteUnlessMedia($upload['public_path']);

        Storage::disk('s3')->assertExists($upload['storage_path']);
    }
}
