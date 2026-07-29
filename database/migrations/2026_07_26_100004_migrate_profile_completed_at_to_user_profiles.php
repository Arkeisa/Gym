<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('user_profiles')
            ->whereNull('profile_completed_at')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('users')
                    ->whereColumn('users.id', 'user_profiles.user_id')
                    ->whereNotNull('users.profile_completed_at');
            })
            ->update(['profile_completed_at' => DB::raw('(SELECT profile_completed_at FROM users WHERE users.id = user_profiles.user_id)')]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile_completed_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('profile_completed_at')->nullable()->after('locale');
        });

        DB::table('users')
            ->whereNull('profile_completed_at')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('user_profiles')
                    ->whereColumn('user_profiles.user_id', 'users.id')
                    ->whereNotNull('user_profiles.profile_completed_at');
            })
            ->update(['profile_completed_at' => DB::raw('(SELECT profile_completed_at FROM user_profiles WHERE user_profiles.user_id = users.id)')]);
    }
};
