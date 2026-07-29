<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('package_id')->nullable()->after('order_id')->constrained()->nullOnDelete();
            $table->string('package_name')->nullable()->after('title');
            $table->text('package_description')->nullable()->after('package_name');
            $table->decimal('package_price', 12, 2)->nullable()->after('package_description');
            $table->integer('package_duration_days')->nullable()->after('package_price');
            $table->json('package_benefits')->nullable()->after('package_duration_days');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['package_id']);
            $table->dropColumn([
                'package_id', 'package_name', 'package_description',
                'package_price', 'package_duration_days', 'package_benefits'
            ]);
        });
    }
};
