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
            ->whereNull('phone')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('users')
                    ->whereColumn('users.id', 'user_profiles.user_id')
                    ->whereNotNull('users.phone');
            })
            ->update(['phone' => DB::raw('(SELECT phone FROM users WHERE users.id = user_profiles.user_id)')]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
        });

        DB::table('users')
            ->whereNull('phone')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('user_profiles')
                    ->whereColumn('user_profiles.user_id', 'users.id')
                    ->whereNotNull('user_profiles.phone');
            })
            ->update(['phone' => DB::raw('(SELECT phone FROM user_profiles WHERE user_profiles.user_id = users.id)')]);
    }
};
