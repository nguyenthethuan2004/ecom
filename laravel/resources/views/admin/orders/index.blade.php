@extends('layouts.admin')
@section('title', 'Quản lý Đơn hàng')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Đơn hàng</h2>
    <p class="text-sm text-gray-500 mt-1">Tổng: {{ $orders->total() }} đơn hàng</p>
</div>

{{-- Status tabs --}}
<div class="flex flex-wrap gap-2 mb-5">
    <a href="{{ route('admin.orders.index') }}"
       class="px-3 py-1.5 text-sm rounded-full {{ !request('status') ? 'bg-gray-800 text-white' : 'bg-white text-gray-600 border hover:bg-gray-50' }}">
        Tất cả ({{ $orders->total() }})
    </a>
    @foreach($statuses as $status)
        <a href="{{ route('admin.orders.index', ['status' => $status->value]) }}"
           class="px-3 py-1.5 text-sm rounded-full {{ request('status') === $status->value ? 'bg-gray-800 text-white' : 'bg-white text-gray-600 border hover:bg-gray-50' }}">
            {{ $status->label() }}
            @if(isset($statusCounts[$status->value]))
                <span class="ml-1 font-bold">({{ $statusCounts[$status->value] }})</span>
            @endif
        </a>
    @endforeach
</div>

{{-- Filters --}}
<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5 flex flex-wrap gap-3 items-end">
    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <div class="flex-1 min-w-48">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Mã đơn hoặc tên khách..."
               class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <input type="date" name="date_from" value="{{ request('date_from') }}"
               class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <div>
        <input type="date" name="date_to" value="{{ request('date_to') }}"
               class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">Lọc</button>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mã đơn</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Khách hàng</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tổng tiền</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Thanh toán</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngày đặt</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline text-sm font-mono font-medium">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $order->user?->name ?? 'Khách vãng lai' }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ number_format($order->total, 0, ',', '.') }}₫</td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $order->payment_method instanceof \App\Enums\PaymentMethod ? $order->payment_method->label() : $order->payment_method }}
                    </td>
                    <td class="px-6 py-4">
                        @if($order->status instanceof \App\Enums\OrderStatus)
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $order->status->badgeColor() }}">
                                {{ $order->status->label() }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Chi tiết
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-6 py-8 text-center text-gray-400">Không có đơn hàng nào</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->appends(request()->query())->links() }}</div>
@endsection
