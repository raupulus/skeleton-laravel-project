<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Post;
use App\Services\ImageProcessingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use InvalidArgumentException;
use Tests\TestCase;

class ImageProcessingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_orients_scales_strips_exif_and_encodes_to_webp_with_thumbnail(): void
    {
        Storage::fake('public');

        $manager = ImageManager::usingDriver(Driver::class);
        $rawJpeg = (string) $manager->createImage(1000, 1400)->fill('1e40af')->encode(new JpegEncoder(90));
        $jpegWithExif = $this->injectExifOrientationAndGps($rawJpeg, 6);

        $tmpFile = tempnam(sys_get_temp_dir(), 'exif_test_');
        $this->assertIsString($tmpFile);
        file_put_contents($tmpFile, $jpegWithExif);

        try {
            $exifBefore = @exif_read_data($tmpFile);
            $this->assertIsArray($exifBefore);
            $this->assertSame(6, $exifBefore['Orientation'] ?? null);
            $this->assertArrayHasKey('GPSLatitude', $exifBefore);

            $storedPath = app(ImageProcessingService::class)->processAndStoreFromPath(
                sourcePath: $tmpFile,
                disk: 'public',
                directory: 'posts',
            );

            $this->assertStringStartsWith('posts/', $storedPath);
            $this->assertStringEndsWith('.webp', $storedPath);
            Storage::disk('public')->assertExists($storedPath);

            $thumbPath = ImageProcessingService::thumbnailPath($storedPath);
            $this->assertNotNull($thumbPath);
            Storage::disk('public')->assertExists($thumbPath);

            $webpBinary = Storage::disk('public')->get($storedPath);
            $this->assertIsString($webpBinary);
            $this->assertStringNotContainsString('Exif', $webpBinary);

            // Al rotar físicamente orientation=6 (90° CW), 1000x1400 pasa a 1400x1000
            $decoded = $manager->decodeBinary($webpBinary);
            $this->assertSame(1400, $decoded->width());
            $this->assertSame(1000, $decoded->height());

            $decodedThumb = $manager->decodeBinary((string) Storage::disk('public')->get($thumbPath));
            $this->assertSame(800, $decodedThumb->width());
            $this->assertLessThan(800, $decodedThumb->height());

            // Al borrar definitivamente el Post asociado, se limpian tanto el WebP como su miniatura
            $post = Post::factory()->create(['image' => $storedPath]);
            $post->forceDelete();

            Storage::disk('public')->assertMissing($storedPath);
            Storage::disk('public')->assertMissing($thumbPath);
        } finally {
            @unlink($tmpFile);
        }
    }

    public function test_it_rejects_non_image_payload_with_fake_extension(): void
    {
        Storage::fake('public');

        $tmpFile = tempnam(sys_get_temp_dir(), 'svg_test_');
        $this->assertIsString($tmpFile);
        file_put_contents($tmpFile, '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');

        try {
            $this->expectException(InvalidArgumentException::class);

            app(ImageProcessingService::class)->processAndStoreFromPath(
                sourcePath: $tmpFile,
                disk: 'public',
                directory: 'posts',
            );
        } finally {
            @unlink($tmpFile);
        }
    }

    /**
     * Inserta un segmento APP1 EXIF mínimo con Orientation y coordenadas GPS en un JPEG válido.
     */
    private function injectExifOrientationAndGps(string $jpegBinary, int $orientation): string
    {
        // Cabecera TIFF little-endian: "II", 0x002A, offset IFD0 = 8
        $tiffHeader = "II\x2A\x00".pack('V', 8);

        // IFD0: 2 entradas (0x0112 Orientation SHORT, 0x8825 GPSInfo LONG)
        $ifd0Count = pack('v', 2);
        $gpsIfdOffset = 8 + 2 + (2 * 12) + 4; // justo después de IFD0 + next_ifd(4)
        $entryOrientation = pack('vvVV', 0x0112, 3, 1, $orientation);
        $entryGpsPtr = pack('vvVV', 0x8825, 4, 1, $gpsIfdOffset);
        $ifd0Next = pack('V', 0);

        // GPS IFD: 1 entrada (0x0002 GPSLatitude RATIONAL count=3)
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
