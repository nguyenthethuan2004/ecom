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
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Thanh toán</label>
            <select name="payment_method" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="all" {{ $paymentMethod === 'all' ? 'selected' : '' }}>Tất cả</option>
                <option value="vnpay" {{ $paymentMethod === 'vnpay' ? 'selected' : '' }}>VNPay</option>
                <option value="momo" {{ $paymentMethod === 'momo' ? 'selected' : '' }}>MoMo</option>
                <option value="cod" {{ $paymentMethod === 'cod' ? 'selected' : '' }}>COD</option>
                <option value="sepay" {{ $paymentMethod === 'sepay' ? 'selected' : '' }}>SePay</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Xem báo cáo</button>
        <span class="text-sm text-gray-500 py-2">Kỳ báo cáo: {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}</span>
    </div>
    <div class="flex gap-2 flex-wrap">
        <span class="text-xs font-medium text-gray-600 self-center">Biểu đồ doanh thu:</span>
        <a href="{{ request()->fullUrlWithQuery(['chart_period' => 'day', 'year' => $year, 'payment_method' => $paymentMethod]) }}" class="px-3 py-1.5 rounded-lg text-sm {{ $period === 'day' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Theo ngày</a>
        <a href="{{ request()->fullUrlWithQuery(['chart_period' => 'quarter', 'year' => $year, 'payment_method' => $paymentMethod]) }}" class="px-3 py-1.5 rounded-lg text-sm {{ $period === 'quarter' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Theo quý</a>
        <a href="{{ request()->fullUrlWithQuery(['chart_period' => 'year', 'payment_method' => $paymentMethod]) }}" class="px-3 py-1.5 rounded-lg text-sm {{ $period === 'year' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Theo năm</a>
        @if($period === 'quarter')
            <select name="year" onchange="window.location.href=this.value" class="ml-2 border-gray-300 rounded-lg text-sm py-1.5 focus:ring-blue-500 focus:border-blue-500">
                @foreach($availableYears as $y)
                    <option value="{{ request()->fullUrlWithQuery(['chart_period' => 'quarter', 'year' => $y, 'payment_method' => $paymentMethod]) }}" {{ $year == $y ? 'selected' : '' }}>Năm {{ $y }}</option>
                @endforeach
            </select>
        @endif
    </div>
</form>

