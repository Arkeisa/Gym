<?php

namespace Tests\Feature\Admin;

use App\Models\ManualAccessGrant;
use App\Models\Package;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class ManualAccessGrantMigrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_08_01_000001_add_video_id_to_manual_access_grants_table.php');
    }

    public function test_forward_schema_supports_package_and_standalone_video_grants(): void
    {
        $user = User::factory()->create();
        $package = Package::factory()->create();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 100,
        ]);

        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(5),
            'is_active' => true,
        ]);

        ManualAccessGrant::create([
            'user_id' => $user->id,
            'video_id' => $video->id,
            'granted_by' => $user->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(5),
            'is_active' => true,
        ]);

        $this->assertTrue(Schema::hasColumn('manual_access_grants', 'package_id'));
        $this->assertTrue(Schema::hasColumn('manual_access_grants', 'video_id'));
        $this->assertDatabaseHas('manual_access_grants', [
            'package_id' => $package->id,
            'video_id' => null,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('manual_access_grants', [
            'video_id' => $video->id,
            'package_id' => null,
            'is_active' => true,
        ]);
    }

    public function test_down_aborts_and_preserves_data_when_video_grants_exist(): void
    {
        $user = User::factory()->create();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 100,
        ]);

        $grant = ManualAccessGrant::create([
            'user_id' => $user->id,
            'video_id' => $video->id,
            'granted_by' => $user->id,
            'starts_at' => now(),
            'ends_at' => null,
            'is_active' => true,
        ]);

        try {
            $this->migration()->down();
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('video-only grants', $e->getMessage());
        }

        $this->assertDatabaseHas('manual_access_grants', [
            'id' => $grant->id,
            'video_id' => $video->id,
            'package_id' => null,
            'is_active' => true,
        ]);
        $this->assertTrue(Schema::hasColumn('manual_access_grants', 'video_id'));
    }

    public function test_down_succeeds_when_only_package_grants_exist(): void
    {
        $user = User::factory()->create();
        $package = Package::factory()->create();

        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $user->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(5),
            'is_active' => true,
        ]);

        $this->migration()->down();

        $this->assertDatabaseHas('manual_access_grants', [
            'package_id' => $package->id,
            'is_active' => true,
        ]);
    }
}
