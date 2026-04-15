<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * MySQL: cột orders.status là ENUM — cần thêm awaiting_payment trước khi UPDATE dữ liệu.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status` ENUM(
            'pending',
            'awaiting_payment',
            'confirmed',
            'processing',
            'shipping',
            'delivered',
            'completed',
            'cancelled',
            'return_requested',
            'returned',
            'refunded'
        ) NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::table('orders')->where('status', 'awaiting_payment')->update(['status' => 'pending']);

        DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status` ENUM(
            'pending',
            'confirmed',
            'processing',
            'shipping',
            'delivered',
            'completed',
            'cancelled',
            'return_requested',
            'returned',
            'refunded'
        ) NOT NULL DEFAULT 'pending'");
    }
};
