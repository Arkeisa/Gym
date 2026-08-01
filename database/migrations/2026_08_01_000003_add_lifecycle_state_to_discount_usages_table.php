<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discount_usages', function (Blueprint $table) {
            $table->string('status')->default('reserved')->after('discount_amount');
            $table->timestamp('reserved_at')->nullable()->after('status');
            $table->timestamp('consumed_at')->nullable()->after('reserved_at');
            $table->timestamp('released_at')->nullable()->after('consumed_at');
            $table->timestamp('expires_at')->nullable()->after('released_at');

            $table->index(['discount_id', 'status']);
        });

        DB::table('discount_usages')->where('status', 'reserved')->whereNull('consumed_at')->update([
            'status' => 'consumed',
            'consumed_at' => now(),
            'reserved_at' => now(),
            'expires_at' => null,
        ]);
    }

    public function down(): void
    {
        Schema::table('discount_usages', function (Blueprint $table) {
            $table->dropIndex(['discount_id', 'status']);
            $table->dropColumn(['status', 'reserved_at', 'consumed_at', 'released_at', 'expires_at']);
        });
    }
};
