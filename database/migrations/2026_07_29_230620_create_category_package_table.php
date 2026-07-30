<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_package', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained('video_categories')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();

            $table->primary(['category_id', 'package_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_package');
    }
};
