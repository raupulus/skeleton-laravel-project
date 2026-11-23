<?php

declare(strict_types=1);

namespace Tests\Feature\Commands;

use App\Models\File;
use App\Models\Post;
use App\Services\FileStorageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PruneOrphanFilesCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_prune_orphans_removes_only_unlinked_files_older_than_threshold(): void
    {
        Storage::fake('public');

        $service = app(FileStorageService::class);
        $oldOrphan = $service->storeUploadedFile(UploadedFile::fake()->image('old-orphan.jpg', 400, 300));
        $recentOrphan = $service->storeUploadedFile(UploadedFile::fake()->image('recent-orphan.jpg', 400, 300));
        $oldLinked = $service->storeUploadedFile(UploadedFile::fake()->image('old-linked.jpg', 400, 300));

        File::query()->whereKey($oldOrphan->id)->update(['created_at' => now()->subHours(30)]);
        File::query()->whereKey($oldLinked->id)->update(['created_at' => now()->subHours(30)]);

        $post = Post::factory()->published()->create();
        $post->syncCoverFile($oldLinked->id);

        $this->artisan('files:prune-orphans', ['--hours' => 24, '--dry-run' => true])
            ->expectsOutputToContain('1.')
            ->assertExitCode(0);

        $this->assertDatabaseHas('files', ['id' => $oldOrphan->id]);

        $this->artisan('files:prune-orphans', ['--hours' => 24])
            ->expectsOutputToContain('1.')
            ->assertExitCode(0);

        $this->assertDatabaseMissing('files', ['id' => $oldOrphan->id]);
        $this->assertDatabaseHas('files', ['id' => $recentOrphan->id]);
        $this->assertDatabaseHas('files', ['id' => $oldLinked->id]);
    }
}
