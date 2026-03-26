@extends('layouts.shop')
@section('title', 'Đặt hàng thành công')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">

    {{-- Success Icon --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Đặt hàng thành công!</h1>
        <p class="text-gray-600">Cảm ơn bạn đã mua hàng. Đơn hàng của bạn đang được xử lý.</p>
    </div>

    {{-- Order Info Card --}}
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
            {{-- Trạng thái --}}
            <div class="flex items-center gap-2 mb-6">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $order->status->badgeColor() }}">
                    {{ $order->status->label() }}
                </span>
                <span class="text-sm text-gray-500">— {{ $order->payment_method->label() }}</span>
            </div>

            {{-- Địa chỉ giao hàng --}}
            @if($order->address)
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Địa chỉ giao hàng</h3>
                    <p class="text-gray-900 font-medium">{{ $order->address->name }} — {{ $order->address->phone }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->address->full_address }}</p>
                </div>
            @endif

            {{-- Phương thức vận chuyển --}}
            @if($order->shippingMethod)
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Vận chuyển</h3>
                    <p class="text-gray-900">{{ $order->shippingMethod->name }}</p>
                </div>
            @endif

            {{-- Sản phẩm --}}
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
                                <p class="text-xs text-gray-500">SKU: {{ $item->sku }} &middot; SL: {{ $item->quantity }}</p>
                            </div>
                            <span class="text-sm font-semibold text-gray-900 ml-4">{{ number_format($item->subtotal, 0, ',', '.') }}₫</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tổng --}}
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

    {{-- Actions --}}
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Tiếp tục mua sắm
        </a>
        <a href="{{ route('profile.edit') }}"
           class="inline-flex items-center gap-2 bg-white text-gray-700 border border-gray-300 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Xem đơn hàng
        </a>
    </div>
</div>
@endsection
