<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_period_inputs', function (Blueprint $table) {
            $table->id();

            $table->date('from_date');
            $table->date('to_date');

            // all | vnpay | momo | cod
            $table->string('payment_method', 10)->default('all');

            $table->decimal('input_vat_amount', 12, 2)->default(0);
            $table->decimal('selling_expense_amount', 12, 2)->default(0);
            $table->decimal('admin_expense_amount', 12, 2)->default(0);

            $table->timestamps();

            $table->unique(['from_date', 'to_date', 'payment_method'], 'fin_period_inputs_unique');
            $table->index(['from_date', 'to_date', 'payment_method'], 'fin_period_inputs_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_period_inputs');
    }
};
