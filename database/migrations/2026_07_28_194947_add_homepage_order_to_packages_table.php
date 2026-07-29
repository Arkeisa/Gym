<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHomepageOrderToPackagesTable extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->unsignedTinyInteger('homepage_order')->nullable()->after('featured');
            $table->index(['featured', 'is_active', 'homepage_order'], 'packages_featured_homepage_index');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropIndex('packages_featured_homepage_index');
            $table->dropColumn('homepage_order');
        });
    }
}
