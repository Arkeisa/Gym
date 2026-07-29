<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_video', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained('video_categories')->cascadeOnDelete();
            $table->foreignId('video_id')->constrained()->cascadeOnDelete();
            $table->integer('sort_order')->default(0);

            $table->primary(['category_id', 'video_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_video');
    }
};
