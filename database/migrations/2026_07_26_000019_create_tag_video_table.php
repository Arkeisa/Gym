<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tag_video', function (Blueprint $table) {
            $table->foreignId('tag_id')->constrained('video_tags')->cascadeOnDelete();
            $table->foreignId('video_id')->constrained()->cascadeOnDelete();

            $table->primary(['tag_id', 'video_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tag_video');
    }
};
