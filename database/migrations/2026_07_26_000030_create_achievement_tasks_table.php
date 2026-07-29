<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievement_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type');
            $table->integer('target')->default(1);
            $table->integer('points')->default(0);
            $table->decimal('completion_percentage_required', 5, 2)->default(80);
            $table->boolean('is_repeatable')->default(false);
            $table->integer('repeat_limit')->nullable();
            $table->integer('cooldown_days')->default(0);
            $table->boolean('requires_evidence')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievement_tasks');
    }
};
