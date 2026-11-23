<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\File;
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

            // thumbnailsMap() expone siempre las 5 claves estándar
            $this->assertSame(['micro', 'small', 'medium', 'normal', 'large'], array_keys($file->thumbnailsMap()));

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

    public function test_strip_metadata_clears_exif_thumbnail_model_descends_and_replace_image_keeps_id(): void
    {
        Storage::fake('public');

        $manager = ImageManager::usingDriver(Driver::class);
        $rawJpeg = (string) $manager->createImage(500, 300)->fill('1e40af')->encode(new JpegEncoder(90));
        $jpegWithExif = $this->injectExifOrientationAndGps($rawJpeg, 1);

        $tmpOriginal = tempnam(sys_get_temp_dir(), 'orig_');
        $tmpReplace = tempnam(sys_get_temp_dir(), 'repl_');
        $this->assertIsString($tmpOriginal);
        $this->assertIsString($tmpReplace);
        file_put_contents($tmpOriginal, $jpegWithExif);
        file_put_contents($tmpReplace, (string) $manager->createImage(1400, 700)->fill('10b981')->encode(new JpegEncoder(90)));

        try {
            // Capa explícita File::stripMetadata()
            $decoded = $manager->decodePath($tmpOriginal);
            $this->assertGreaterThan(0, $decoded->exif()->count());
            File::stripMetadata($decoded);
            $this->assertSame(0, $decoded->exif()->count());

            // SAFE_MIMES incluye HEIC/HEIF/AVIF
            $this->assertContains('image/heic', File::SAFE_MIMES);
            $this->assertContains('image/heif', File::SAFE_MIMES);
            $this->assertContains('image/avif', File::SAFE_MIMES);

            // Para ancho 500 solo existen micro(50), small(160), medium(320); pedir 'large' desciende a 'medium'
            $service = app(FileStorageService::class);
            $file = $service->storeUploadedFile(new UploadedFile($tmpOriginal, 'small.jpg', 'image/jpeg', null, true));
            $this->assertSame('medium', $file->thumbnailModel('large')?->key);
            $this->assertSame(['micro', 'small', 'medium', 'normal', 'large'], array_keys($file->thumbnailsMap()));

            $originalId = $file->id;
            $originalUrl = $file->url;

            // replaceImage mantiene exactamente el mismo id y URL y regenera los 5 tamaños para 1400px
            $replaced = $service->replaceImage($file, new UploadedFile($tmpReplace, 'nueva.jpg', 'image/jpeg', null, true));
            $this->assertSame($originalId, $replaced->id);
            $this->assertSame($originalUrl, $replaced->url);
            $this->assertSame(1400, $replaced->width);
            $this->assertSame(700, $replaced->height);
            $this->assertSame('large', $replaced->thumbnailModel('large')?->key);

            // Sanitización contra traversal en resolveDirectory() y actualización con null en updateMetadata()
            $sanitizedFile = $service->storeUploadedFile(
                uploadedFile: new UploadedFile($tmpReplace, 'traversal.jpg', 'image/jpeg', null, true),
                module: 'content',
                directory: '../../etc/passwd',
            );
            $this->assertSame('etc/passwd', $sanitizedFile->path);

            $cleared = $service->updateMetadata($sanitizedFile, alt: null, updateAlt: true);
            $this->assertNull($cleared->alt);
        } finally {
            @unlink($tmpOriginal);
            @unlink($tmpReplace);
        }
    }

    public function test_corrupt_image_binary_throws_invalid_argument_instead_of_server_error(): void
    {
        Storage::fake('public');

        $tmpCorrupt = tempnam(sys_get_temp_dir(), 'corrupt_');
        $this->assertIsString($tmpCorrupt);
        file_put_contents($tmpCorrupt, "\xFF\xD8\xFF\xE0\x00\x10JFIF\x00truncated");

        try {
            $this->expectException(InvalidArgumentException::class);
            app(FileStorageService::class)->storeUploadedFile(
                new UploadedFile($tmpCorrupt, 'corrupt.jpg', 'image/jpeg', null, true)
            );
        } finally {
            @unlink($tmpCorrupt);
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
