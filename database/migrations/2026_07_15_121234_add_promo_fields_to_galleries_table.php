<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->string('title')->nullable()->after('details');
            $table->string('subtitle')->nullable()->after('title');
            $table->string('gradient')->nullable()->default('from-amber-500 to-orange-500')->after('subtitle');
            $table->string('link')->nullable()->after('gradient');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['title', 'subtitle', 'gradient', 'link']);
        });
    }
};
