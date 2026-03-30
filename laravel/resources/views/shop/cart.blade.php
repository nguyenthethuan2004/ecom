@extends('layouts.shop')

@section('title', 'Giỏ hàng')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Trang chủ</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-900 font-medium">Giỏ hàng</span>
    </nav>

    <h1 class="text-2xl font-bold text-gray-900 mb-6">Giỏ hàng</h1>

    @php
        $items = $cart?->items ?? collect();
    @endphp

    @if(!$cart || $items->isEmpty())
        <div class="text-center py-16 bg-white rounded-xl border border-gray-100">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            <h3 class="text-lg font-semibold text-gray-900 mb-1">Giỏ hàng của bạn đang trống</h3>
            <p class="text-gray-500 text-sm">Hãy chọn thêm sản phẩm để mua sắm nhé.</p>
            <a href="{{ route('shop.products') }}" class="inline-block mt-4 text-sm font-medium text-blue-600 hover:text-blue-800 transition">Xem sản phẩm &rarr;</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Items --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach($items as $item)
                    @php
                        $variant = $item->productVariant;
                        $product = $variant->product;
                        $image = $variant->image_url
                            ?: $product->primaryImage?->image_url
                            ?: $product->coverImage?->image_url
                            ?: 'https://placehold.co/400x400/e2e8f0/94a3b8?text=No+Image';
                    @endphp

                    <div class="bg-white rounded-xl border border-gray-100 p-4 flex gap-4">
                        <a href="{{ route('shop.product', $product->slug) }}" class="w-24 h-24 rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                            <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </a>

                        <div class="flex-1 min-w-0">
                            <a href="{{ route('shop.product', $product->slug) }}" class="text-sm font-semibold text-gray-900 hover:text-blue-600 transition line-clamp-2">
                                {{ $product->name }}
                            </a>
                            @if($variant->name)
                                <p class="text-xs text-gray-500 mt-1">Phân loại: {{ $variant->name }}</p>
                            @endif

                            <div class="mt-2 flex items-center justify-between gap-3 flex-wrap">
                                <div>
                                    <p class="text-sm font-bold text-red-600">{{ number_format($item->price, 0, ',', '.') }}₫</p>
                                    <p class="text-xs text-gray-500">Tạm tính: <span class="font-medium text-gray-800">{{ number_format($item->subtotal, 0, ',', '.') }}₫</span></p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" min="1" max="99" value="{{ $item->quantity }}"
                                               class="w-20 border border-gray-200 rounded-lg text-sm px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                                        <button type="submit" class="text-sm font-medium bg-gray-900 text-white px-3 py-2 rounded-lg hover:bg-gray-800 transition">
                                            Cập nhật
                                        </button>
                                    </form>

                                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700 transition" title="Xóa">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-gray-100 p-6 sticky top-24">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Tóm tắt</h2>

                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Sản phẩm ({{ $cart->item_count }})</span>
                            <span class="font-medium">{{ number_format($cart->total, 0, ',', '.') }}₫</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3 flex justify-between">
                            <span class="text-base font-semibold text-gray-900">Tạm tính</span>
                            <span class="text-xl font-bold text-red-600">{{ number_format($cart->total, 0, ',', '.') }}₫</span>
                        </div>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                       class="w-full mt-6 inline-flex items-center justify-center bg-red-600 text-white py-3 rounded-lg font-semibold text-base hover:bg-red-700 transition">
                        Thanh toán
                    </a>

                    <a href="{{ route('shop.products') }}" class="block text-center text-sm text-gray-600 hover:text-gray-900 mt-3">
                        Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
