<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('discount_code_id')->nullable()->after('discount_code');
            $table->decimal('discount_percentage', 5, 2)->nullable()->after('discount_code_id');
            $table->foreign('discount_code_id')->references('id')->on('discounts')->nullOnDelete();
        });

        DB::table('orders')->whereNotNull('discount_code')->orderBy('id')->each(function ($order) {
            $code = strtoupper(trim((string) $order->discount_code));

            $discount = DB::table('discounts')->where('code', $code)->first();

            if ($discount) {
                DB::table('orders')->where('id', $order->id)->update([
                    'discount_code_id' => $discount->id,
                    'discount_percentage' => $discount->percentage,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['discount_code_id']);
            $table->dropColumn(['discount_code_id', 'discount_percentage']);
        });
    }
};
