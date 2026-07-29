<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
            $table->softDeletes();

            $table->index('video_id');
            $table->index('user_id');
            $table->index('created_at');
        });

        Schema::table('videos', function (Blueprint $table) {
            $table->boolean('comments_enabled')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_comments');

        if (Schema::hasColumn('videos', 'comments_enabled')) {
            Schema::table('videos', function (Blueprint $table) {
                $table->dropColumn('comments_enabled');
            });
        }
    }
};
