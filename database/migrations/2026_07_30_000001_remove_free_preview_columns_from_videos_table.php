<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropIndex(['is_free_preview']);
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn(['preview_video_path', 'is_free_preview', 'preview_duration_seconds']);
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->string('preview_video_path')->nullable()->after('thumbnail_path');
            $table->boolean('is_free_preview')->default(false)->after('publication_status');
            $table->unsignedInteger('preview_duration_seconds')->nullable()->after('preview_video_path');
            $table->index('is_free_preview');
        });
    }
};
