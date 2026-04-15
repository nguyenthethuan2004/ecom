<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialPeriodInput;
use Illuminate\Http\Request;

class FinancialPeriodInputController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate([
            'from_date' => ['required', 'date', 'date_format:Y-m-d'],
            'to_date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:from_date'],
            'payment_method' => ['required', 'string', 'in:all,vnpay,momo,cod,sepay'],

            'input_vat_amount' => ['nullable', 'numeric', 'min:0'],
            'selling_expense_amount' => ['nullable', 'numeric', 'min:0'],
            'admin_expense_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $paymentMethod = $data['payment_method'];

        FinancialPeriodInput::query()->updateOrCreate(
            [
                'from_date' => $data['from_date'],
                'to_date' => $data['to_date'],
                'payment_method' => $paymentMethod,
            ],
            [
                'input_vat_amount' => (float) ($data['input_vat_amount'] ?? 0),
                'selling_expense_amount' => (float) ($data['selling_expense_amount'] ?? 0),
                'admin_expense_amount' => (float) ($data['admin_expense_amount'] ?? 0),
            ]
        );

        return redirect()->back()->with('success', 'Đã lưu VAT đầu vào & chi phí theo kỳ.');
    }
}
