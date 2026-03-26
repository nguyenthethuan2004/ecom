<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $from = request('from', now()->startOfMonth()->toDateString());
        $to   = request('to', now()->toDateString());
        $period = request('chart_period', 'day'); // day | quarter | year
        $year = (int) request('year', now()->year);

        $revenue = Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', OrderStatus::COMPLETED->value)
            ->sum('total');

        $cogs = OrderItem::whereHas('order', fn($q) => $q
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', OrderStatus::COMPLETED->value)
        )->sum(DB::raw('cost_price * quantity'));

        $taxCollected = OrderItem::whereHas('order', fn($q) => $q
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', OrderStatus::COMPLETED->value)
        )->sum('tax_amount');

        $shippingRevenue = Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', OrderStatus::COMPLETED->value)
            ->sum('shipping_fee');

        $grossProfit  = $revenue - $cogs;
        $netProfit    = $grossProfit - $taxCollected;
        $totalOrders  = Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])->count();
        $cancelledOrders = Order::whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', OrderStatus::CANCELLED->value)
            ->count();

        $dailyRevenue = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as orders')
            )
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', OrderStatus::COMPLETED->value)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween(DB::raw('DATE(orders.created_at)'), [$from, $to])
            ->where('orders.status', OrderStatus::COMPLETED->value)
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.price * order_items.quantity) as revenue')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        $topCustomers = Order::with('user')
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', OrderStatus::COMPLETED->value)
            ->select('user_id', DB::raw('SUM(total) as total_spent'), DB::raw('COUNT(*) as order_count'))
            ->groupBy('user_id')
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();

        // Doanh thu theo quý (năm đã chọn)
        $quarterlyRevenue = collect();
        if ($period === 'quarter') {
            $quarterlyRevenue = Order::select(
                    DB::raw('QUARTER(created_at) as quarter'),
                    DB::raw('SUM(total) as revenue'),
                    DB::raw('COUNT(*) as orders')
                )
                ->whereYear('created_at', $year)
                ->where('status', OrderStatus::COMPLETED->value)
                ->groupBy('quarter')
                ->orderBy('quarter')
                ->get()
                ->keyBy('quarter');
            // Đảm bảo Q1–Q4 luôn có (fill 0 nếu thiếu)
            for ($q = 1; $q <= 4; $q++) {
                if (! $quarterlyRevenue->has($q)) {
                    $quarterlyRevenue->put($q, (object) ['quarter' => $q, 'revenue' => 0, 'orders' => 0]);
                }
            }
            $quarterlyRevenue = $quarterlyRevenue->sortKeys()->values();
        }

        // Doanh thu theo năm (5 năm gần nhất)
        $yearlyRevenue = collect();
        if ($period === 'year') {
            $startYear = now()->year - 4;
            $yearlyRevenue = Order::select(
                    DB::raw('YEAR(created_at) as year'),
                    DB::raw('SUM(total) as revenue'),
                    DB::raw('COUNT(*) as orders')
                )
                ->whereYear('created_at', '>=', $startYear)
                ->where('status', OrderStatus::COMPLETED->value)
                ->groupBy('year')
                ->orderBy('year')
                ->get();
        }

        $availableYears = range(now()->year, max(now()->year - 10, 2020), -1);

        return view('admin.reports.index', compact(
            'from', 'to', 'period', 'year',
            'revenue', 'cogs', 'grossProfit', 'netProfit',
            'taxCollected', 'shippingRevenue',
            'totalOrders', 'cancelledOrders',
            'dailyRevenue', 'quarterlyRevenue', 'yearlyRevenue',
            'topProducts', 'topCustomers',
            'availableYears'
        ));
    }
}
