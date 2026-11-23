<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Post;
use App\Models\User;
use App\Services\FileStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use InvalidArgumentException;
use Tests\TestCase;

class FileStorageServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_stores_image_as_webp_strips_exif_generates_thumbnails_and_cleans_on_delete(): void
    {
        Storage::fake('public');

        $manager = ImageManager::usingDriver(Driver::class);
        $rawJpeg = (string) $manager->createImage(900, 1400)->fill('1e40af')->encode(new JpegEncoder(90));
        $jpegWithExif = $this->injectExifOrientationAndGps($rawJpeg, 6);

        $tmpFile = tempnam(sys_get_temp_dir(), 'file_srv_');
        $this->assertIsString($tmpFile);
        file_put_contents($tmpFile, $jpegWithExif);

        try {
            $uploaded = new UploadedFile($tmpFile, 'mi-foto.jpg', 'image/jpeg', null, true);
            $owner = User::factory()->create();

            $file = app(FileStorageService::class)->storeUploadedFile(
                uploadedFile: $uploaded,
                module: 'content',
                isPrivate: false,
                owner: $owner,
                alt: 'Foto de prueba',
            );

            $this->assertSame('public', $file->disk);
            $this->assertSame('content', $file->module);
            $this->assertSame('image/webp', $file->mime_type);
            $this->assertSame('webp', $file->extension);
            $this->assertSame('mi-foto.jpg', $file->original_name);
            $this->assertSame('Foto de prueba', $file->alt);
            // Orientation=6 rota 1400x900 (desde 900x1400) sin superar 1920x1080
            $this->assertSame(1400, $file->width);
            $this->assertSame(900, $file->height);

            Storage::disk('public')->assertExists($file->relativePath());
            $webpBinary = Storage::disk('public')->get($file->relativePath());
            $this->assertIsString($webpBinary);
            $this->assertStringNotContainsString('Exif', $webpBinary);

            // Sin upscaling: para width=1400 debe crear micro(50), small(160), medium(320), normal(640) y large(1280)
            $keys = $file->thumbnails->pluck('key')->sort()->values()->all();
            $this->assertSame(['large', 'medium', 'micro', 'normal', 'small'], $keys);

            foreach ($file->thumbnails as $thumb) {
                Storage::disk('public')->assertExists($thumb->relativePath());
            }

            // Enlazar polimórficamente a un Post con HasFiles
            $post = Post::factory()->create();
            $post->syncCoverFile($file->id, 'Portada');
            $post->load('files');
            $this->assertSame($file->id, $post->coverFile()?->id);
            $this->assertSame($file->url, $post->image_url);

            $mainPath = $file->relativePath();
            $thumbPaths = $file->thumbnails->map(static fn ($t): string => $t->relativePath())->all();

            $file->delete();

            Storage::disk('public')->assertMissing($mainPath);
            foreach ($thumbPaths as $thumbPath) {
                Storage::disk('public')->assertMissing($thumbPath);
            }
            $this->assertDatabaseMissing('fileables', ['file_id' => $file->id]);
        } finally {
            @unlink($tmpFile);
        }
    }

    public function test_it_rejects_svg_disguised_as_png_and_never_writes_to_disk(): void
    {
        Storage::fake('public');

        $tmpFile = tempnam(sys_get_temp_dir(), 'svg_fake_');
        $this->assertIsString($tmpFile);
        file_put_contents($tmpFile, '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        try {
            $uploaded = new UploadedFile($tmpFile, 'fake.png', 'image/png', null, true);

            $this->expectException(InvalidArgumentException::class);
            app(FileStorageService::class)->storeUploadedFile($uploaded, module: 'content');
        } finally {
            @unlink($tmpFile);
            $this->assertSame([], Storage::disk('public')->allFiles());
        }
    }

    public function test_it_stores_private_files_on_local_disk(): void
    {
        Storage::fake('local');

        $manager = ImageManager::usingDriver(Driver::class);
        $rawJpeg = (string) $manager->createImage(400, 300)->fill('0f172a')->encode(new JpegEncoder(85));
        $tmpFile = tempnam(sys_get_temp_dir(), 'priv_');
        $this->assertIsString($tmpFile);
        file_put_contents($tmpFile, $rawJpeg);

        try {
            $uploaded = new UploadedFile($tmpFile, 'privado.jpg', 'image/jpeg', null, true);
            $file = app(FileStorageService::class)->storeUploadedFile(
                uploadedFile: $uploaded,
                module: 'content',
                isPrivate: true,
            );

            $this->assertTrue($file->is_private);
            $this->assertSame('local', $file->disk);
            Storage::disk('local')->assertExists($file->relativePath());
        } finally {
            @unlink($tmpFile);
        }
    }

    private function injectExifOrientationAndGps(string $jpegBinary, int $orientation): string
    {
        $tiffHeader = "II\x2A\x00".pack('V', 8);
        $ifd0Count = pack('v', 2);
        $gpsIfdOffset = 8 + 2 + (2 * 12) + 4;
        $entryOrientation = pack('vvVV', 0x0112, 3, 1, $orientation);
        $entryGpsPtr = pack('vvVV', 0x8825, 4, 1, $gpsIfdOffset);
        $ifd0Next = pack('V', 0);

        $gpsCount = pack('v', 1);
        $gpsValuesOffset = $gpsIfdOffset + 2 + 12 + 4;
        $entryGpsLat = pack('vvVV', 0x0002, 5, 3, $gpsValuesOffset);
        $gpsNext = pack('V', 0);
        $gpsValues = pack('VVVVVV', 40, 1, 25, 1, 0, 1);

        $exifPayload = "Exif\x00\x00".$tiffHeader.$ifd0Count.$entryOrientation.$entryGpsPtr.$ifd0Next.$gpsCount.$entryGpsLat.$gpsNext.$gpsValues;
        $app1 = "\xFF\xE1".pack('n', strlen($exifPayload) + 2).$exifPayload;

        return substr($jpegBinary, 0, 2).$app1.substr($jpegBinary, 2);
    }
}
