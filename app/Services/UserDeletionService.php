<?php

namespace App\Services;

use App\Exceptions\UserDeletionIncompleteException;
use App\Models\DiscountUsage;
use App\Models\ManualAccessGrant;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Video;
use App\Models\VideoComment;
use App\Models\WatchHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserDeletionService
{
    public function __construct(private MediaDeletionService $media)
    {
    }

    /**
     * Permanently remove the User and every User-owned record inside a single
     * transaction. Files owned by the User are removed only after the database
     * transaction has committed.
     *
     * @param  User|null  $actor  the Admin performing the deletion, used to
     *                            repoint access grants this User authored to
     *                            another grantor instead of losing them
     * @throws UserDeletionIncompleteException
     * @throws Throwable
     */
    public function purge(User $user, ?User $actor = null): void
    {
        $userId = $user->id;
        $email = $user->email;

        $filePaths = $this->collectOwnedFilePaths($user);

        try {
            DB::transaction(function () use ($user, $userId, $email, $actor) {
                $this->deleteOwnedRows($userId, $email, $actor);

                $user->forceDelete();

                $leftovers = $this->findLeftoverReferences($userId, $email);
                if ($leftovers !== []) {
                    throw new UserDeletionIncompleteException($leftovers);
                }
            });
        } catch (UserDeletionIncompleteException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('UserDeletionService: purge failed', ['user_id' => $userId, 'error' => $e->getMessage()]);
            throw $e;
        }

        $this->deleteOwnedFiles($filePaths);
    }

    /**
     * Collect validated file paths belonging exclusively to the target User,
     * before their database rows are removed.
     *
     * @return array<int, string>
     */
    private function collectOwnedFilePaths(User $user): array
    {
        $paths = [];

        $profilePhoto = $user->profile?->profile_photo_path;
        if (is_string($profilePhoto) && $profilePhoto !== '') {
            $paths[] = $profilePhoto;
        }

        return $paths;
    }

    /**
     * Delete every record owned by or exclusively attached to the target User.
     */
    protected function deleteOwnedRows(int $userId, string $email, ?User $actor = null): void
    {
        // Access grants owned by OTHER Users must survive. The target User may
        // appear as their grantor (granted_by is NOT NULL + RESTRICT) or
        // revoker (revoked_by is nullable). Repoint the grantor reference to
        // the acting Admin instead of deleting the grant or nulling the column.
        if (ManualAccessGrant::where('granted_by', $userId)->exists()) {
            if ($actor === null || $actor->id === $userId) {
                throw new UserDeletionIncompleteException(
                    ['manual_access_grants.granted_by (NOT NULL, RESTRICT)'],
                    'این کاربر به دیگران دسترسی اعطا کرده است؛ ابتدا آن دسترسی‌ها را منتقل کنید سپس دوباره تلاش کنید.'
                );
            }

            ManualAccessGrant::where('granted_by', $userId)->update(['granted_by' => $actor->id]);
        }

        ManualAccessGrant::where('revoked_by', $userId)->update(['revoked_by' => null]);

        // Shared content authored by this User keeps its row; only the
        // uploader reference is detached.
        Video::where('uploader_id', $userId)->update(['uploader_id' => null]);

        DB::table('user_role')->where('user_id', $userId)->delete();
        DB::table('user_favorite_videos')->where('user_id', $userId)->delete();

        ManualAccessGrant::where('user_id', $userId)->delete();
        Subscription::where('user_id', $userId)->delete();
        DiscountUsage::where('user_id', $userId)->delete();
        WatchHistory::where('user_id', $userId)->delete();

        // Orders are RESTRICT-guarded in MySQL: remove the User-owned orders
        // (and their owned order items) before the User row is removed.
        $orderIds = Order::where('user_id', $userId)->pluck('id');
        if ($orderIds->isNotEmpty()) {
            DB::table('order_items')->whereIn('order_id', $orderIds)->delete();
        }
        Order::where('user_id', $userId)->delete();

        Payment::where('user_id', $userId)->delete();

        // Soft-deletable personal records must be permanently removed.
        VideoComment::query()->where('user_id', $userId)->withTrashed()->forceDelete();

        // Polymorphic references have no DB-level foreign key.
        DB::table('personal_access_tokens')
            ->where('tokenable_type', User::class)
            ->where('tokenable_id', $userId)
            ->delete();

        DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $userId)
            ->delete();

        // Password-reset records reference the User only by email.
        DB::table('password_resets')->where('email', $email)->delete();

        UserProfile::where('user_id', $userId)->delete();
    }

    /**
     * Focused audit across every discovered User-reference table. Returns the
     * names of tables that still hold a reference to the deleted User.
     *
     * @return array<int, string>
     */
    private function findLeftoverReferences(int $userId, string $email): array
    {
        $leftovers = [];

        $checks = [
            'users' => DB::table('users')->where('id', $userId)->exists(),
            'user_profiles' => DB::table('user_profiles')->where('user_id', $userId)->exists(),
            'user_role' => DB::table('user_role')->where('user_id', $userId)->exists(),
            'user_favorite_videos' => DB::table('user_favorite_videos')->where('user_id', $userId)->exists(),
            'manual_access_grants' => DB::table('manual_access_grants')->where('user_id', $userId)->exists(),
            'manual_access_grants.granted_by' => DB::table('manual_access_grants')->where('granted_by', $userId)->exists(),
            'manual_access_grants.revoked_by' => DB::table('manual_access_grants')->where('revoked_by', $userId)->exists(),
            'subscriptions' => DB::table('subscriptions')->where('user_id', $userId)->exists(),
            'discount_usages' => DB::table('discount_usages')->where('user_id', $userId)->exists(),
            'watch_histories' => DB::table('watch_histories')->where('user_id', $userId)->exists(),
            'orders' => DB::table('orders')->where('user_id', $userId)->exists(),
            'payments' => DB::table('payments')->where('user_id', $userId)->exists(),
            'video_comments' => DB::table('video_comments')->where('user_id', $userId)->exists(),
            'personal_access_tokens' => DB::table('personal_access_tokens')
                ->where('tokenable_type', User::class)
                ->where('tokenable_id', $userId)
                ->exists(),
            'notifications' => DB::table('notifications')
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $userId)
                ->exists(),
            'password_resets' => DB::table('password_resets')->where('email', $email)->exists(),
            'videos.uploader_id' => DB::table('videos')->where('uploader_id', $userId)->exists(),
        ];

        foreach ($checks as $table => $exists) {
            if ($exists) {
                $leftovers[] = $table;
            }
        }

        return $leftovers;
    }

    /**
     * Remove files owned exclusively by the User after the database
     * transaction has committed. Filesystem failures are reported without
     * restoring the already-deleted User.
     *
     * @param array<int, string> $paths
     */
    private function deleteOwnedFiles(array $paths): void
    {
        foreach ($paths as $path) {
            try {
                $this->media->deletePublicFile($path);
            } catch (Throwable $e) {
                Log::warning('UserDeletionService: file cleanup failed', [
                    'path' => $path,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
