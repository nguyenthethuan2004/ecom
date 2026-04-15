@extends('layouts.shop')

@php
    $canRetryOnline = $order->status === \App\Enums\OrderStatus::AWAITING_PAYMENT
        && $order->payment
        && $order->payment->status === 'pending'
        && $order->payment_method->isOnlineGateway();
@endphp

@section('title', 'Chi tiết đơn '.$order->order_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <div class="mb-6">
        <a href="{{ route('profile.edit', ['tab' => 'orders']) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
            ← Quay lại danh sách đơn hàng
        </a>
    </div>

    @if(session('error'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($canRetryOnline)
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4" role="status">
            <p class="font-medium text-amber-950">Đơn đang chờ thanh toán</p>
            <p class="mt-1 text-sm text-amber-900/90">
                Hoàn tất thanh toán trên {{ $order->payment_method->label() }}. Nếu bạn đã quay lại từ cổng mà chưa trả tiền, bấm nút bên dưới.
            </p>
            <a href="{{ route('checkout.retry-payment', $order) }}"
               class="mt-4 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                Thanh toán ngay
            </a>
        </div>
    @endif

    <h1 class="text-2xl font-bold text-gray-900 mb-1">Chi tiết đơn hàng</h1>
    <p class="text-sm text-gray-500 mb-6">{{ $order->order_number }}</p>

    @include('shop.partials.order-detail-card', ['order' => $order])

    <div class="flex flex-wrap gap-3">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
            Tiếp tục mua sắm
        </a>
    </div>
</div>
@endsection
