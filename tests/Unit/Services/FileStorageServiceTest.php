<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\File;
use App\Models\FileThumbnail;
use App\Models\Post;
use App\Models\User;
use App\Services\FileStorageService;
use App\Services\ImageProcessingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use InvalidArgumentException;
use RuntimeException;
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

    public function test_replace_image_rejects_gif_to_preserve_extension_and_url(): void
    {
        Storage::fake('public');

        $gif1x1 = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7', true);
        $this->assertIsString($gif1x1);

        $manager = ImageManager::usingDriver(Driver::class);
        $replacementJpeg = (string) $manager->createImage(400, 300)->fill('10b981')->encode(new JpegEncoder(85));

        $tmpGif = tempnam(sys_get_temp_dir(), 'gif_orig_');
        $tmpJpeg = tempnam(sys_get_temp_dir(), 'gif_repl_');
        $this->assertIsString($tmpGif);
        $this->assertIsString($tmpJpeg);
        file_put_contents($tmpGif, $gif1x1);
        file_put_contents($tmpJpeg, $replacementJpeg);

        try {
            $service = app(FileStorageService::class);
            $gifFile = $service->storeUploadedFile(new UploadedFile($tmpGif, 'anim.gif', 'image/gif', null, true));

            $this->assertSame('image/gif', $gifFile->mime_type);
            $this->assertFalse($gifFile->isResizableImage());

            try {
                $service->replaceImage($gifFile, new UploadedFile($tmpJpeg, 'new.jpg', 'image/jpeg', null, true));
                $this->fail('Se esperaba InvalidArgumentException al intentar reemplazar un GIF.');
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('replaceable image', $e->getMessage());
            }

            $gifFile->refresh();
            $this->assertSame('image/gif', $gifFile->mime_type);
            $this->assertSame('gif', $gifFile->extension);
            Storage::disk('public')->assertExists($gifFile->relativePath());
        } finally {
            @unlink($tmpGif);
            @unlink($tmpJpeg);
        }
    }

    public function test_replace_image_restores_master_and_thumbnails_on_transaction_rollback(): void
    {
        Storage::fake('public');

        $manager = ImageManager::usingDriver(Driver::class);
        $tmpOriginal = tempnam(sys_get_temp_dir(), 'rb_orig_');
        $tmpReplace = tempnam(sys_get_temp_dir(), 'rb_repl_');
        $this->assertIsString($tmpOriginal);
        $this->assertIsString($tmpReplace);
        file_put_contents($tmpOriginal, (string) $manager->createImage(500, 300)->fill('1e40af')->encode(new JpegEncoder(90)));
        file_put_contents($tmpReplace, (string) $manager->createImage(1400, 700)->fill('10b981')->encode(new JpegEncoder(90)));

        $dispatcher = FileThumbnail::getEventDispatcher();

        try {
            $service = app(FileStorageService::class);
            $file = $service->storeUploadedFile(new UploadedFile($tmpOriginal, 'orig.jpg', 'image/jpeg', null, true));

            $originalMasterBinary = Storage::disk('public')->get($file->relativePath());
            $originalThumbBinaries = [];
            foreach ($file->thumbnails as $thumb) {
                $originalThumbBinaries[$thumb->relativePath()] = Storage::disk('public')->get($thumb->relativePath());
            }

            $expectedCreatedNormalPath = $file->path.'/640/'.$file->name;
            $expectedCreatedLargePath = $file->path.'/1280/'.$file->name;

            // Forzar fallo SQL al crear la miniatura `large` tras haber sobrescrito micro/small/medium y creado normal
            FileThumbnail::creating(static function (FileThumbnail $thumb): void {
                if ($thumb->key === 'large') {
                    throw new RuntimeException('Simulated DB failure during thumbnail creation');
                }
            });

            try {
                $service->replaceImage($file, new UploadedFile($tmpReplace, 'repl.jpg', 'image/jpeg', null, true));
                $this->fail('Se esperaba RuntimeException simulada durante la transacción.');
            } catch (RuntimeException $e) {
                $this->assertSame('Simulated DB failure during thumbnail creation', $e->getMessage());
            }

            // Tanto el maestro como todas las miniaturas previas deben conservar sus bytes exactos
            $this->assertSame($originalMasterBinary, Storage::disk('public')->get($file->relativePath()));
            foreach ($originalThumbBinaries as $path => $expectedBinary) {
                $this->assertSame($expectedBinary, Storage::disk('public')->get($path));
            }

            // Las miniaturas nuevas escritas en disco antes del fallo deben haberse eliminado
            Storage::disk('public')->assertMissing($expectedCreatedNormalPath);
            Storage::disk('public')->assertMissing($expectedCreatedLargePath);

            $file->refresh();
            $this->assertSame(500, $file->width);
            $this->assertSame(300, $file->height);
        } finally {
            FileThumbnail::flushEventListeners();
            if ($dispatcher !== null) {
                FileThumbnail::setEventDispatcher($dispatcher);
            }
            @unlink($tmpOriginal);
            @unlink($tmpReplace);
        }
    }

    public function test_find_reusable_duplicate_returns_lowest_id_deterministically(): void
    {
        Storage::fake('public');

        $manager = ImageManager::usingDriver(Driver::class);
        $tmpFile = tempnam(sys_get_temp_dir(), 'dup_det_');
        $this->assertIsString($tmpFile);
        file_put_contents($tmpFile, (string) $manager->createImage(400, 300)->fill('334155')->encode(new JpegEncoder(85)));

        try {
            $service = app(FileStorageService::class);

            $first = $service->storeOrReuseUploadedFile(
                uploadedFile: new UploadedFile($tmpFile, 'same.jpg', 'image/jpeg', null, true),
                module: 'content',
                deduplicate: false,
            );
            $second = $service->storeOrReuseUploadedFile(
                uploadedFile: new UploadedFile($tmpFile, 'same.jpg', 'image/jpeg', null, true),
                module: 'content',
                deduplicate: false,
            );

            $this->assertLessThan($second['file']->id, $first['file']->id);

            $reused = $service->storeOrReuseUploadedFile(
                uploadedFile: new UploadedFile($tmpFile, 'same.jpg', 'image/jpeg', null, true),
                module: 'content',
                deduplicate: true,
            );

            $this->assertTrue($reused['reused']);
            $this->assertSame($first['file']->id, $reused['file']->id);
        } finally {
            @unlink($tmpFile);
        }
    }

    public function test_exceeds_pixel_limit_rejects_decompression_bombs_before_decoding(): void
    {
        Storage::fake('public');

        $this->assertFalse(File::exceedsPixelLimit(1920, 1080));
        $this->assertTrue(File::exceedsPixelLimit(File::MAX_SOURCE_DIMENSION + 1, 100));
        $this->assertTrue(File::exceedsPixelLimit(8000, 6000)); // 48 MP > 40 MP

        // Cabecera PNG válida declarando 13000x13000 px (sin decodificar píxeles reales)
        $ihdrData = pack('NNCCCCC', 13000, 13000, 8, 2, 0, 0, 0);
        $ihdrChunk = pack('N', 13).'IHDR'.$ihdrData.pack('N', crc32('IHDR'.$ihdrData));
        $pngBomb = "\x89PNG\r\n\x1a\n".$ihdrChunk.pack('N', 0).'IEND'.pack('N', crc32('IEND'));

        // Cabecera GIF89a válida declarando 13000x13000 px
        $gifBomb = 'GIF89a'.pack('vv', 13000, 13000)."\x80\x00\x00\x00\x00\x00\xFF\xFF\xFF\x3B";

        $tmpPng = tempnam(sys_get_temp_dir(), 'bomb_png_');
        $tmpGif = tempnam(sys_get_temp_dir(), 'bomb_gif_');
        $this->assertIsString($tmpPng);
        $this->assertIsString($tmpGif);
        file_put_contents($tmpPng, $pngBomb);
        file_put_contents($tmpGif, $gifBomb);

        try {
            $service = app(FileStorageService::class);

            try {
                $service->storeUploadedFile(new UploadedFile($tmpPng, 'bomb.png', 'image/png', null, true));
                $this->fail('Se esperaba InvalidArgumentException para PNG decompression bomb.');
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('pixel limits', $e->getMessage());
            }

            try {
                $service->storeUploadedFile(new UploadedFile($tmpGif, 'bomb.gif', 'image/gif', null, true));
                $this->fail('Se esperaba InvalidArgumentException para GIF decompression bomb.');
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('pixel limits', $e->getMessage());
            }

            try {
                app(ImageProcessingService::class)->processAndStoreFromPath($tmpPng, 'public', 'uploads');
                $this->fail('Se esperaba InvalidArgumentException en ImageProcessingService para decompression bomb.');
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('pixel limits', $e->getMessage());
            }

            $this->assertSame([], Storage::disk('public')->allFiles());
        } finally {
            @unlink($tmpPng);
            @unlink($tmpGif);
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
