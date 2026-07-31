<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropIndex(['published_at']);
            $table->dropColumn(['published_at', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->timestamp('published_at')->nullable();
            $table->integer('sort_order')->default(0);
            $table->index('published_at');
        });
    }
};
