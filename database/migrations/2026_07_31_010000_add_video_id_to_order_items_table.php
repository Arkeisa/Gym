<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('video_id')->nullable()->constrained('videos')->nullOnDelete()->after('package_id');
            $table->index('video_id');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['video_id']);
            $table->dropIndex(['video_id']);
            $table->dropColumn('video_id');
        });
    }
};
