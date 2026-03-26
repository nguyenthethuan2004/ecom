@extends('layouts.admin')
@section('title', 'Báo cáo Doanh thu & Lợi nhuận')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Báo cáo Doanh thu & Lợi nhuận</h2>
</div>

{{-- Date filter --}}
<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <div class="flex flex-wrap gap-3 items-end mb-3">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Từ ngày</label>
            <input type="date" name="from" value="{{ $from }}" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Đến ngày</label>
            <input type="date" name="to" value="{{ $to }}" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
        </div>
        <input type="hidden" name="chart_period" value="{{ $period }}">
        <input type="hidden" name="year" value="{{ $year }}">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Xem báo cáo</button>
        <span class="text-sm text-gray-500 py-2">Kỳ báo cáo: {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}</span>
    </div>
    <div class="flex gap-2 flex-wrap">
        <span class="text-xs font-medium text-gray-600 self-center">Biểu đồ doanh thu:</span>
        <a href="{{ request()->fullUrlWithQuery(['chart_period' => 'day', 'year' => $year]) }}" class="px-3 py-1.5 rounded-lg text-sm {{ $period === 'day' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Theo ngày</a>
        <a href="{{ request()->fullUrlWithQuery(['chart_period' => 'quarter', 'year' => $year]) }}" class="px-3 py-1.5 rounded-lg text-sm {{ $period === 'quarter' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Theo quý</a>
        <a href="{{ request()->fullUrlWithQuery(['chart_period' => 'year']) }}" class="px-3 py-1.5 rounded-lg text-sm {{ $period === 'year' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Theo năm</a>
        @if($period === 'quarter')
            <select name="year" onchange="window.location.href=this.value" class="ml-2 border-gray-300 rounded-lg text-sm py-1.5 focus:ring-blue-500 focus:border-blue-500">
                @foreach($availableYears as $y)
                    <option value="{{ request()->fullUrlWithQuery(['chart_period' => 'quarter', 'year' => $y]) }}" {{ $year == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                @endforeach
            </select>
        @endif
    </div>
</form>

{{-- Summary cards --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    @php
    $cards = [
        ['label' => 'Doanh thu', 'value' => number_format($revenue, 0, ',', '.') . '₫', 'color' => 'blue', 'sub' => $totalOrders . ' đơn hoàn thành'],
        ['label' => 'Giá vốn (COGS)', 'value' => number_format($cogs, 0, ',', '.') . '₫', 'color' => 'orange', 'sub' => 'Chi phí hàng bán'],
        ['label' => 'Lợi nhuận gộp', 'value' => number_format($grossProfit, 0, ',', '.') . '₫', 'color' => 'green', 'sub' => $revenue > 0 ? 'Biên lợi: ' . round($grossProfit / $revenue * 100, 1) . '%' : '—'],
        ['label' => 'Lợi nhuận ròng', 'value' => number_format($netProfit, 0, ',', '.') . '₫', 'color' => 'purple', 'sub' => 'Sau thuế'],
    ];
    @endphp
    @foreach($cards as $card)
        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500 mb-1">{{ $card['label'] }}</p>
            <p class="text-2xl font-bold text-{{ $card['color'] }}-600 mb-1">{{ $card['value'] }}</p>
            <p class="text-xs text-gray-400">{{ $card['sub'] }}</p>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
    {{-- Revenue chart --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">
            @if($period === 'day')
                Doanh thu theo ngày
            @elseif($period === 'quarter')
                Doanh thu theo quý – Năm {{ $year }}
            @else
                Doanh thu theo năm (5 năm gần nhất)
            @endif
        </h3>
        <canvas id="revenueChart" height="200"></canvas>
    </div>

    {{-- Top products --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Top 10 sản phẩm bán chạy</h3>
        <div class="space-y-2 max-h-64 overflow-y-auto">
            @forelse($topProducts as $i => $p)
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center flex-shrink-0 font-bold">{{ $i + 1 }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-800 truncate">{{ $p->product_name }}</p>
                        <p class="text-xs text-gray-400">{{ number_format($p->total_sold) }} đã bán</p>
                    </div>
                    <p class="text-sm font-semibold text-gray-700 flex-shrink-0">{{ number_format($p->revenue, 0, ',', '.') }}₫</p>
                </div>
            @empty
                <p class="text-sm text-gray-400 text-center py-4">Không có dữ liệu</p>
            @endforelse
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Top customers --}}
    <div class="xl:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Top 10 khách hàng</h3>
        <table class="min-w-full">
            <thead>
                <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                    <th class="pb-2">#</th>
                    <th class="pb-2">Khách hàng</th>
                    <th class="pb-2 text-right">Số đơn</th>
                    <th class="pb-2 text-right">Tổng chi tiêu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($topCustomers as $i => $customer)
                    <tr>
                        <td class="py-2 text-sm text-gray-500">{{ $i + 1 }}</td>
                        <td class="py-2 text-sm font-medium text-gray-800">{{ $customer->user?->name ?? 'Khách vãng lai' }}</td>
                        <td class="py-2 text-sm text-right text-gray-600">{{ $customer->order_count }}</td>
                        <td class="py-2 text-sm text-right font-semibold text-blue-600">{{ number_format($customer->total_spent, 0, ',', '.') }}₫</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-4 text-center text-gray-400 text-sm">Không có dữ liệu</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Summary --}}
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-3">
        <h3 class="font-semibold text-gray-700 border-b pb-3">Tóm tắt</h3>
        <div class="space-y-2.5">
            <div class="flex justify-between text-sm"><span class="text-gray-500">Doanh thu</span><span class="font-semibold">{{ number_format($revenue, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Giá vốn</span><span class="text-orange-600">-{{ number_format($cogs, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm border-t pt-2"><span class="font-medium">Lợi nhuận gộp</span><span class="font-bold text-green-600">{{ number_format($grossProfit, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Thuế thu</span><span class="text-blue-600">{{ number_format($taxCollected, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm border-t pt-2"><span class="font-medium">Lợi nhuận ròng</span><span class="font-bold text-purple-600">{{ number_format($netProfit, 0, ',', '.') }}₫</span></div>
            <hr>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Tổng đơn hàng</span><span>{{ number_format($totalOrders) }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Đơn hủy</span><span class="text-red-600">{{ number_format($cancelledOrders) }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Phí vận chuyển</span><span>{{ number_format($shippingRevenue, 0, ',', '.') }}₫</span></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function() {
    const period = @json($period);
    let labels, data;

    @if($period === 'day')
        labels = {!! json_encode($dailyRevenue->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))) !!};
        data = {!! json_encode($dailyRevenue->pluck('revenue')) !!};
    @elseif($period === 'quarter')
        labels = ['Q1 (T1–3)', 'Q2 (T4–6)', 'Q3 (T7–9)', 'Q4 (T10–12)'];
        data = {!! json_encode($quarterlyRevenue->pluck('revenue')->map(fn($v) => (float) $v)->values()) !!};
    @else
        labels = {!! json_encode($yearlyRevenue->pluck('year')->map(fn($y) => 'Năm '.$y)) !!};
        data = {!! json_encode($yearlyRevenue->pluck('revenue')) !!};
    @endif

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu',
                data: data,
                backgroundColor: 'rgba(59, 130, 246, 0.7)',
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => (v/1000000).toFixed(1) + 'M₫' } } }
        }
    });
})();
</script>
@endpush
