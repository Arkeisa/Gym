<?php

namespace Tests\Unit\Services;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use App\Services\SubscriptionService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionServiceTest extends TestCase
{
    use RefreshDatabase;

    private SubscriptionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(SubscriptionService::class);
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Sub',
            'lastname' => 'Tester',
            'email' => 'sub@test.com',
            'phone' => '09123456789',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
    }

    public function test_activate_subscription(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'Monthly',
            'slug' => 'monthly-activate',
            'price' => 29.99,
            'duration_days' => 30,
        ]);

        $subscription = $this->service->activate($user, $package);

        $this->assertEquals(Subscription::STATUS_ACTIVE, $subscription->status);
        $this->assertEquals($user->id, $subscription->user_id);
        $this->assertEquals($package->id, $subscription->package_id);
        $this->assertNotNull($subscription->starts_at);
        $this->assertNotNull($subscription->ends_at);
        $this->assertTrue($subscription->ends_at->isFuture());
    }

    public function test_expire_subscription(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'Expired Plan',
            'slug' => 'expired-plan-service',
            'price' => 19.99,
            'duration_days' => 7,
        ]);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => Carbon::now()->subDays(10),
            'ends_at' => Carbon::now()->subDays(3),
        ]);

        $expired = $this->service->expire($subscription);

        $this->assertEquals(Subscription::STATUS_EXPIRED, $expired->status);
        $this->assertNotNull($expired->expired_at);
    }

    public function test_pause_subscription(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'Pausable Plan',
            'slug' => 'pausable-plan',
            'price' => 39.99,
            'duration_days' => 30,
        ]);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addDays(30),
        ]);

        $paused = $this->service->pause($subscription);

        $this->assertEquals(Subscription::STATUS_PAUSED, $paused->status);
        $this->assertNotNull($paused->paused_at);
    }

    public function test_resume_subscription(): void
    {
        $user = $this->createUser();

        $package = Package::create([
            'name' => 'Resumable Plan',
            'slug' => 'resumable-plan',
            'price' => 49.99,
            'duration_days' => 30,
        ]);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'paused',
            'starts_at' => Carbon::now()->subDays(10),
            'ends_at' => Carbon::now()->addDays(20),
            'paused_at' => Carbon::now()->subDays(5),
        ]);

        $resumed = $this->service->resume($subscription);

        $this->assertEquals(Subscription::STATUS_ACTIVE, $resumed->status);
        $this->assertNotNull($resumed->resumed_at);
        $this->assertTrue($resumed->ends_at->isFuture());
    }
}
