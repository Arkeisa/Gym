<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->integer('quantity');
            $table->string('price');
            $table->string('original_price')->nullable();
            $table->integer('discount_percentage')->nullable();
            $table->string('image');
            $table->timestamps();
        });

        $ordersTable = DB::getSchemaBuilder();
        if (!$ordersTable->hasColumn('orders', 'user_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id');
                $table->decimal('subtotal', 12, 0)->nullable();
                $table->decimal('discount_amount', 12, 0)->nullable()->default(0);
                $table->decimal('delivery_cost', 12, 0)->nullable()->default(0);
                $table->decimal('final_total', 12, 0)->nullable();
                $table->string('discount_code', 50)->nullable();
            });
        }

        $existingOrders = DB::table('orders')->orderBy('created_at')->get();
        if ($existingOrders->isNotEmpty()) {
            $grouped = $existingOrders->groupBy(function ($item) {
                $ts = strtotime($item->created_at);
                return $item->email . '_' . $ts;
            });

            $grouped2 = $existingOrders->groupBy(function ($item) {
                return $item->email . '_' . $item->address . '_' . $item->name . '_' . $item->phone;
            });

            $bestGroup = $grouped->count() <= $grouped2->count() ? $grouped : $grouped2;
            if ($bestGroup->count() >= $existingOrders->count()) {
                $bestGroup = collect([$existingOrders->first()->created_at . '_' . $existingOrders->first()->email => $existingOrders]);
            }

            $legacyOrders = DB::table('orders')->get();
            $legacyOrders->each(function ($order) {
                DB::table('orders')->where('id', $order->id)->delete();
            });

            foreach ($bestGroup as $groupKey => $items) {
                $first = $items->first();
                $subtotal = 0;
                $finalTotal = 0;

                foreach ($items as $item) {
                    $origPrice = $item->original_price ?? $item->price;
                    $subtotal += $origPrice * $item->quantity;
                    $finalTotal += $item->price * $item->quantity;
                }

                $orderId = DB::table('orders')->insertGetId([
                    'user_id' => $first->user_id ?? null,
                    'name' => $first->name,
                    'email' => $first->email,
                    'phone' => $first->phone,
                    'address' => $first->address,
                    'status' => $first->status,
                    'subtotal' => $subtotal,
                    'discount_amount' => $subtotal - $finalTotal,
                    'delivery_cost' => 0,
                    'final_total' => $finalTotal,
                    'created_at' => $first->created_at,
                    'updated_at' => $first->updated_at,
                ]);

                foreach ($items as $item) {
                    DB::table('order_items')->insert([
                        'order_id' => $orderId,
                        'title' => $item->title,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'original_price' => $item->original_price,
                        'discount_percentage' => $item->discount_percentage,
                        'image' => $item->image,
                        'created_at' => $item->created_at,
                        'updated_at' => $item->updated_at,
                    ]);
                }
            }
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['title', 'quantity', 'price', 'original_price', 'discount_percentage', 'image']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');

        Schema::table('orders', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('price')->nullable();
            $table->string('original_price')->nullable();
            $table->integer('discount_percentage')->nullable();
            $table->string('image')->nullable();
            $table->dropColumn(['user_id', 'subtotal', 'discount_amount', 'delivery_cost', 'final_total', 'discount_code']);
        });
    }
};
