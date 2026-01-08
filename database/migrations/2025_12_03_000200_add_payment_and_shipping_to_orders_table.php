<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_cost', 12, 2)->default(0)->after('total_price');
            $table->decimal('grand_total', 12, 2)->default(0)->after('shipping_cost');
            $table->string('shipping_service')->nullable()->after('grand_total');
            $table->string('shipping_etd')->nullable()->after('shipping_service');
            $table->string('payment_status')->default('unpaid')->after('status');
            $table->string('payment_method')->nullable()->after('payment_status');
            $table->string('midtrans_order_id')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_cost',
                'grand_total',
                'shipping_service',
                'shipping_etd',
                'payment_status',
                'payment_method',
                'midtrans_order_id',
            ]);
        });
    }
};
