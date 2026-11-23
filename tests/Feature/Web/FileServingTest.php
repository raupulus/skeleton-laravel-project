<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Enums\Role;
use App\Models\File;
use App\Models\User;
use App\Services\FileStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use Tests\TestCase;

class FileServingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_file_and_thumbnail_and_resize_and_download_work_properly(): void
    {
        Storage::fake('public');

        $file = $this->createStoredImage(isPrivate: false, width: 1400, height: 800);

        $fileResp = $this->get($file->url)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp')
            ->assertHeader('ETag');

        $fileEtag = (string) $fileResp->headers->get('ETag');
        $this->withHeader('If-None-Match', $fileEtag)
            ->get($file->url)
            ->assertStatus(304);

        $thumb = $file->thumbnails->firstWhere('key', 'small');
        $this->assertNotNull($thumb);

        $thumbResp = $this->get($thumb->url)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp')
            ->assertHeader('ETag');

        $this->withHeader('If-None-Match', (string) $thumbResp->headers->get('ETag'))
            ->get($thumb->url)
            ->assertStatus(304);

        // Ancho intermedio 500 se resuelve al mayor permitido <= 500 -> 320 (medium)
        $this->get(route('file.resize', ['module' => $file->module, 'id' => $file->id, 'width' => 500, 'slug' => $file->name]))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp');

        // Descarga conserva nombre original
        $downloadResponse = $this->get($file->download_url)->assertOk();
        $this->assertStringContainsString('sample.jpg', (string) $downloadResponse->headers->get('Content-Disposition'));
    }

    public function test_private_file_and_thumbnail_enforce_ownership_and_admin_access(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $otherUser = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $admin = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);

        $file = $this->createStoredImage(isPrivate: true, owner: $owner, width: 900, height: 600);
        $thumb = $file->thumbnails->firstWhere('key', 'small');
        $this->assertNotNull($thumb);

        // Invitado y otro usuario reciben 403 con imagen genérica
        $this->get($file->url)->assertForbidden()->assertHeader('Content-Type', 'image/webp');
        $this->get($thumb->url)->assertForbidden()->assertHeader('Content-Type', 'image/webp');

        $this->actingAs($otherUser)->get($file->url)->assertForbidden();
        $this->actingAs($otherUser)->get($thumb->url)->assertForbidden();

        // Dueño y administrador distinto del dueño acceden correctamente
        $this->actingAs($owner)->get($file->url)->assertOk();
        $this->actingAs($owner)->get($thumb->url)->assertOk();

        $this->actingAs($admin)->get($file->url)->assertOk();
        $this->actingAs($admin)->get($thumb->url)->assertOk();
    }

    public function test_missing_disk_file_or_wrong_module_returns_404_never_500(): void
    {
        Storage::fake('public');

        $file = File::factory()->create([
            'module' => 'content',
            'path' => 'files/content/missing',
            'name' => 'no-existe.webp',
        ]);

        $this->get(route('file.get', ['module' => 'other', 'id' => $file->id]))->assertNotFound();
        $this->get($file->url)->assertNotFound()->assertHeader('Content-Type', 'image/webp');
        $this->get($file->download_url)->assertNotFound()->assertHeader('Content-Type', 'image/webp');
    }

    public function test_delete_route_forbids_other_users_and_allows_owner_and_admin(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $otherUser = User::factory()->create(['role' => Role::User, 'is_active' => true]);
        $admin = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);

        $file1 = $this->createStoredImage(isPrivate: false, owner: $owner);
        $file2 = $this->createStoredImage(isPrivate: false, owner: $owner);

        $this->actingAs($otherUser)
            ->deleteJson(route('file.destroy', $file1->id))
            ->assertForbidden();

        $this->actingAs($owner)
            ->deleteJson(route('file.destroy', $file1->id))
            ->assertNoContent();
        $this->assertDatabaseMissing('files', ['id' => $file1->id]);

        $this->actingAs($admin)
            ->deleteJson(route('file.destroy', $file2->id))
            ->assertNoContent();
        $this->assertDatabaseMissing('files', ['id' => $file2->id]);
    }

    public function test_standard_admin_cannot_access_or_delete_superadmin_private_file(): void
    {
        Storage::fake('local');

        $superAdmin = User::factory()->superadmin()->create(['is_active' => true]);
        $standardAdmin = User::factory()->admin()->create(['is_active' => true]);

        $file = $this->createStoredImage(isPrivate: true, owner: $superAdmin, width: 800, height: 600);

        $this->actingAs($standardAdmin)
            ->get($file->url)
            ->assertForbidden();

        $this->actingAs($standardAdmin)
            ->deleteJson(route('file.destroy', $file->id))
            ->assertForbidden();

        $this->actingAs($superAdmin)
            ->get($file->url)
            ->assertOk();
    }

    private function createStoredImage(
        bool $isPrivate = false,
        ?User $owner = null,
        int $width = 800,
        int $height = 500,
    ): File {
        $manager = ImageManager::usingDriver(Driver::class);
        $rawJpeg = (string) $manager->createImage($width, $height)->fill('1e3a8a')->encode(new JpegEncoder(85));
        $tmpFile = tempnam(sys_get_temp_dir(), 'serve_test_');
        $this->assertIsString($tmpFile);
        file_put_contents($tmpFile, $rawJpeg);

        try {
            $uploaded = new UploadedFile($tmpFile, 'sample.jpg', 'image/jpeg', null, true);

            return app(FileStorageService::class)->storeUploadedFile(
                uploadedFile: $uploaded,
                module: 'content',
                isPrivate: $isPrivate,
                owner: $owner,
            );
        } finally {
            @unlink($tmpFile);
        }
    }
}
