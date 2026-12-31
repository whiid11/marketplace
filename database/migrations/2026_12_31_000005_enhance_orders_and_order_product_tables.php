<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('order_number')->nullable()->unique()->after('id');
            $table->decimal('subtotal', 15, 2)->default(0)->after('user_id');
            $table->decimal('shipping_cost', 15, 2)->default(0)->after('subtotal');
            $table->decimal('discount_amount', 15, 2)->default(0)->after('shipping_cost');
            $table->string('voucher_code')->nullable()->after('discount_amount');
            $table->string('payment_method')->default('bank_transfer')->after('status');
            $table->string('payment_status')->default('unpaid')->after('payment_method');
            $table->timestamp('paid_at')->nullable()->after('payment_status');
            $table->string('recipient_name')->nullable()->after('paid_at');
            $table->string('recipient_phone', 30)->nullable()->after('recipient_name');
            $table->text('shipping_address')->nullable()->after('recipient_phone');
            $table->string('shipping_city', 100)->nullable()->after('shipping_address');
            $table->string('shipping_postal_code', 20)->nullable()->after('shipping_city');
            $table->string('shipping_method')->default('regular')->after('shipping_postal_code');
            $table->string('tracking_number')->nullable()->after('shipping_method');
            $table->text('notes')->nullable()->after('tracking_number');
            $table->string('stripe_session_id')->nullable()->after('notes');
            $table->timestamp('completed_at')->nullable()->after('stripe_session_id');
            $table->timestamp('cancelled_at')->nullable()->after('completed_at');
        });

        Schema::table('order_product', function (Blueprint $table) {
            $table->foreignId('store_id')->nullable()->after('product_id')->constrained('stores')->nullOnDelete();
            $table->string('product_name')->nullable()->after('store_id');
            $table->string('product_image')->nullable()->after('product_name');
            $table->decimal('unit_price', 15, 2)->default(0)->after('product_image');
            $table->decimal('subtotal', 15, 2)->default(0)->after('quantity');
            $table->string('item_status')->default('being_packed')->after('subtotal');
            $table->string('tracking_number')->nullable()->after('item_status');
        });
    }

    public function down(): void
    {
        Schema::table('order_product', function (Blueprint $table) {
            $table->dropForeign(['store_id']);
            $table->dropColumn([
                'store_id',
                'product_name',
                'product_image',
                'unit_price',
                'subtotal',
                'item_status',
                'tracking_number',
            ]);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'order_number',
                'subtotal',
                'shipping_cost',
                'discount_amount',
                'voucher_code',
                'payment_method',
                'payment_status',
                'paid_at',
                'recipient_name',
                'recipient_phone',
                'shipping_address',
                'shipping_city',
                'shipping_postal_code',
                'shipping_method',
                'tracking_number',
                'notes',
                'stripe_session_id',
                'completed_at',
                'cancelled_at',
            ]);
        });
    }
};
