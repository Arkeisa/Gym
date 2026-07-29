<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->string('discount_type')->default('percentage')->after('description');
            $table->decimal('fixed_amount', 12, 2)->nullable()->after('percentage');
            $table->integer('per_user_limit')->nullable()->after('max_uses');
            $table->decimal('max_discount_amount', 12, 2)->nullable()->after('per_user_limit');
            $table->foreignId('tenant_id')->nullable()->after('max_discount_amount')->constrained()->nullOnDelete();
            $table->foreignId('package_id')->nullable()->after('tenant_id')->constrained()->nullOnDelete();
        });

        Schema::create('discount_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('discount_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('discount_amount', 12, 2);
            $table->timestamps();

            $table->index(['discount_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('discount_usages');

        Schema::table('discounts', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['package_id']);
            $table->dropColumn([
                'discount_type', 'fixed_amount', 'per_user_limit',
                'max_discount_amount', 'tenant_id', 'package_id'
            ]);
        });
    }
};
