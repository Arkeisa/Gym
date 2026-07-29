<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('icon_path')->nullable();
            $table->string('scope')->default('global');
            $table->foreignId('package_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('points')->default(10);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();

            $table->index(['scope', 'is_active']);
            $table->index('package_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
