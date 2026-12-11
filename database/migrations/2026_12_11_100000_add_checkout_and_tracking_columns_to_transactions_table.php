<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('order_code')->unique()->after('id');
            $table->text('shipping_address')->nullable()->after('customer_name');
            $table->string('payment_method')->default('Transfer Bank / QRIS')->after('shipping_address');
            $table->string('status')->default('dikemas')->after('total_profit');
            $table->string('estimated_arrival')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropUnique(['order_code']);
            $table->dropColumn([
                'order_code',
                'shipping_address',
                'payment_method',
                'status',
                'estimated_arrival',
            ]);
        });
    }
};
