@extends('layouts.shop')

@php

    $awaitingOnline = $order->status === \App\Enums\OrderStatus::AWAITING_PAYMENT

        && $order->payment

        && $order->payment->status === 'pending';

@endphp

@section('title', $awaitingOnline ? 'Đơn hàng chờ thanh toán' : 'Đặt hàng thành công')



@section('content')

<div class="max-w-3xl mx-auto px-4 py-12">



    @if(session('success') && ! $awaitingOnline)

        <div class="js-auto-dismiss-alert mb-8 rounded-xl border-2 border-green-500 bg-green-50 px-5 py-4 text-center shadow-sm transition-opacity duration-500" role="status">

            <p class="text-lg font-semibold text-green-900">{{ session('success') }}</p>

            <p class="mt-1 text-sm text-green-800">Bạn có thể xem lại chi tiết đơn hoặc trong mục <a href="{{ route('profile.orders.show', $order) }}" class="underline font-medium">Chi tiết đơn hàng</a>.</p>

        </div>

    @endif



    {{-- Gộp một khối thông báo khi chờ thanh toán (tránh trùng layout + nhiều banner) --}}

    @if($awaitingOnline)

        <div class="mb-8 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4" role="status">

            @if(session('warning'))

                <p class="text-amber-950 font-medium">{{ session('warning') }}</p>

            @else

                <p class="text-amber-950 font-medium">Đơn đã được lưu — vui lòng hoàn tất thanh toán</p>

            @endif

            <p class="mt-2 text-sm text-amber-900/90 max-w-xl">

                Trạng thái <strong>Chờ thanh toán</strong> là bình thường nếu bạn hủy hoặc chưa trả tiền trên cổng. Sau khi thanh toán thành công, hệ thống sẽ cập nhật qua IPN.

                @if(session('success'))

                    <span class="block mt-2 text-sky-900 font-medium">Thông báo cổng: {{ session('success') }}</span>

                @endif

            </p>

            <div class="mt-4 flex flex-wrap gap-3">

                <a href="{{ route('checkout.retry-payment', $order) }}"

                   class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">

                    Thử thanh toán lại

                </a>

                <a href="{{ route('profile.orders.show', $order) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-amber-900 underline hover:no-underline">

                    Mở trang chi tiết đơn

                </a>

            </div>

        </div>

    @elseif($order->payment && $order->payment->status === 'pending')

        <div class="js-auto-dismiss-alert mb-6 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-blue-900 text-sm transition-opacity duration-500">

            Thanh toán online đang chờ xác nhận từ cổng thanh toán. Trạng thái đơn sẽ cập nhật khi nhận được thông báo hợp lệ (IPN).

        </div>

    @endif



    <div class="text-center mb-8">

        @if($awaitingOnline)

            <div class="inline-flex items-center justify-center w-16 h-16 bg-amber-100 rounded-full mb-4">

                <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>

                </svg>

            </div>

            <h1 class="text-2xl font-bold text-gray-900 mb-2">Đơn hàng đã tạo — chờ thanh toán</h1>

            <p class="text-gray-600 text-sm max-w-lg mx-auto">

                Thanh toán qua {{ $order->payment_method->label() }}. Sau khi cổng xác nhận, trạng thái sẽ là <strong>Đã xác nhận</strong>.

            </p>

        @else

            <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">

                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>

                </svg>

            </div>

            <h1 class="text-2xl font-bold text-gray-900 mb-2">Đặt hàng thành công!</h1>

            <p class="text-gray-600">Cảm ơn bạn đã mua hàng. Đơn hàng của bạn đang được xử lý.</p>

        @endif

    </div>



    <h2 class="text-lg font-bold text-gray-900 mb-4">Chi tiết đơn hàng</h2>

    @include('shop.partials.order-detail-card', ['order' => $order])



    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 flex-wrap">

        @if($order->status === \App\Enums\OrderStatus::AWAITING_PAYMENT && $order->payment && $order->payment->status === 'pending' && $order->payment_method->isOnlineGateway())

            <a href="{{ route('checkout.retry-payment', $order) }}"

               class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">

                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>

                Thử thanh toán lại

            </a>

        @endif

        <a href="{{ route('profile.orders.show', $order) }}"

           class="inline-flex items-center gap-2 bg-white text-gray-700 border border-gray-300 px-6 py-3 rounded-lg font-semibold hover:bg-gray-50 transition">

            Xem chi tiết đơn (đầy đủ)

        </a>

        <a href="{{ route('home') }}"

           class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">

            Tiếp tục mua sắm

        </a>

        <a href="{{ route('profile.edit', ['tab' => 'orders']) }}"

           class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800">

            Danh sách đơn hàng

        </a>

    </div>

</div>

@endsection

