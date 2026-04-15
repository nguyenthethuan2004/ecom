<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Đơn cổng thanh toán còn pending + payment chưa xong trước đây bị gán nhầm "Chờ xác nhận".
     */
    public function up(): void
    {
        $gatewayMethods = ['vnpay', 'momo', 'sepay'];

        DB::table('orders')
            ->where('status', 'pending')
            ->whereIn('payment_method', $gatewayMethods)
            ->whereExists(function ($q) {
                $q->selectRaw('1')
                    ->from('payments')
                    ->whereColumn('payments.order_id', 'orders.id')
                    ->where('payments.status', 'pending');
            })
            ->update(['status' => 'awaiting_payment']);
    }

    public function down(): void
    {
        DB::table('orders')
            ->where('status', 'awaiting_payment')
            ->update(['status' => 'pending']);
    }
};
