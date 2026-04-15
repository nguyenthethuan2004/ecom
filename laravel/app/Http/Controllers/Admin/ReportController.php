<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\FinancialPeriodInput;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $from = request('from', now()->startOfMonth()->toDateString());
        $to = request('to', now()->toDateString());
        $period = request('chart_period', 'day');
        $year = (int) request('year', now()->year);

        $paymentMethod = request('payment_method', 'all');
        if (! in_array($paymentMethod, ['all', 'vnpay', 'momo', 'cod', 'sepay'], true)) {
            $paymentMethod = 'all';
        }

        $completedBase = fn ($q) => $q
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', OrderStatus::COMPLETED->value)
            ->when($paymentMethod !== 'all', fn ($q2) => $q2->where('payment_method', $paymentMethod));

        $anyStatusBase = fn ($q) => $q
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->when($paymentMethod !== 'all', fn ($q2) => $q2->where('payment_method', $paymentMethod));

        $revenue = (float) Order::query()->where($completedBase)->sum(DB::raw('total - tax_amount'));

        $totalRevenue = (float) Order::query()->where($completedBase)->sum('total');

        $subtotalRevenue = (float) Order::query()->where($completedBase)->sum('subtotal');

        $discountAmount = (float) Order::query()->where($completedBase)->sum('discount_amount');

        $cogs = (float) OrderItem::query()->whereHas('order', $completedBase)->sum(DB::raw('cost_price * quantity'));

        $vatOutput = (float) OrderItem::query()->whereHas('order', $completedBase)->sum('tax_amount');

        $taxCollected = $vatOutput;

        $shippingRevenue = (float) Order::query()->where($completedBase)->sum('shipping_fee');

        $grossProfit = $revenue - $cogs;

        $financialInput = FinancialPeriodInput::forPeriod($from, $to, $paymentMethod);
        $vatInput = (float) ($financialInput?->input_vat_amount ?? 0);
        $sellingExpenseAmount = (float) ($financialInput?->selling_expense_amount ?? 0);
        $adminExpenseAmount = (float) ($financialInput?->admin_expense_amount ?? 0);

        $vatPayable = max(0, $vatOutput - $vatInput);

        $expenseTotal = $sellingExpenseAmount + $adminExpenseAmount;

        $netProfit = $grossProfit - $vatPayable - $sellingExpenseAmount - $adminExpenseAmount;

        $totalOrders = (int) Order::query()->where($anyStatusBase)->count();

        $cancelledOrders = (int) Order::query()
            ->where($anyStatusBase)
            ->where('status', OrderStatus::CANCELLED->value)
            ->count();

        $dailyRevenue = Order::query()
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total - tax_amount) as revenue'),
                DB::raw('COUNT(*) as orders'),
            )
            ->where($completedBase)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween(DB::raw('DATE(orders.created_at)'), [$from, $to])
            ->where('orders.status', OrderStatus::COMPLETED->value)
            ->when($paymentMethod !== 'all', fn ($q) => $q->where('orders.payment_method', $paymentMethod))
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.price * order_items.quantity) as revenue')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        $topCustomers = Order::query()
            ->with('user')
            ->select('user_id', DB::raw('SUM(total) as total_spent'), DB::raw('COUNT(*) as order_count'))
            ->where($completedBase)
            ->groupBy('user_id')
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();

        $quarterlyRevenue = collect();
        if ($period === 'quarter') {
            $quarterlyRevenue = Order::query()
                ->select(
                    DB::raw('QUARTER(created_at) as quarter'),
                    DB::raw('SUM(total - tax_amount) as revenue'),
                    DB::raw('COUNT(*) as orders'),
                )
                ->whereYear('created_at', $year)
                ->where('status', OrderStatus::COMPLETED->value)
                ->when($paymentMethod !== 'all', fn ($q) => $q->where('payment_method', $paymentMethod))
                ->groupBy('quarter')
                ->orderBy('quarter')
                ->get()
                ->keyBy('quarter');

            for ($q = 1; $q <= 4; $q++) {
                if (! $quarterlyRevenue->has($q)) {
                    $quarterlyRevenue->put($q, (object) ['quarter' => $q, 'revenue' => 0, 'orders' => 0]);
                }
            }
            $quarterlyRevenue = $quarterlyRevenue->sortKeys()->values();
        }

        $yearlyRevenue = collect();
        if ($period === 'year') {
            $startYear = now()->year - 4;
            $yearlyRevenue = Order::query()
                ->select(
                    DB::raw('YEAR(created_at) as year'),
                    DB::raw('SUM(total - tax_amount) as revenue'),
                    DB::raw('COUNT(*) as orders'),
                )
                ->whereYear('created_at', '>=', $startYear)
                ->where('status', OrderStatus::COMPLETED->value)
                ->when($paymentMethod !== 'all', fn ($q) => $q->where('payment_method', $paymentMethod))
                ->groupBy('year')
                ->orderBy('year')
                ->get();
        }

        $availableYears = range(now()->year, max(now()->year - 10, 2020), -1);

        return view('admin.reports.index', compact(
            'from',
            'to',
            'period',
            'year',
            'paymentMethod',
            'revenue',
            'cogs',
            'grossProfit',
            'netProfit',
            'taxCollected',
            'shippingRevenue',
            'totalOrders',
            'cancelledOrders',
            'dailyRevenue',
            'quarterlyRevenue',
            'yearlyRevenue',
            'topProducts',
            'topCustomers',
            'availableYears',
            'financialInput',
            'subtotalRevenue',
            'discountAmount',
            'vatOutput',
            'vatInput',
            'vatPayable',
            'totalRevenue',
            'sellingExpenseAmount',
            'adminExpenseAmount',
        ));
    }
}
