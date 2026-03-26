@extends('layouts.admin')
@section('title', 'Chi tiết Đơn hàng #' . $order->order_number)

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-gray-500 hover:text-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <div class="flex-1">
        <h2 class="text-xl font-bold text-gray-800">Đơn hàng #{{ $order->order_number }}</h2>
        <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>
    @if($order->status instanceof \App\Enums\OrderStatus)
        <span class="px-3 py-1.5 text-sm font-semibold rounded-full {{ $order->status->badgeColor() }}">
            {{ $order->status->label() }}
        </span>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-5">
        {{-- Items --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Sản phẩm đặt</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                        <th class="pb-2">Sản phẩm</th>
                        <th class="pb-2">SKU</th>
                        <th class="pb-2 text-right">Đơn giá</th>
                        <th class="pb-2 text-right">SL</th>
                        <th class="pb-2 text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3">
                                <p class="text-sm font-medium text-gray-800">{{ $item->product_name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->variant_name }}</p>
                            </td>
                            <td class="py-3 text-xs font-mono text-gray-500">{{ $item->sku }}</td>
                            <td class="py-3 text-sm text-right text-gray-700">{{ number_format($item->price, 0, ',', '.') }}₫</td>
                            <td class="py-3 text-sm text-right text-gray-700">{{ $item->quantity }}</td>
                            <td class="py-3 text-sm text-right font-semibold text-gray-800">{{ number_format($item->subtotal, 0, ',', '.') }}₫</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="border-t border-gray-200 mt-4 pt-4 space-y-2">
                <div class="flex justify-between text-sm text-gray-600"><span>Tạm tính</span><span>{{ number_format($order->subtotal, 0, ',', '.') }}₫</span></div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-sm text-green-600"><span>Giảm giá</span><span>-{{ number_format($order->discount_amount, 0, ',', '.') }}₫</span></div>
                @endif
                <div class="flex justify-between text-sm text-gray-600"><span>Phí vận chuyển</span><span>{{ number_format($order->shipping_fee, 0, ',', '.') }}₫</span></div>
                @if($order->tax_amount > 0)
                    <div class="flex justify-between text-sm text-gray-600"><span>Thuế</span><span>{{ number_format($order->tax_amount, 0, ',', '.') }}₫</span></div>
                @endif
                <div class="flex justify-between font-bold text-base text-gray-900 border-t pt-2">
                    <span>Tổng thanh toán</span>
                    <span class="text-blue-600">{{ number_format($order->total, 0, ',', '.') }}₫</span>
                </div>
            </div>
        </div>

        {{-- Status History --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Lịch sử trạng thái</h3>
            <div class="space-y-3">
                @foreach($order->statusHistories as $history)
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 rounded-full bg-blue-600 mt-1.5 flex-shrink-0"></div>
                        <div>
                            <p class="text-sm text-gray-800">
                                @if($history->from_status)
                                    <span class="text-gray-400">{{ $history->from_status }}</span> →
                                @endif
                                <span class="font-medium">{{ $history->to_status }}</span>
                            </p>
                            @if($history->note)<p class="text-xs text-gray-500 italic">{{ $history->note }}</p>@endif
                            <p class="text-xs text-gray-400">{{ $history->created_at->format('d/m/Y H:i') }} • {{ $history->user?->name ?? 'Hệ thống' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="space-y-5">
        {{-- Update status --}}
        @if(!empty($allowedStatuses))
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Cập nhật trạng thái</h3>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-3">
                @csrf
                <select name="status" class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    @foreach($allowedStatuses as $status)
                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                    @endforeach
                </select>
                <textarea name="note" rows="2" placeholder="Ghi chú (tùy chọn)..."
                          class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg text-sm hover:bg-blue-700 font-medium">
                    Cập nhật
                </button>
            </form>
        </div>
        @endif

        {{-- Customer info --}}
        <div class="bg-white rounded-xl shadow-sm p-6 space-y-3">
            <h3 class="font-semibold text-gray-700 border-b pb-3">Khách hàng</h3>
            @if($order->user)
                <p class="text-sm font-medium text-gray-800">{{ $order->user->name }}</p>
                <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                <p class="text-sm text-gray-500">{{ $order->user->phone }}</p>
            @else
                <p class="text-sm text-gray-400">Khách vãng lai</p>
            @endif

            @if($order->address)
                <hr>
                <h4 class="text-xs font-semibold text-gray-500 uppercase">Địa chỉ giao hàng</h4>
                <p class="text-sm text-gray-700">{{ $order->address->name }} — {{ $order->address->phone }}</p>
                <p class="text-sm text-gray-600">{{ $order->address->full_address }}</p>
            @endif
        </div>

        {{-- Payment --}}
        <div class="bg-white rounded-xl shadow-sm p-6 space-y-2">
            <h3 class="font-semibold text-gray-700 border-b pb-3">Thanh toán</h3>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Phương thức</span>
                <span>{{ $order->payment_method instanceof \App\Enums\PaymentMethod ? $order->payment_method->label() : $order->payment_method }}</span>
            </div>
            @if($order->payment)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Trạng thái</span>
                    <span class="font-medium {{ $order->payment->status === 'completed' ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ $order->payment->status }}
                    </span>
                </div>
                @if($order->payment->transaction_id)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Mã GD</span>
                        <span class="font-mono text-xs">{{ $order->payment->transaction_id }}</span>
                    </div>
                @endif
            @endif
        </div>

        @if($order->note)
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
            <h4 class="text-sm font-medium text-yellow-800 mb-1">Ghi chú khách</h4>
            <p class="text-sm text-yellow-700">{{ $order->note }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