{{-- Summary cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    @php
        $hasFinancialInput = $financialInput !== null;
        $expenseTotal = (float) ($sellingExpenseAmount ?? 0) + (float) ($adminExpenseAmount ?? 0);

        $cards = [
            [
                'label' => 'Doanh thu thuần (không gồm VAT)',
                'value' => number_format($revenue, 0, ',', '.') . '₫',
                'color' => 'blue',
                'sub' => 'Total - VAT (total - tax_amount)',
            ],
            [
                'label' => 'Giá vốn (COGS)',
                'value' => number_format($cogs, 0, ',', '.') . '₫',
                'color' => 'orange',
                'sub' => 'Chi phí hàng bán',
            ],
            [
                'label' => 'VAT phải nộp',
                'value' => number_format($vatPayable, 0, ',', '.') . '₫',
                'color' => 'green',
                'sub' => $hasFinancialInput
                    ? 'VAT đầu ra - VAT đầu vào'
                    : 'Chưa nhập VAT đầu vào (tạm tính)',
            ],
            [
                'label' => 'Lợi nhuận ròng',
                'value' => number_format($netProfit, 0, ',', '.') . '₫',
                'color' => 'purple',
                'sub' => $expenseTotal > 0
                    ? 'Đã trừ chi phí: ' . number_format($expenseTotal, 0, ',', '.') . '₫'
                    : ($hasFinancialInput ? 'Chưa có chi phí bán hàng/QLDN' : 'Chưa nhập chi phí (tạm tính)'),
            ],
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
                Doanh thu thuần theo ngày (total - tax)
            @elseif($period === 'quarter')
                Doanh thu thuần theo quý – Năm {{ $year }}
            @else
                Doanh thu thuần theo năm (5 năm gần nhất)
            @endif
        </h3>
        <canvas id="revenueChart" height="200"></canvas>
    </div>

    {{-- Top products --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Top 10 sản phẩm bán chạy (sau giảm giá, chưa gồm thuế)</h3>
        <div class="space-y-2 max-h-64 overflow-y-auto">
            @forelse($topProducts as $i => $p)
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs flex items-center justify-center flex-shrink-0 font-bold">{{ $i + 1 }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-800 truncate">{{ $p->product_name }}</p>
                        <p class="text-xs text-gray-400">{{ number_format($p->total_sold, 0, '.', ',') }} đã bán</p>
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
        <h3 class="font-semibold text-gray-700 mb-4">Top 10 khách hàng (chưa gồm thuế)</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                        <th class="pb-2">#</th>
                        <th class="pb-2">Khách hàng</th>
                        <th class="pb-2 text-right">Số đơn</th>
                        <th class="pb-2 text-right">Tổng chi tiêu (total - tax)</th>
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
    </div>

    {{-- Summary --}}
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-3">
        <h3 class="font-semibold text-gray-700 border-b pb-3">Tóm tắt</h3>
        @php
            $hasFinancialInput = $financialInput !== null;
        @endphp
        <div class="space-y-2.5">
            {{-- Form nhập VAT đầu vào & chi phí theo kỳ --}}
            <div class="bg-gray-50 border border-gray-100 rounded-lg p-4 space-y-3">
                <div>
                    <p class="font-medium text-gray-900">VAT đầu vào & chi phí (theo kỳ)</p>
                    <p class="text-xs text-gray-500 mt-1">
                        from={{ $from }}; to={{ $to }}; payment={{ $paymentMethod }}
                    </p>
                </div>

                <form action="{{ url('/admin/reports/financial-input') }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="from_date" value="{{ $from }}">
                    <input type="hidden" name="to_date" value="{{ $to }}">
                    <input type="hidden" name="payment_method" value="{{ $paymentMethod }}">

                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">VAT đầu vào (triệu/tổng)</label>
                        <input type="number" step="0.01" name="input_vat_amount"
                               value="{{ old('input_vat_amount', $vatInput) }}"
                               class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Chi phí bán hàng</label>
                        <input type="number" step="0.01" name="selling_expense_amount"
                               value="{{ old('selling_expense_amount', $sellingExpenseAmount) }}"
                               class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Chi phí QLDN</label>
                        <input type="number" step="0.01" name="admin_expense_amount"
                               value="{{ old('admin_expense_amount', $adminExpenseAmount) }}"
                               class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                            Lưu VAT/chi phí
                        </button>
                    </div>
                </form>
            </div>

            <div class="flex justify-between text-sm"><span class="text-gray-500">Subtotal (sản phẩm)</span><span class="font-semibold">{{ number_format($subtotalRevenue, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Phí vận chuyển</span><span class="font-semibold">{{ number_format($shippingRevenue, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Giảm giá</span><span class="font-semibold text-red-600">-{{ number_format($discountAmount, 0, ',', '.') }}₫</span></div>

            <div class="flex justify-between text-sm"><span class="text-gray-500">VAT đầu ra</span><span class="font-semibold text-blue-600">{{ number_format($vatOutput, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">VAT đầu vào</span><span class="font-semibold">{{ number_format($vatInput, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm border-t pt-2"><span class="font-medium">VAT phải nộp</span><span class="font-bold text-green-700">{{ number_format($vatPayable, 0, ',', '.') }}₫</span></div>

            <div class="flex justify-between text-sm border-t pt-2"><span class="font-medium">Doanh thu (gồm VAT)</span><span class="font-bold">{{ number_format($totalRevenue, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Doanh thu thuần</span><span class="font-semibold">{{ number_format($revenue, 0, ',', '.') }}₫</span></div>

            <div class="flex justify-between text-sm"><span class="text-gray-500">COGS</span><span class="text-orange-600">-{{ number_format($cogs, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Lợi nhuận gộp</span><span class="font-semibold">{{ number_format($grossProfit, 0, ',', '.') }}₫</span></div>

            <div class="flex justify-between text-sm border-t pt-2"><span class="font-medium">Chi phí bán hàng/QLDN</span><span class="font-semibold">-{{ number_format((float)($sellingExpenseAmount + $adminExpenseAmount), 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm border-t pt-2"><span class="font-medium">Lợi nhuận ròng</span><span class="font-bold text-purple-600">{{ number_format($netProfit, 0, ',', '.') }}₫</span></div>

            <hr>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Tổng đơn hàng</span><span>{{ number_format($totalOrders, 0, '.', ',') }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Đơn hủy</span><span class="text-red-600">{{ number_format($cancelledOrders, 0, '.', ',') }}</span></div>
            @unless($hasFinancialInput)
                <p class="text-xs text-gray-500 pt-1">Chưa nhập VAT đầu vào/chi phí cho kỳ này: một số chỉ tiêu đang ở chế độ tạm tính.</p>
            @endunless
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@php
    $chartLabels = [];
    $chartData = [];

    if ($period === 'day') {
        $chartLabels = $dailyRevenue->pluck('date')->map(function ($d) {
            return \Carbon\Carbon::parse($d)->format('d/m');
        })->values()->all();
        $chartData = $dailyRevenue->pluck('revenue')->values()->all();
    } elseif ($period === 'quarter') {
        $chartLabels = ['Q1 (T1-3)', 'Q2 (T4-6)', 'Q3 (T7-9)', 'Q4 (T10-12)'];
        $chartData = $quarterlyRevenue->pluck('revenue')->map(function ($v) {
            return (float) $v;
        })->values()->all();
    } else {
        $chartLabels = $yearlyRevenue->pluck('year')->map(function ($y) {
            return 'Năm ' . $y;
        })->values()->all();
        $chartData = $yearlyRevenue->pluck('revenue')->values()->all();
    }
@endphp
<div id="revenueChartConfig" class="hidden"
     data-labels='@json($chartLabels)'
     data-data='@json($chartData)'></div>
<script>
(function() {
    const cfg = document.getElementById('revenueChartConfig');
    const labels = cfg ? JSON.parse(cfg.dataset.labels) : [];
    const data = cfg ? JSON.parse(cfg.dataset.data) : [];

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Doanh thu thuần',
                data: data,
                backgroundColor: 'rgba(59, 130, 246, 0.7)',
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { callback: function(v) { return (v/1000000).toFixed(1) + 'M VND'; } } } }
        }
    });
})();
</script>
@endpush
