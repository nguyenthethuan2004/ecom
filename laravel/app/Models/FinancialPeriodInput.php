<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialPeriodInput extends Model
{
    protected $table = 'financial_period_inputs';

    protected $fillable = [
        'from_date',
        'to_date',
        'payment_method',
        'input_vat_amount',
        'selling_expense_amount',
        'admin_expense_amount',
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
        'input_vat_amount' => 'decimal:2',
        'selling_expense_amount' => 'decimal:2',
        'admin_expense_amount' => 'decimal:2',
    ];

    public static function forPeriod(string $from, string $to, string $paymentMethod): ?self
    {
        $paymentMethod = in_array($paymentMethod, ['all', 'vnpay', 'momo', 'cod', 'sepay'], true)
            ? $paymentMethod
            : 'all';

        return static::query()
            ->whereDate('from_date', $from)
            ->whereDate('to_date', $to)
            ->where('payment_method', $paymentMethod)
            ->first();
    }
}
