<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_task_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('achievement_task_id')->constrained()->cascadeOnDelete();
            $table->integer('current_progress')->default(0);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->integer('completion_count')->default(0);
            $table->timestamp('last_completed_at')->nullable();
            $table->string('evidence_path')->nullable();
            $table->string('evidence_status')->default('none');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'achievement_task_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_task_progress');
    }
};
