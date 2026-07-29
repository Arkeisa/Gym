<?php

namespace Tests\Feature\Gym;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createActiveUser(): User
    {
        $user = User::factory()->create([
            'email' => 'testuser@test.com',
        ]);
        $user->assignRole('member');
        $user->profile()->create(['profile_completed_at' => now()]);

        return $user->fresh();
    }

    public function test_user_can_view_subscriptions(): void
    {
        $user = $this->createActiveUser();

        $package = Package::create([
            'name' => 'Gold Plan',
            'slug' => 'gold-plan',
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

        $response = $this->actingAs($user)->get(route('member.dashboard'));

        $response->assertOk();
    }

    public function test_user_can_view_subscription_detail(): void
    {
        $user = $this->createActiveUser();

        $package = Package::create([
            'name' => 'Silver Plan',
            'slug' => 'silver-plan',
            'price' => 29.99,
            'duration_days' => 14,
        ]);

        Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addDays(14),
        ]);

        $response = $this->actingAs($user)->get(route('member.dashboard'));

        $response->assertOk();
    }

    public function test_expired_subscription_is_not_active(): void
    {
        $user = $this->createActiveUser();

        $package = Package::create([
            'name' => 'Expired Plan',
            'slug' => 'expired-plan',
            'price' => 19.99,
            'duration_days' => 30,
        ]);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'expired',
            'starts_at' => Carbon::now()->subDays(60),
            'ends_at' => Carbon::now()->subDays(30),
            'expired_at' => Carbon::now()->subDays(30),
        ]);

        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'status' => 'expired',
        ]);

        $this->assertDatabaseMissing('subscriptions', [
            'id' => $subscription->id,
            'status' => 'active',
        ]);
    }

    public function test_active_subscription_has_days_remaining(): void
    {
        $user = $this->createActiveUser();

        $package = Package::create([
            'name' => 'Active Plan',
            'slug' => 'active-plan',
            'price' => 59.99,
            'duration_days' => 30,
        ]);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addDays(30),
        ]);

        $this->assertTrue($subscription->ends_at->isFuture());
        $this->assertGreaterThanOrEqual(29, Carbon::now()->diffInDays($subscription->ends_at, false));
    }
}
