<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE orders MODIFY payment_method ENUM('vnpay', 'momo', 'cod', 'sepay') NOT NULL DEFAULT 'cod'");
        DB::statement("ALTER TABLE payments MODIFY method ENUM('vnpay', 'momo', 'cod', 'sepay') NOT NULL");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("UPDATE orders SET payment_method = 'cod' WHERE payment_method = 'sepay'");
        DB::statement("ALTER TABLE orders MODIFY payment_method ENUM('vnpay', 'momo', 'cod') NOT NULL DEFAULT 'cod'");
        DB::statement("UPDATE payments SET method = 'cod' WHERE method = 'sepay'");
        DB::statement("ALTER TABLE payments MODIFY method ENUM('vnpay', 'momo', 'cod') NOT NULL");
    }
};
