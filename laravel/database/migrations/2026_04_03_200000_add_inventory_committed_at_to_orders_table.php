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
            $table->timestamp('inventory_committed_at')->nullable()->after('status');
        });

        // Đơn cũ đã trừ kho lúc đặt (logic trước đây); đánh dấu để không trừ trùng khi IPN chạy lại.
        DB::table('orders')->whereNull('inventory_committed_at')->update([
            'inventory_committed_at' => DB::raw('COALESCE(updated_at, created_at)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('inventory_committed_at');
        });
    }
};
