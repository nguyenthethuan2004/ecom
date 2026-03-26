<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $thisMonth = now()->startOfMonth();

        $stats = [
            'total_orders_today'   => Order::whereDate('created_at', $today)->count(),
            'revenue_today'        => Order::whereDate('created_at', $today)
                                          ->where('status', OrderStatus::COMPLETED->value)
                                          ->sum('total'),
            'revenue_this_month'   => Order::where('created_at', '>=', $thisMonth)
                                          ->where('status', OrderStatus::COMPLETED->value)
                                          ->sum('total'),
            'pending_orders'       => Order::where('status', OrderStatus::PENDING->value)->count(),
            'total_products'       => Product::where('is_active', true)->count(),
            'total_customers'      => User::where('role', 'customer')->count(),
        ];

        $recentOrders = Order::with(['user'])
            ->latest()
            ->limit(8)
            ->get();

        $revenueChart = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as revenue')
            )
            ->where('status', OrderStatus::COMPLETED->value)
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', OrderStatus::COMPLETED->value)
            ->select('order_items.product_name', DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(order_items.price * order_items.quantity) as revenue'))
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentOrders', 'revenueChart', 'topProducts'));
    }
}
