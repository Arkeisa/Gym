<?php

namespace Tests\Feature\Admin;

use App\Models\ManualAccessGrant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Video;
use App\Services\PackageAccessService;
use App\Services\VideoPlaybackService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAccessManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createAdmin(): User
    {
        $user = User::factory()->create(['email' => 'admin@test.com']);
        $user->assignRole('super-admin');
        return $user;
    }

    private function createPlainAdmin(): User
    {
        $user = User::factory()->create(['email' => 'plain-admin@test.com']);
        $user->assignRole('admin');
        return $user;
    }

    private function createMember(): User
    {
        $user = User::factory()->create();
        $user->assignRole('member');
        return $user;
    }

    // ─── Dashboard ───────────────────────────────────────────────

    public function test_dashboard_has_no_pending_or_recent_payments(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('پرداخت‌های در انتظار')
            ->assertDontSee('پرداخت‌های اخیر')
            ->assertSee('دسترسی سریع')
            ->assertSee('مدیریت کاربران و دسترسی‌ها');
    }

    public function test_dashboard_renders_metric_cards(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('کل کاربران')
            ->assertSee('اعضای فعال')
            ->assertSee('درآمد کل');
    }

    // ─── Users & Access page ─────────────────────────────────────

    public function test_admin_can_view_users_and_access_page(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.subscriptions.index'))
            ->assertOk()
            ->assertSee('مدیریت کاربران و دسترسی‌ها');
    }

    public function test_member_cannot_access_admin_users_page(): void
    {
        $member = $this->createMember();

        $this->actingAs($member)
            ->get(route('admin.subscriptions.index'))
            ->assertRedirect(route('member.dashboard'));
    }

    public function test_users_list_shows_members_and_search_filters(): void
    {
        $admin = $this->createAdmin();
        $alice = $this->createMember();
        $alice->update(['name' => 'Alice']);
        $bob = $this->createMember();
        $bob->update(['name' => 'Bob']);

        $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['search' => 'Alice', 'tab' => 'users']))
            ->assertOk()
            ->assertSee($alice->email)
            ->assertDontSee($bob->email);
    }

    public function test_status_filter_filters_blocked_users(): void
    {
        $admin = $this->createAdmin();
        $blocked = $this->createMember();
        $blocked->update(['status' => 'blocked']);
        $active = $this->createMember();

        $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['status' => 'blocked', 'tab' => 'users']))
            ->assertOk()
            ->assertSee($blocked->email)
            ->assertDontSee($active->email);
    }

    public function test_date_filter_filters_members(): void
    {
        $admin = $this->createAdmin();
        $old = $this->createMember();
        $old->created_at = now()->subDays(10);
        $old->save();
        $recent = $this->createMember();

        $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['date_from' => now()->subDays(2)->toDateString(), 'tab' => 'users']))
            ->assertOk()
            ->assertSee($recent->email)
            ->assertDontSee($old->email);
    }

    public function test_users_page_lists_member_without_any_package(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();

        $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['tab' => 'users']))
            ->assertOk()
            ->assertSee('کاربران')
            ->assertSee($member->email)
            ->assertSee('بدون پکیج فعال');
    }

    public function test_users_page_separates_admins_and_members(): void
    {
        $admin = $this->createAdmin();
        $plainAdmin = $this->createPlainAdmin();
        $member = $this->createMember();

        $response = $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['tab' => 'users']))
            ->assertOk();

        $response->assertSee('مدیران سیستم')
            ->assertSee('کاربران')
            ->assertSee($plainAdmin->email)
            ->assertSee($member->email);
    }

    public function test_users_panel_is_server_visible_on_default_tab(): void
    {
        $admin = $this->createAdmin();

        $default = $this->actingAs($admin)
            ->get(route('admin.subscriptions.index'))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression(
            '/x-show="tab === \'users\'"\s*class="space-y-6"/',
            $default
        );

        $grantsTab = $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['tab' => 'grants']))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression(
            '/x-show="tab === \'users\'"\s*x-cloak/',
            $grantsTab
        );
    }

    public function test_recent_grants_tab_renders_when_grant_exists(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();

        ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.subscriptions.index', ['tab' => 'grants']))
            ->assertOk();
    }

    public function test_manual_access_index_renders_when_grant_exists(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();

        ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.manualAccess.index'))
            ->assertOk();
    }

    // ─── Suspend / Reactivate ────────────────────────────────────

    public function test_admin_can_suspend_member(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();

        $this->actingAs($admin)
            ->post(route('admin.users.suspend', $member), ['reason' => 'test suspension'])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $member->id,
            'status' => 'blocked',
        ]);
        $this->assertNotNull($member->fresh()->blocked_at);
        $this->assertEquals('test suspension', $member->fresh()->blocked_reason);
    }

    public function test_suspended_member_is_blocked_from_member_area(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();

        $this->actingAs($admin)->post(route('admin.users.suspend', $member), ['reason' => 'rule break']);

        $this->actingAs($member->fresh())
            ->get(route('member.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_reactivate_member(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $member->update(['status' => 'blocked', 'blocked_at' => now(), 'blocked_reason' => 'x']);

        $this->actingAs($admin)
            ->post(route('admin.users.reactivate', $member))
            ->assertRedirect();

        $fresh = $member->fresh();
        $this->assertEquals('active', $fresh->status);
        $this->assertNull($fresh->blocked_at);
        $this->assertNull($fresh->blocked_reason);
    }

    public function test_admin_cannot_suspend_self(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.users.suspend', $admin), ['reason' => 'self'])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'status' => 'active']);
    }

    public function test_plain_admin_cannot_suspend_admin_account(): void
    {
        $superAdmin = $this->createAdmin();
        $plainAdmin = $this->createPlainAdmin();

        $this->actingAs($plainAdmin)
            ->post(route('admin.users.suspend', $superAdmin), ['reason' => 'x'])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $superAdmin->id, 'status' => 'active']);
    }

    public function test_super_admin_can_suspend_plain_admin(): void
    {
        $superAdmin = $this->createAdmin();
        $plainAdmin = $this->createPlainAdmin();

        $this->actingAs($superAdmin)
            ->post(route('admin.users.suspend', $plainAdmin), ['reason' => 'co-admin'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $plainAdmin->id, 'status' => 'blocked']);
    }

    // ─── Delete ──────────────────────────────────────────────────

    public function test_admin_can_delete_member(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $member->update(['status' => 'blocked']);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $member))
            ->assertRedirect();

        $this->assertSoftDeleted('users', ['id' => $member->id]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_plain_admin_cannot_delete_admin_account(): void
    {
        $superAdmin = $this->createAdmin();
        $plainAdmin = $this->createPlainAdmin();

        $this->actingAs($plainAdmin)
            ->delete(route('admin.users.destroy', $superAdmin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);
    }

    // ─── Package grants ──────────────────────────────────────────

    public function test_admin_can_grant_package_access(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 100,
        ]);
        $package->videos()->attach($video->id, ['episode_number' => 1]);

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'package',
                'resource_ids' => [$package->id],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(30)->toDateString(),
                'reason' => 'compensation',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('manual_access_grants', [
            'user_id' => $member->id,
            'package_id' => $package->id,
            'video_id' => null,
            'is_active' => true,
        ]);

        $this->assertTrue($member->fresh()->hasAccessToPackage($package->id));
        $this->assertTrue(app(PackageAccessService::class)->canAccessVideo($member->fresh(), $video));
    }

    public function test_admin_can_grant_lifetime_access(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'package',
                'resource_ids' => [$package->id],
                'is_lifetime' => 1,
            ])
            ->assertSessionHas('success');

        $grant = ManualAccessGrant::where('user_id', $member->id)->first();
        $this->assertNotNull($grant);
        $this->assertTrue($grant->is_lifetime);
        $this->assertNull($grant->ends_at);
        $this->assertNotNull($grant->starts_at);
    }

    // ─── Standalone video grants ─────────────────────────────────

    public function test_admin_can_grant_standalone_video_access(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 250000,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'video',
                'resource_ids' => [$video->id],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(10)->toDateString(),
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('manual_access_grants', [
            'user_id' => $member->id,
            'video_id' => $video->id,
            'package_id' => null,
            'is_active' => true,
        ]);

        $this->assertTrue(app(PackageAccessService::class)->canAccessVideo($member->fresh(), $video));
    }

    public function test_grant_rejects_package_only_video_as_standalone(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => true,
        ]);
        $package->videos()->attach($video->id, ['episode_number' => 1]);

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'video',
                'resource_ids' => [$video->id],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(10)->toDateString(),
            ])
            ->assertSessionHasErrors('resource_ids');

        $this->assertDatabaseMissing('manual_access_grants', ['user_id' => $member->id]);
    }

    public function test_grant_rejects_no_target(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(10)->toDateString(),
            ])
            ->assertSessionHasErrors('resource_ids');

        $this->assertDatabaseMissing('manual_access_grants', ['user_id' => $member->id]);
    }

    public function test_grant_rejects_id_that_does_not_exist_in_chosen_type(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 100,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'package',
                'resource_ids' => [$video->id],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(10)->toDateString(),
            ])
            ->assertSessionHasErrors('resource_ids');

        $this->assertDatabaseMissing('manual_access_grants', ['user_id' => $member->id]);
    }

    public function test_admin_can_grant_multiple_packages_in_one_batch(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $packageA = Package::factory()->create();
        $packageB = Package::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'package',
                'resource_ids' => [$packageA->id, $packageB->id],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(30)->toDateString(),
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('manual_access_grants', [
            'user_id' => $member->id,
            'package_id' => $packageA->id,
            'video_id' => null,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('manual_access_grants', [
            'user_id' => $member->id,
            'package_id' => $packageB->id,
            'video_id' => null,
            'is_active' => true,
        ]);
        $this->assertSame(2, ManualAccessGrant::where('user_id', $member->id)->count());
    }

    public function test_batch_grant_skips_existing_active_grants(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();

        ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'package',
                'resource_ids' => [$package->id, $package->id],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(30)->toDateString(),
            ])
            ->assertSessionHas('success');

        $this->assertSame(1, ManualAccessGrant::where('user_id', $member->id)->count());
        $this->assertStringContainsString('دسترسی جدیدی اعطا نشد', session('success'));
        $this->assertStringContainsString('1 دسترسی از قبل فعال بود', session('success'));
    }

    public function test_regrant_after_revoke_creates_new_row(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();

        ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => false,
            'revoked_at' => now(),
            'revoked_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'package',
                'resource_ids' => [$package->id],
                'is_lifetime' => 1,
            ])
            ->assertSessionHas('success');

        $this->assertSame(2, ManualAccessGrant::where('user_id', $member->id)->count());
        $this->assertSame(1, ManualAccessGrant::where('user_id', $member->id)->where('is_active', true)->count());
    }

    public function test_batch_grant_rejects_inactive_package(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create(['is_active' => false]);

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'package',
                'resource_ids' => [$package->id],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(10)->toDateString(),
            ])
            ->assertSessionHasErrors('resource_ids');

        $this->assertDatabaseMissing('manual_access_grants', ['user_id' => $member->id]);
    }

    public function test_batch_grant_rejects_free_video(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $video = Video::factory()->create(['is_free' => true, 'is_package_only' => false]);

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'video',
                'resource_ids' => [$video->id],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(10)->toDateString(),
            ])
            ->assertSessionHasErrors('resource_ids');

        $this->assertDatabaseMissing('manual_access_grants', ['user_id' => $member->id]);
    }

    public function test_batch_grant_rejects_forged_resource_id(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();

        $this->actingAs($admin)
            ->post(route('admin.manualAccess.store'), [
                'user_id' => $member->id,
                'resource_type' => 'package',
                'resource_ids' => [999999],
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(10)->toDateString(),
            ])
            ->assertSessionHasErrors('resource_ids');

        $this->assertDatabaseMissing('manual_access_grants', ['user_id' => $member->id]);
    }

    public function test_revoke_grant_removes_access(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 100,
        ]);
        $package->videos()->attach($video->id, ['episode_number' => 1]);

        $grant = ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.manualAccess.destroy', $grant))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('manual_access_grants', [
            'id' => $grant->id,
            'is_active' => false,
        ]);

        $this->assertFalse(app(PackageAccessService::class)->canAccessVideo($member->fresh(), $video));
    }

    public function test_paid_package_access_survives_manual_grant_revoke(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 100,
        ]);
        $package->videos()->attach($video->id, ['episode_number' => 1]);

        Subscription::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'source' => 'payment',
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $grant = ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        $this->assertTrue(app(PackageAccessService::class)->canAccessVideo($member->fresh(), $video));

        $this->actingAs($admin)->delete(route('admin.manualAccess.destroy', $grant));

        $this->assertFalse($grant->fresh()->is_active);
        $this->assertTrue(app(PackageAccessService::class)->canAccessVideo($member->fresh(), $video));
    }

    public function test_paid_video_purchase_survives_manual_video_grant_revoke(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $video = Video::factory()->create([
            'is_free' => false,
            'is_package_only' => false,
            'price' => 250000,
            'source_video_path' => 'videos/paid-video-revoke.mp4',
        ]);
        $fullPath = public_path('uploads/videos/paid-video-revoke.mp4');
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0777, true);
        }
        file_put_contents($fullPath, 'test');

        $order = Order::factory()->create(['user_id' => $member->id, 'status' => 'paid']);
        OrderItem::create([
            'order_id' => $order->id,
            'video_id' => $video->id,
            'title' => $video->title,
            'quantity' => 1,
            'price' => 250000,
            'image' => '',
        ]);
        Payment::factory()->create([
            'user_id' => $member->id,
            'order_id' => $order->id,
            'amount' => 250000,
            'status' => 'paid',
        ]);

        $grant = ManualAccessGrant::create([
            'user_id' => $member->id,
            'video_id' => $video->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        $this->assertTrue(app(VideoPlaybackService::class)->isPlayable(
            app(VideoPlaybackService::class)->resolve($video->fresh(), $member)
        ));

        $this->actingAs($admin)->delete(route('admin.manualAccess.destroy', $grant));

        $this->assertFalse($grant->fresh()->is_active);
        $this->assertTrue(app(VideoPlaybackService::class)->isPlayable(
            app(VideoPlaybackService::class)->resolve($video->fresh(), $member->fresh())
        ));
    }

    // ─── Deleting a user cleans up access ────────────────────────

    public function test_deleting_member_deactivates_grants_and_subscriptions(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();

        ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        Subscription::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'source' => 'payment',
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
        ]);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $member));

        $this->assertSoftDeleted('users', ['id' => $member->id]);
        $this->assertDatabaseHas('manual_access_grants', [
            'user_id' => $member->id,
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $member->id,
            'status' => 'canceled',
        ]);
    }

    public function test_deleting_member_preserves_payment_and_order_history(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();
        $package = Package::factory()->create();

        $order = Order::factory()->create([
            'user_id' => $member->id,
            'status' => 'paid',
            'final_total' => 1200000,
        ]);
        $payment = Payment::factory()->create([
            'user_id' => $member->id,
            'order_id' => $order->id,
            'amount' => 1200000,
            'status' => 'paid',
        ]);

        Subscription::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'source' => 'payment',
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
        ]);

        $activeGrant = ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $admin->id,
            'starts_at' => now(),
            'ends_at' => now()->addDays(10),
            'is_active' => true,
        ]);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $member));

        $this->assertSoftDeleted('users', ['id' => $member->id]);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'paid']);
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid']);
        $this->assertEquals('1200000.00', $payment->fresh()->amount);
        $this->assertDatabaseHas('subscriptions', ['user_id' => $member->id, 'status' => 'canceled']);
        $this->assertDatabaseHas('manual_access_grants', ['id' => $activeGrant->id, 'is_active' => false]);
    }
}
