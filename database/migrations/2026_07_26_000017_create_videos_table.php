<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->string('trainer_name')->nullable();
            $table->string('difficulty')->nullable();
            $table->string('goal')->nullable();
            $table->string('equipment')->nullable();
            $table->integer('duration_seconds')->default(0);
            $table->string('thumbnail_path')->nullable();
            $table->string('preview_video_path')->nullable();
            $table->string('source_video_path')->nullable();
            $table->string('hls_master_path')->nullable();
            $table->string('processing_status')->default('pending');
            $table->string('publication_status')->default('draft');
            $table->boolean('is_free_preview')->default(false);
            $table->decimal('minimum_completion_percentage', 5, 2)->default(80);
            $table->integer('minimum_watch_seconds')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->integer('sort_order')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tenant_id', 'publication_status']);
            $table->index('slug');
            $table->index('published_at');
            $table->index('is_free_preview');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
