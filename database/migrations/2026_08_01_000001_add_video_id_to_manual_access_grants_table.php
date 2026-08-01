<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manual_access_grants', function (Blueprint $table) {
            $table->foreignId('package_id')->nullable()->change();
            $table->foreignId('video_id')
                ->nullable()
                ->after('package_id')
                ->constrained('videos')
                ->cascadeOnDelete();
            $table->index('video_id');
        });
    }

    public function down(): void
    {
        $hasVideoOnlyGrants = DB::table('manual_access_grants')
            ->whereNull('package_id')
            ->exists();

        if ($hasVideoOnlyGrants) {
            throw new RuntimeException(
                'Rollback blocked: manual_access_grants contains rows without a package_id ' .
                '(video-only grants). Export/migrate these grants before rolling back this ' .
                'migration; reversing it now would destroy video grant data.'
            );
        }

        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('manual_access_grants', function (Blueprint $table) {
            $table->dropIndex(['video_id']);
            $table->dropConstrainedForeignId('video_id');
            $table->foreignId('package_id')->nullable(false)->change();
        });
    }
};
