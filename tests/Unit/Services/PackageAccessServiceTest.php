<?php

namespace Tests\Unit\Services;

use App\Models\ManualAccessGrant;
use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Services\PackageAccessService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageAccessServiceTest extends TestCase
{
    use RefreshDatabase;

    private PackageAccessService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(PackageAccessService::class);
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Access',
            'lastname' => 'Tester',
            'email' => 'access@test.com',
            'phone' => '09123456789',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
    }

    public function test_user_with_active_subscription_has_access(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'Gold',
            'slug' => 'gold-access',
            'price' => 49.99,
            'duration_days' => 30,
        ]);

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addDays(30),
        ]);

        $this->assertTrue($this->service->userHasAccessToPackage($user, $package->id));
    }

    public function test_free_video_grants_access_without_subscription(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'Free Package',
            'slug' => 'free-package',
            'price' => 0,
            'duration_days' => 0,
        ]);

        $video = \App\Models\Video::create([
            'title' => 'Free Video',
            'slug' => 'free-video',
            'publication_status' => 'published',
            'duration_seconds' => 300,
            'is_free' => true,
        ]);

        $this->assertTrue($this->service->canAccessVideo($user, $video));
    }

    public function test_user_without_subscription_no_access(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'Silver',
            'slug' => 'silver-no-access',
            'price' => 29.99,
            'duration_days' => 14,
        ]);

        $this->assertFalse($this->service->userHasAccessToPackage($user, $package->id));
    }

    public function test_expired_subscription_no_access(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'Bronze',
            'slug' => 'bronze-expired',
            'price' => 19.99,
            'duration_days' => 7,
        ]);

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'expired',
            'starts_at' => Carbon::now()->subDays(30),
            'ends_at' => Carbon::now()->subDays(23),
            'expired_at' => Carbon::now()->subDays(23),
        ]);

        $this->assertFalse($this->service->userHasAccessToPackage($user, $package->id));
    }

    public function test_user_with_manual_grant_has_access(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'VIP',
            'slug' => 'vip-grant',
            'price' => 99.99,
            'duration_days' => 60,
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'lastname' => 'Granter',
            'email' => 'granter@test.com',
            'phone' => '09123456780',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        ManualAccessGrant::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addDays(60),
            'is_active' => true,
        ]);

        $this->assertTrue($this->service->userHasAccessToPackage($user, $package->id));
    }
}
