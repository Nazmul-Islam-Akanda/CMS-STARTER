<?php

namespace Tests\Feature;

use App\Services\FileStorageService;
use App\Services\WebpConverter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebpConversionTest extends TestCase
{
    /** @var list<string> */
    private array $tempFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        if (! WebpConverter::isAvailable()) {
            $this->markTestSkipped('The PHP GD extension with WebP support is not installed.');
        }

        config(['filesystems.default' => 'public', 'media.webp.enabled' => true, 'media.webp.quality' => 90]);
        Storage::fake('public', ['url' => 'http://localhost/storage']);
    }

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $path) {
            @unlink($path);
        }

        parent::tearDown();
    }

    /**
     * A noisy photo-like image, so encoders cannot shrink it to almost nothing.
     */
    private function makeImage(string $format, int $width = 200, int $height = 120, bool $transparent = false): UploadedFile
    {
        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        mt_srand(42);

        for ($x = 0; $x < $width; $x++) {
            for ($y = 0; $y < $height; $y++) {
                $alpha = $transparent && $x < $width / 2 ? 127 : 0;
                $color = imagecolorallocatealpha($image, ($x * 3 + mt_rand(0, 40)) % 256, ($y * 2) % 256, mt_rand(0, 255), $alpha);
                imagesetpixel($image, $x, $y, $color);
            }
        }

        $path = tempnam(sys_get_temp_dir(), 'img');
        $this->tempFiles[] = $path;

        match ($format) {
            'jpg' => imagejpeg($image, $path, 95),
            'png' => imagepng($image, $path),
            'gif' => imagegif($image, $path),
        };

        $mime = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif'][$format];

        return new UploadedFile($path, "photo.{$format}", $mime, null, true);
    }

    private function storedImage(array $upload): \GdImage
    {
        return imagecreatefromstring(Storage::disk('public')->get($upload['storage_path']));
    }

    public function test_jpeg_is_stored_as_webp(): void
    {
        $upload = app(FileStorageService::class)->uploadFile($this->makeImage('jpg'), 'media');

        $this->assertTrue($upload['converted']);
        $this->assertSame('image/webp', $upload['mime']);
        $this->assertStringEndsWith('.webp', $upload['storage_path']);
        $this->assertSame([200, 120], [$upload['width'], $upload['height']]);
        $this->assertSame($upload['size'], Storage::disk('public')->size($upload['storage_path']));
        $this->assertSame('image/webp', getimagesizefromstring(Storage::disk('public')->get($upload['storage_path']))['mime']);
    }

    public function test_png_becomes_lossless_webp_with_identical_pixels_and_transparency(): void
    {
        $file = $this->makeImage('png', 64, 48, transparent: true);
        $original = imagecreatefrompng($file->getRealPath());

        $upload = app(FileStorageService::class)->uploadFile($file, 'media');

        $this->assertTrue($upload['converted']);
        $this->assertSame('image/webp', $upload['mime']);

        $webp = $this->storedImage($upload);

        foreach ([[0, 0], [10, 20], [40, 30], [63, 47]] as [$x, $y]) {
            $before = imagecolorsforindex($original, imagecolorat($original, $x, $y));
            $after = imagecolorsforindex($webp, imagecolorat($webp, $x, $y));

            if ($before['alpha'] === 127) {
                $this->assertSame(127, $after['alpha'], "Pixel {$x},{$y} should stay transparent.");
            } else {
                $this->assertSame($before, $after, "Pixel {$x},{$y} changed.");
            }
        }
    }

    public function test_gif_is_kept_as_gif(): void
    {
        $upload = app(FileStorageService::class)->uploadFile($this->makeImage('gif'), 'media');

        $this->assertFalse($upload['converted']);
        $this->assertSame('image/gif', $upload['mime']);
        $this->assertStringEndsWith('.gif', $upload['storage_path']);
    }

    public function test_original_is_kept_when_webp_would_be_larger(): void
    {
        // A small PNG of random pixels: lossless WebP comes out larger than the PNG.
        $image = imagecreatetruecolor(16, 16);
        mt_srand(1);

        for ($x = 0; $x < 16; $x++) {
            for ($y = 0; $y < 16; $y++) {
                imagesetpixel($image, $x, $y, mt_rand(0, 0xFFFFFF));
            }
        }

        $path = tempnam(sys_get_temp_dir(), 'img');
        $this->tempFiles[] = $path;
        imagepng($image, $path, 9);

        $upload = app(FileStorageService::class)->uploadFile(new UploadedFile($path, 'noise.png', 'image/png', null, true), 'media');

        $this->assertFalse($upload['converted']);
        $this->assertSame('image/png', $upload['mime']);
        $this->assertStringEndsWith('.png', $upload['storage_path']);
    }

    public function test_nothing_is_converted_when_disabled(): void
    {
        config(['media.webp.enabled' => false]);

        $upload = app(FileStorageService::class)->uploadFile($this->makeImage('png'), 'media');

        $this->assertFalse($upload['converted']);
        $this->assertSame('image/png', $upload['mime']);
    }

    public function test_temporary_webp_file_is_removed_after_upload(): void
    {
        $before = glob(sys_get_temp_dir().'/webp*') ?: [];

        app(FileStorageService::class)->uploadFile($this->makeImage('jpg'), 'media');

        $this->assertSame($before, glob(sys_get_temp_dir().'/webp*') ?: []);
    }
}
