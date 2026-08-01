<?php

namespace Tests\Unit\Services;

use App\Services\MediaStorageService;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaStorageServiceTest extends TestCase
{
    public function test_resolves_private_media_disk_first(): void
    {
        Storage::disk('media')->put('videos/disk-priority.mp4', 'media');
        $dir = public_path('uploads/videos');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($dir . '/disk-priority.mp4', 'public');

        $path = app(MediaStorageService::class)->resolvePath('videos/disk-priority.mp4');

        $this->assertNotNull($path);
        $this->assertStringContainsString('storage/app/media', str_replace('\\', '/', $path));

        Storage::disk('media')->delete('videos/disk-priority.mp4');
        @unlink($dir . '/disk-priority.mp4');
    }

    public function test_falls_back_to_legacy_public_uploads(): void
    {
        $dir = public_path('uploads/videos');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($dir . '/legacy-only.mp4', 'public');

        $path = app(MediaStorageService::class)->resolvePath('videos/legacy-only.mp4');

        $this->assertNotNull($path);
        $this->assertStringContainsString('uploads/videos/legacy-only.mp4', str_replace('\\', '/', $path));

        @unlink($path);
    }

    public function test_returns_null_when_missing(): void
    {
        $service = app(MediaStorageService::class);

        $this->assertNull($service->resolvePath('videos/does-not-exist.mp4'));
        $this->assertNull($service->resolvePath(null));
        $this->assertNull($service->resolvePath(''));
        $this->assertFalse($service->exists('videos/does-not-exist.mp4'));
    }
}
