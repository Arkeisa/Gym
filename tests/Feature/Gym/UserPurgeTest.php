<?php

namespace Tests\Feature\Gym;

use App\Exceptions\UserDeletionIncompleteException;
use App\Models\Discount;
use App\Models\DiscountUsage;
use App\Models\ManualAccessGrant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Video;
use App\Models\VideoComment;
use App\Models\WatchHistory;
use App\Services\MediaDeletionService;
use App\Services\UserDeletionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class UserPurgeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        (new \Database\Seeders\RoleSeeder)->run();
    }

    private function createSuperAdmin(string $email = 'root@test.com'): User
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('super-admin');

        return $user;
    }

    private function createAdmin(string $email = 'admin@test.com'): User
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('admin');

        return $user;
    }

    private function createMember(string $email = 'member@test.com'): User
    {
        $user = User::factory()->create(['email' => $email]);
        $user->assignRole('member');

        return $user;
    }

    private static int $scenarioSequence = 0;

    /**
     * Shared content that must survive any User deletion.
     */
    private function createSharedContent(): array
    {
        $suffix = Str::random(6);
        $package = Package::factory()->create(['name' => 'پکیج نگه‌دارنده', 'slug' => 'pkg-keep-' . $suffix]);
        $video = Video::create([
            'title' => 'ویدیو نگه‌دارنده',
            'slug' => 'video-keep-' . $suffix,
            'description' => 'shared',
            'publication_status' => 'published',
            'processing_status' => 'completed',
            'duration_seconds' => 300,
        ]);

        return [$package, $video];
    }

    /**
     * Create a target member with representative User-owned records and an
     * untouched control member with its own records.
     */
    private function createDeletionScenario(): array
    {
        self::$scenarioSequence++;
        $seq = self::$scenarioSequence;

        [$package, $video] = $this->createSharedContent();
        $superAdmin = $this->createSuperAdmin("root{$seq}@test.com");

        $target = $this->createMember("victim{$seq}@test.com");

        $target->profile()->create([
            'phone' => '09120000001',
            'starting_weight' => 80,
            'current_weight' => 78,
            'profile_photo_path' => 'profile-photos/photo-victim-123.jpg',
        ]);

        // manual package + video grants
        ManualAccessGrant::create([
            'user_id' => $target->id,
            'package_id' => $package->id,
            'granted_by' => $superAdmin->id,
            'starts_at' => now(),
            'is_active' => true,
            'is_lifetime' => true,
        ]);
        ManualAccessGrant::create([
            'user_id' => $target->id,
            'video_id' => $video->id,
            'granted_by' => $superAdmin->id,
            'starts_at' => now(),
            'is_active' => true,
            'is_lifetime' => true,
        ]);

        // subscription
        Subscription::create([
            'user_id' => $target->id,
            'package_id' => $package->id,
            'source' => 'manual',
            'status' => Subscription::STATUS_ACTIVE,
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
        ]);

        // order + owned order items + payment
        $order = Order::create([
            'user_id' => $target->id,
            'name' => 'قربانی',
            'email' => $target->email,
            'phone' => '09120000001',
            'address' => 'تهران',
            'status' => 'delivered',
            'subtotal' => 100000,
            'discount_amount' => 0,
            'delivery_cost' => 0,
            'final_total' => 100000,
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'title' => 'پکیج طلایی',
            'quantity' => 1,
            'price' => 100000,
            'image' => 'items/x.jpg',
        ]);
        Payment::create([
            'order_id' => $order->id,
            'user_id' => $target->id,
            'provider' => 'manual',
            'amount' => 100000,
            'currency' => 'IRR',
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        // discount usage
        $discount = Discount::create([
            'code' => 'KEEP' . Str::upper(Str::random(6)),
            'description' => 'shared discount',
            'percentage' => 10,
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'is_active' => true,
        ]);
        DiscountUsage::create([
            'discount_id' => $discount->id,
            'user_id' => $target->id,
            'order_id' => $order->id,
            'discount_amount' => 10000,
            'status' => DiscountUsage::STATUS_CONSUMED,
        ]);

        // watch history (with completion) + favorite + comment
        WatchHistory::create([
            'user_id' => $target->id,
            'video_id' => $video->id,
            'last_position_seconds' => 120,
            'total_watched_seconds' => 200,
            'highest_watched_percentage' => 66,
            'completed_at' => now(),
            'playback_count' => 1,
        ]);
        DB::table('user_favorite_videos')->insert([
            'user_id' => $target->id,
            'video_id' => $video->id,
            'created_at' => now(),
        ]);
        VideoComment::create([
            'user_id' => $target->id,
            'video_id' => $video->id,
            'body' => 'عالی بود',
        ]);

        // sessions/tokens + notification + password reset
        $target->createToken('web-test-token');
        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\Test',
            'notifiable_type' => User::class,
            'notifiable_id' => $target->id,
            'data' => '{"message":"test"}',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('password_resets')->insert([
            'email' => $target->email,
            'token' => Str::random(60),
            'created_at' => now(),
        ]);

        // control member with its own records
        $other = $this->createMember("bystander{$seq}@test.com");
        $otherOrder = Order::create([
            'user_id' => $other->id,
            'name' => 'سالم',
            'email' => $other->email,
            'phone' => '09120000002',
            'address' => 'اصفهان',
            'status' => 'delivered',
            'subtotal' => 50000,
            'discount_amount' => 0,
            'delivery_cost' => 0,
            'final_total' => 50000,
        ]);
        OrderItem::create([
            'order_id' => $otherOrder->id,
            'title' => 'پکیج نقره‌ای',
            'quantity' => 1,
            'price' => 50000,
            'image' => 'items/y.jpg',
        ]);
        WatchHistory::create([
            'user_id' => $other->id,
            'video_id' => $video->id,
            'last_position_seconds' => 5,
            'total_watched_seconds' => 5,
            'playback_count' => 1,
        ]);

        return compact('superAdmin', 'target', 'other', 'package', 'video', 'discount', 'order');
    }

    private function purgeUrl(User $user): string
    {
        return route('admin.users.purge', $user);
    }

    public function test_super_admin_can_permanently_delete_a_normal_user(): void
    {
        $scenario = $this->createDeletionScenario();

        $response = $this->actingAs($scenario['superAdmin'])
            ->from(route('admin.subscriptions.index', ['tab' => 'users']))
            ->delete($this->purgeUrl($scenario['target']), [
                'confirmation_email' => $scenario['target']->email,
            ]);

        $response->assertRedirect(route('admin.subscriptions.index', ['tab' => 'users']));
        $response->assertSessionHas('success', 'کاربر و تمام اطلاعات وابسته به او با موفقیت حذف شد.');
        $this->assertNull(User::find($scenario['target']->id));
    }

    public function test_user_row_is_physically_removed_not_soft_deleted(): void
    {
        $scenario = $this->createDeletionScenario();

        $this->actingAs($scenario['superAdmin'])->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ]);

        $this->assertNull(User::find($scenario['target']->id));
        $this->assertFalse(DB::table('users')->where('id', $scenario['target']->id)->exists());
    }

    public function test_profile_and_all_owned_rows_are_removed(): void
    {
        $scenario = $this->createDeletionScenario();
        $id = $scenario['target']->id;

        $this->actingAs($scenario['superAdmin'])->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ]);

        $this->assertSame(0, DB::table('user_profiles')->where('user_id', $id)->count());
        $this->assertSame(0, DB::table('manual_access_grants')->where('user_id', $id)->count());
        $this->assertSame(0, DB::table('subscriptions')->where('user_id', $id)->count());
        $this->assertSame(0, DB::table('watch_histories')->where('user_id', $id)->count());
        $this->assertSame(0, DB::table('user_favorite_videos')->where('user_id', $id)->count());
        $this->assertSame(0, DB::table('video_comments')->where('user_id', $id)->count());
        $this->assertSame(0, DB::table('discount_usages')->where('user_id', $id)->count());
        $this->assertSame(0, DB::table('user_role')->where('user_id', $id)->count());
    }

    public function test_orders_order_items_and_payments_are_removed(): void
    {
        $scenario = $this->createDeletionScenario();
        $id = $scenario['target']->id;

        $this->actingAs($scenario['superAdmin'])->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ]);

        $this->assertSame(0, DB::table('orders')->where('user_id', $id)->count());
        $this->assertSame(0, DB::table('order_items')->where('order_id', $scenario['order']->id)->count());
        $this->assertSame(0, DB::table('payments')->where('user_id', $id)->count());
    }

    public function test_sessions_tokens_notifications_and_password_resets_are_removed(): void
    {
        $scenario = $this->createDeletionScenario();
        $id = $scenario['target']->id;

        $this->actingAs($scenario['superAdmin'])->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ]);

        $this->assertSame(0, DB::table('personal_access_tokens')
            ->where('tokenable_type', User::class)
            ->where('tokenable_id', $id)->count());
        $this->assertSame(0, DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $id)->count());
        $this->assertSame(0, DB::table('password_resets')->where('email', $scenario['target']->email)->count());
    }

    public function test_owned_file_is_deleted_after_commit_and_metadata_removed(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile-photos/photo-victim-123.jpg', 'binary');

        $scenario = $this->createDeletionScenario();

        $this->actingAs($scenario['superAdmin'])->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ]);

        $this->assertSame(0, DB::table('user_profiles')
            ->where('user_id', $scenario['target']->id)
            ->whereNotNull('profile_photo_path')->count());
        $this->assertTrue(Storage::disk('public')->missing('profile-photos/photo-victim-123.jpg'));
    }

    public function test_shared_content_and_other_user_remain_unchanged(): void
    {
        $scenario = $this->createDeletionScenario();

        $this->actingAs($scenario['superAdmin'])->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ]);

        $this->assertNotNull(Package::find($scenario['package']->id));
        $this->assertNotNull(Video::find($scenario['video']->id));
        $this->assertNotNull(Discount::find($scenario['discount']->id));

        $other = $scenario['other'];
        $this->assertNotNull(User::find($other->id));
        $this->assertSame(1, DB::table('orders')->where('user_id', $other->id)->count());
        $this->assertSame(1, DB::table('watch_histories')->where('user_id', $other->id)->count());
        $this->assertSame(0, DB::table('subscriptions')->where('user_id', $scenario['target']->id)->count());
        $this->assertSame(0, DB::table('subscriptions')->where('user_id', $other->id)->count());
    }

    public function test_deleting_user_a_cannot_delete_user_b(): void
    {
        $scenario = $this->createDeletionScenario();

        $this->actingAs($scenario['superAdmin'])->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ]);

        $this->assertNull(User::find($scenario['target']->id));
        $this->assertNotNull(User::find($scenario['other']->id));
        $this->assertSame(1, DB::table('orders')->where('user_id', $scenario['other']->id)->count());
    }

    public function test_confirmation_email_must_match_exactly(): void
    {
        $scenario = $this->createDeletionScenario();

        $response = $this->actingAs($scenario['superAdmin'])
            ->from(route('admin.subscriptions.index', ['tab' => 'users']))
            ->delete($this->purgeUrl($scenario['target']), [
                'confirmation_email' => 'wrong@example.com',
            ]);

        $response->assertSessionHas('error');
        $this->assertNotNull(User::find($scenario['target']->id));
        $this->assertSame(1, DB::table('user_profiles')->where('user_id', $scenario['target']->id)->count());
    }

    public function test_ordinary_member_cannot_call_the_route(): void
    {
        $scenario = $this->createDeletionScenario();

        $response = $this->actingAs($scenario['other'])
            ->delete($this->purgeUrl($scenario['target']), [
                'confirmation_email' => $scenario['target']->email,
            ]);

        $response->assertRedirect(route('member.dashboard'));
        $this->assertNotNull(User::find($scenario['target']->id));
    }

    public function test_guest_cannot_call_the_route(): void
    {
        $scenario = $this->createDeletionScenario();

        $this->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ])->assertRedirect(route('login'));

        $this->assertNotNull(User::find($scenario['target']->id));
    }

    public function test_csrf_protection_remains_active_on_the_route(): void
    {
        $route = Route::getRoutes()->getByName('admin.users.purge');
        $this->assertNotFalse($route);
        $this->assertContains('web', $route->middleware());

        $scenario = $this->createDeletionScenario();
        $response = $this->actingAs($scenario['superAdmin'])
            ->get(route('admin.subscriptions.index', ['tab' => 'users']));
        $response->assertOk();
        $html = $response->getContent();
        $this->assertStringContainsString('name="_token"', $html);
        $this->assertStringContainsString('حذف کامل کاربر', $html);
    }

    public function test_admin_cannot_delete_their_own_account(): void
    {
        $scenario = $this->createDeletionScenario();

        $response = $this->actingAs($scenario['superAdmin'])
            ->from(route('admin.subscriptions.index', ['tab' => 'users']))
            ->delete($this->purgeUrl($scenario['superAdmin']), [
                'confirmation_email' => $scenario['superAdmin']->email,
            ]);

        $response->assertSessionHas('error', 'نمی‌توانید حساب خودتان را حذف کنید.');
        $this->assertNotNull(User::find($scenario['superAdmin']->id));
    }

    public function test_admin_cannot_delete_another_admin_without_super_admin(): void
    {
        $admin = $this->createAdmin();
        $target = $this->createAdmin('target-admin@test.com');

        $response = $this->actingAs($admin)
            ->from(route('admin.subscriptions.index', ['tab' => 'users']))
            ->delete($this->purgeUrl($target), [
                'confirmation_email' => $target->email,
            ]);

        $response->assertSessionHas('error', 'فقط مدیر ارشد می‌تواند حساب‌های مدیریتی را حذف کند.');
        $this->assertNotNull(User::find($target->id));
    }

    public function test_last_super_admin_cannot_be_deleted(): void
    {
        $soleSuperAdmin = $this->createSuperAdmin('sole@test.com');

        $response = $this->actingAs($soleSuperAdmin)
            ->from(route('admin.subscriptions.index', ['tab' => 'users']))
            ->delete($this->purgeUrl($soleSuperAdmin), [
                'confirmation_email' => $soleSuperAdmin->email,
            ]);

        $response->assertSessionHas('error');
        $this->assertNotNull(User::find($soleSuperAdmin->id));
        $this->assertSame(1, DB::table('user_role')
            ->where('role_id', \App\Models\Role::where('slug', 'super-admin')->value('id'))->count());
    }

    public function test_database_failure_rolls_back_all_changes(): void
    {
        $scenario = $this->createDeletionScenario();
        $id = $scenario['target']->id;

        $failing = new class(app(MediaDeletionService::class)) extends UserDeletionService
        {
            protected function deleteOwnedRows(int $userId, string $email, ?User $actor = null): void
            {
                parent::deleteOwnedRows($userId, $email, $actor);
                throw new RuntimeException('simulated db failure');
            }
        };

        try {
            $failing->purge($scenario['target'], $scenario['superAdmin']);
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $e) {
            $this->assertSame('simulated db failure', $e->getMessage());
        }

        $this->assertNotNull(User::find($id));
        $this->assertSame(1, DB::table('user_profiles')->where('user_id', $id)->count());
        $this->assertSame(1, DB::table('subscriptions')->where('user_id', $id)->count());
        $this->assertSame(1, DB::table('orders')->where('user_id', $id)->count());
        $this->assertSame(2, DB::table('manual_access_grants')->where('user_id', $id)->count());
        $this->assertSame(1, DB::table('watch_histories')->where('user_id', $id)->count());
        $this->assertSame(1, DB::table('payments')->where('user_id', $id)->count());
    }

    public function test_repeated_request_does_not_affect_another_user(): void
    {
        $scenario = $this->createDeletionScenario();

        $this->actingAs($scenario['superAdmin'])->delete($this->purgeUrl($scenario['target']), [
            'confirmation_email' => $scenario['target']->email,
        ]);

        // second (stale) submission: target is gone -> not found, no side effects
        $this->actingAs($scenario['superAdmin'])
            ->delete($this->purgeUrl($scenario['target']), [
                'confirmation_email' => $scenario['target']->email,
            ])->assertNotFound();

        $this->assertFalse(DB::table('users')->where('id', $scenario['target']->id)->exists());
        $this->assertNotNull(User::find($scenario['other']->id));
        $this->assertSame(1, DB::table('orders')->where('user_id', $scenario['other']->id)->count());
    }

    public function test_success_message_appears_only_after_complete_deletion(): void
    {
        $scenario = $this->createDeletionScenario();

        $response = $this->actingAs($scenario['superAdmin'])
            ->from(route('admin.subscriptions.index', ['tab' => 'users']))
            ->delete($this->purgeUrl($scenario['target']), [
                'confirmation_email' => $scenario['target']->email,
            ]);

        $response->assertSessionHas('success', 'کاربر و تمام اطلاعات وابسته به او با موفقیت حذف شد.');
        $this->assertNull(User::find($scenario['target']->id));

        // failed attempt must not produce the success message
        $scenario2 = $this->createDeletionScenario();
        $response2 = $this->actingAs($scenario2['superAdmin'])
            ->from(route('admin.subscriptions.index', ['tab' => 'users']))
            ->delete($this->purgeUrl($scenario2['target']), [
                'confirmation_email' => 'nope@example.com',
            ]);

        $response2->assertSessionMissing('success');
        $response2->assertSessionHas('error');
        $this->assertNotNull(User::find($scenario2['target']->id));
    }

    public function test_page_renders_per_row_purge_triggers_with_exact_user_ids(): void
    {
        $scenario = $this->createDeletionScenario();

        $response = $this->actingAs($scenario['superAdmin'])
            ->get(route('admin.subscriptions.index', ['tab' => 'users']));

        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString(
            'openPurge(' . $scenario['target']->id . ',',
            $html
        );
        $this->assertStringContainsString(
            'openPurge(' . $scenario['other']->id . ',',
            $html
        );
        $this->assertStringContainsString('حذف کامل کاربر', $html);
        $this->assertStringContainsString('برای تأیید، ایمیل کاربر را وارد کنید.', $html);
        $this->assertStringContainsString('حذف دائمی کاربر', $html);
        $this->assertStringContainsString('این عملیات غیرقابل بازگشت است', $html);
    }

    public function test_grants_authored_by_the_deleted_user_are_repointed_not_lost(): void
    {
        [$package] = $this->createSharedContent();
        $grantor = $this->createSuperAdmin('grantor@test.com');
        $admin = $this->createSuperAdmin('acting-super@test.com');
        $member = $this->createMember('grant-holder@test.com');

        ManualAccessGrant::create([
            'user_id' => $member->id,
            'package_id' => $package->id,
            'granted_by' => $grantor->id,
            'starts_at' => now(),
            'is_active' => true,
            'is_lifetime' => true,
        ]);

        // another super-admin deletes the grantor admin
        $this->actingAs($admin)->delete($this->purgeUrl($grantor), [
            'confirmation_email' => $grantor->email,
        ]);

        $this->assertNull(User::find($grantor->id));
        $this->assertNotNull(User::find($member->id));
        $this->assertSame(1, DB::table('manual_access_grants')->where('user_id', $member->id)->count());
        $this->assertSame($admin->id, DB::table('manual_access_grants')->where('user_id', $member->id)->value('granted_by'));
        $this->assertSame(0, DB::table('manual_access_grants')->where('granted_by', $grantor->id)->count());
    }

    public function test_incomplete_deletion_blocks_when_grantor_cannot_be_repointed(): void
    {
        [$package] = $this->createSharedContent();
        $grantor = $this->createSuperAdmin('grantor-owner@test.com');
        $holder = $this->createMember('grant-holder@test.com');

        ManualAccessGrant::create([
            'user_id' => $holder->id,
            'package_id' => $package->id,
            'granted_by' => $grantor->id,
            'starts_at' => now(),
            'is_active' => true,
            'is_lifetime' => true,
        ]);

        // No actor supplied: the grant cannot be repointed (granted_by is NOT
        // NULL + RESTRICT), so the deletion must be blocked and rolled back.
        $this->expectException(UserDeletionIncompleteException::class);

        try {
            app(UserDeletionService::class)->purge($grantor, null);
        } finally {
            $this->assertNotNull(User::find($grantor->id));
            $this->assertSame(1, DB::table('manual_access_grants')->where('user_id', $holder->id)->count());
        }
    }
}
