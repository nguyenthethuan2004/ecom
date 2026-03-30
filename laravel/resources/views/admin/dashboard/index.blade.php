@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500">Đơn hàng hôm nay</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_orders_today'], 0, '.', ',') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500">Doanh thu hôm nay</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['revenue_today'], 0, ',', '.') }}₫</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500">Doanh thu tháng này</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['revenue_this_month'], 0, ',', '.') }}₫</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 flex items-center gap-4">
        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm text-gray-500">Đơn chờ xử lý</p>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['pending_orders'], 0, '.', ',') }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Revenue Chart --}}
    <div class="xl:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Doanh thu 30 ngày qua</h2>
        <canvas id="revenueChart" height="120"></canvas>
    </div>

    {{-- Top Products --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Top sản phẩm bán chạy</h2>
        <div class="space-y-3">
            @forelse($topProducts as $i => $product)
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center font-bold flex-shrink-0">{{ $i + 1 }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-800 truncate">{{ $product->product_name }}</p>
                        <p class="text-xs text-gray-500">{{ number_format($product->total_sold, 0, '.', ',') }} đã bán</p>
                    </div>
                    <p class="text-sm font-semibold text-green-600 flex-shrink-0">{{ number_format($product->revenue, 0, ',', '.') }}₫</p>
                </div>
            @empty
                <p class="text-sm text-gray-400 text-center py-4">Chưa có dữ liệu</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Recent Orders --}}
<div class="mt-6 bg-white rounded-xl shadow-sm p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-gray-800">Đơn hàng gần đây</h2>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Xem tất cả →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <th class="pb-3 pr-4">Mã đơn</th>
                    <th class="pb-3 pr-4">Khách hàng</th>
                    <th class="pb-3 pr-4">Tổng tiền</th>
                    <th class="pb-3 pr-4">Trạng thái</th>
                    <th class="pb-3">Ngày đặt</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($recentOrders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 pr-4">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline text-sm font-medium">
                                {{ $order->order_number }}
                            </a>
                        </td>
                        <td class="py-3 pr-4 text-sm text-gray-700">{{ $order->user?->name ?? 'Khách vãng lai' }}</td>
                        <td class="py-3 pr-4 text-sm font-semibold text-gray-800">{{ number_format($order->total, 0, ',', '.') }}₫</td>
                        <td class="py-3 pr-4">
                            @if($order->status instanceof \App\Enums\OrderStatus)
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $order->status->badgeColor() }}">
                                    {{ $order->status->label() }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-gray-400 text-sm">Chưa có đơn hàng nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($revenueChart->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))) !!},
        datasets: [{
            label: 'Doanh thu (₫)',
            data: {!! json_encode($revenueChart->pluck('revenue')) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND', minimumFractionDigits: 0 }).format(value);
                    }
                }
            }
        }
    }
});
</script>
@endpush
