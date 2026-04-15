{{-- Chi tiết đơn: dùng chung checkout-success và profile order show --}}
<div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-80">Mã đơn hàng</p>
                <p class="text-lg font-bold">{{ $order->order_number }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm opacity-80">Ngày đặt</p>
                <p class="font-medium">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="flex items-center gap-2 mb-6">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $order->status->badgeColor() }}">
                {{ $order->status->label() }}
            </span>
            <span class="text-sm text-gray-500">— {{ $order->payment_method->label() }}</span>
        </div>

        @if($order->address)
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Địa chỉ giao hàng</h3>
                <p class="text-gray-900 font-medium">{{ $order->address->name }} — {{ $order->address->phone }}</p>
                <p class="text-gray-600 text-sm">{{ $order->address->full_address }}</p>
            </div>
        @endif

        @if($order->shippingMethod)
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Vận chuyển</h3>
                <p class="text-gray-900">{{ $order->shippingMethod->name }}</p>
            </div>
        @endif

        <div class="mb-6">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Sản phẩm đã đặt</h3>
            <div class="divide-y divide-gray-100">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between py-3">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $item->product_name }}</p>
                            @if($item->variant_name)
                                <p class="text-xs text-gray-500">{{ $item->variant_name }}</p>
                            @endif
                            <p class="text-xs text-gray-500">SKU: {{ $item->sku }} · SL: {{ $item->quantity }}</p>
                        </div>
                        <span class="text-sm font-semibold text-gray-900 ml-4">{{ number_format($item->subtotal, 0, ',', '.') }}₫</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="border-t border-gray-200 pt-4 space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Tạm tính</span>
                <span>{{ number_format($order->subtotal, 0, ',', '.') }}₫</span>
            </div>
            @if($order->tax_amount > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Thuế</span>
                    <span>{{ number_format($order->tax_amount, 0, ',', '.') }}₫</span>
                </div>
            @endif
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Phí vận chuyển</span>
                <span>{{ number_format($order->shipping_fee, 0, ',', '.') }}₫</span>
            </div>
            @if($order->discount_amount > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Giảm giá</span>
                    <span class="text-green-600">-{{ number_format($order->discount_amount, 0, ',', '.') }}₫</span>
                </div>
            @endif
            <div class="flex justify-between border-t border-gray-200 pt-3 mt-2">
                <span class="text-base font-semibold text-gray-900">Tổng cộng</span>
                <span class="text-xl font-bold text-red-600">{{ number_format($order->total, 0, ',', '.') }}₫</span>
            </div>
        </div>
    </div>
</div>
