<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default('active')->after('email');
            $table->timestamp('email_verified_at')->nullable()->after('status');
            $table->timestamp('blocked_at')->nullable()->after('email_verified_at');
            $table->text('blocked_reason')->nullable()->after('blocked_at');
            $table->timestamp('last_login_at')->nullable()->after('blocked_reason');
            $table->string('timezone')->nullable()->default('UTC')->after('last_login_at');
            $table->string('locale')->nullable()->default('en')->after('timezone');
            $table->softDeletes();
            $table->timestamp('profile_completed_at')->nullable()->after('locale');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'status',
                'email_verified_at',
                'blocked_at',
                'blocked_reason',
                'last_login_at',
                'timezone',
                'locale',
                'profile_completed_at',
            ]);
        });
    }
};
