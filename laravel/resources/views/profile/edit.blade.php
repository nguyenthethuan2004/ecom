@extends('layouts.shop')

@section('title', 'Tài khoản của tôi')

@section('content')
@php
    $tab = request('tab', 'info');
    $tabs = [
        'info'      => ['label' => 'Thông tin cá nhân', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        'orders'    => ['label' => 'Đơn hàng', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
        'addresses' => ['label' => 'Sổ địa chỉ', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
        'password'  => ['label' => 'Đổi mật khẩu', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
    ];
    $sidebarOrdersBadgeCount = $orderStats['shipping'];
    $totalSpent = (int) $user->orders()->sum('total');
    $shippingOrder = $user->orders()->where('status', 'shipping')->latest()->first();
@endphp

<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row">

            {{-- Sidebar --}}
            <aside class="md:w-48 lg:w-52 flex-shrink-0 md:border-r border-gray-100 md:pr-5 py-6 md:py-10">
                <div class="mb-6">
                    <p class="text-base font-semibold text-gray-900">{{ $user->name }}</p>
                    <p class="text-xs text-gray-400 uppercase tracking-wider mt-0.5">Thành viên</p>
                </div>

                <nav class="space-y-0.5">
                    @foreach($tabs as $key => $item)
                        <a href="{{ route('profile.edit', ['tab' => $key]) }}"
                           class="flex items-center gap-2.5 px-2 py-2 text-[13px] rounded-lg transition {{ $tab === $key ? 'text-blue-600 font-semibold bg-blue-50/60' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
                            {{ $item['label'] }}
                            @if($key === 'orders' && $sidebarOrdersBadgeCount > 0)
                                <span class="ml-auto text-[10px] min-w-[18px] h-[18px] rounded-full flex items-center justify-center bg-blue-600 text-white font-bold">{{ $sidebarOrdersBadgeCount }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="mt-6 pt-4 border-t border-gray-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2.5 px-2 py-2 text-[13px] text-gray-500 hover:text-gray-900 rounded-lg hover:bg-gray-50 transition w-full">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Main Content --}}
            <main class="flex-1 min-w-0 md:pl-8 py-6 md:py-10">

                @if($tab === 'info')
                    {{-- Greeting --}}
                    <div class="mb-8">
                        <h1 class="text-2xl lg:text-4xl font-bold text-gray-900 leading-tight">Chào mừng trở lại, {{ explode(' ', $user->name)[0] }}.</h1>
                        <p class="text-gray-500 mt-1.5 text-sm">Quản lý tài khoản và xem lại đơn hàng của bạn.</p>
                        <div class="flex items-center gap-2 mt-4">
                            <a href="#edit-form" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">Chỉnh sửa hồ sơ</a>
                            <a href="{{ route('shop.products') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Mua sắm</a>
                        </div>
                    </div>

                    {{-- Cards Row --}}
                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-8">
                        <div class="lg:col-span-3 border border-gray-200 rounded-xl p-5">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                </div>
                                <div>
                                    @if($shippingOrder)
                                        <h3 class="text-lg font-bold text-gray-900">Theo dõi đơn hàng đang vận chuyển</h3>
                                        <p class="text-sm text-gray-500 mt-1">Đơn hàng {{ $shippingOrder->order_number }} đang trên đường giao đến bạn.</p>
                                        <a href="{{ route('profile.edit', ['tab' => 'orders']) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 mt-3 hover:text-blue-800 transition">
                                            Xem chi tiết vận chuyển
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                        </a>
                                    @else
                                        <h3 class="text-lg font-bold text-gray-900">Không có đơn hàng đang giao</h3>
                                        <p class="text-sm text-gray-500 mt-1">Tất cả đơn hàng của bạn đã được xử lý xong.</p>
                                        <a href="{{ route('shop.products') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-blue-600 mt-3 hover:text-blue-800 transition">
                                            Khám phá sản phẩm mới
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-2 bg-slate-900 rounded-xl p-5 text-white flex flex-col justify-between">
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-gray-400">Ưu đãi thành viên</p>
                                <p class="text-3xl font-bold mt-1.5 leading-tight">GIẢM 5%</p>
                                <p class="text-sm text-gray-300 mt-1.5">Giảm giá đặc biệt dành cho thành viên.</p>
                            </div>
                            <p class="text-[11px] text-gray-500 mt-4 font-mono uppercase tracking-wider">ECOM-{{ date('Y') }}</p>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
                        <div class="border border-gray-200 rounded-xl p-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Tổng đơn</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $orderStats['total'] }}</p>
                        </div>
                        <div class="border border-amber-200 rounded-xl p-4 bg-amber-50/50">
                            <p class="text-xs text-amber-600 uppercase tracking-wider">Chờ xử lý</p>
                            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $orderStats['pending'] }}</p>
                        </div>
                        <div class="border border-blue-200 rounded-xl p-4 bg-blue-50/50">
                            <p class="text-xs text-blue-600 uppercase tracking-wider">Đang giao</p>
                            <p class="text-2xl font-bold text-blue-700 mt-1">{{ $orderStats['shipping'] }}</p>
                        </div>
                        <div class="border border-emerald-200 rounded-xl p-4 bg-emerald-50/50">
                            <p class="text-xs text-emerald-600 uppercase tracking-wider">Hoàn thành</p>
                            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $orderStats['completed'] }}</p>
                        </div>
                    </div>

                    {{-- Recent Orders Table --}}
                    <div class="mb-8">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-2xl font-bold text-gray-900">Đơn hàng gần đây</h2>
                            @if($ordersPreview->count())
                                <a href="{{ route('profile.edit', ['tab' => 'orders']) }}" class="text-sm text-blue-600 font-medium hover:text-blue-800 transition">Xem tất cả đơn hàng</a>
                            @endif
                        </div>

                        @if($ordersPreview->count())
                            <div class="border border-gray-200 rounded-xl overflow-hidden">
                                <table class="w-full">
                                    <thead>
                                        <tr class="border-b border-gray-100">
                                            <th class="text-left text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3">Chi tiết đơn hàng</th>
                                            <th class="text-left text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3 hidden md:table-cell">Thời gian</th>
                                            <th class="text-left text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3 hidden sm:table-cell">Trạng thái</th>
                                            <th class="text-right text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3">Tổng tiền</th>
                                            <th class="text-right text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3 w-24"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($ordersPreview as $order)
                                            <tr class="hover:bg-gray-50/50 transition">
                                                <td class="px-5 py-4">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                        </div>
                                                        <div>
                                                            <p class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</p>
                                                            <p class="text-xs text-gray-500 mt-0.5">{{ $order->items->count() }} sản phẩm</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-5 py-4 hidden md:table-cell">
                                                    <p class="text-sm text-gray-900">{{ $order->created_at->format('d/m/Y') }}</p>
                                                    <p class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</p>
                                                </td>
                                                <td class="px-5 py-4 hidden sm:table-cell">
                                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $order->status->badgeColor() }}">{{ $order->status->label() }}</span>
                                                </td>
                                                <td class="px-5 py-4 text-right">
                                                    <p class="text-sm font-semibold text-gray-900">{{ number_format($order->total, 0, ',', '.') }}đ</p>
                                                </td>
                                                <td class="px-5 py-4 text-right">
                                                    <a href="{{ route('profile.orders.show', $order) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800">Chi tiết</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="border border-gray-200 rounded-xl p-10 text-center">
                                <p class="text-gray-500">Chưa có đơn hàng nào.</p>
                                <a href="{{ route('shop.products') }}" class="inline-flex items-center gap-1.5 mt-3 text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                                    Bắt đầu mua sắm
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- Edit Profile Form --}}
                    <div id="edit-form" class="border border-gray-200 rounded-xl overflow-hidden">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900">Thông tin cá nhân</h3>
                            <p class="text-sm text-gray-500 mt-0.5">Cập nhật thông tin hồ sơ của bạn.</p>
                        </div>
                        <form action="{{ route('profile.update') }}" method="POST" class="p-6">
                            @csrf
                            @method('PATCH')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Họ tên</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Số điện thoại</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0912 345 678" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div class="mt-6 pt-5 border-t border-gray-100 flex justify-end">
                                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">Lưu thay đổi</button>
                            </div>
                        </form>
                    </div>
                @endif

                @if($tab === 'orders')
                    <div class="flex items-center justify-between mb-6">
                        <h1 class="text-3xl font-bold text-gray-900">Đơn hàng</h1>
                    </div>

                    @if($ordersPaginated->count())
                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                            <table class="w-full table-fixed">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-gray-50/50">
                                        <th class="text-left text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3 w-[32%]">Chi tiết đơn hàng</th>
                                        <th class="text-left text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3 hidden md:table-cell">Thời gian</th>
                                        <th class="text-left text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3 hidden sm:table-cell">Trạng thái</th>
                                        <th class="text-right text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3">Tổng tiền</th>
                                        <th class="text-right text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-5 py-3 w-[180px]">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($ordersPaginated as $order)
                                        @php
                                            $canPay = $order->status === \App\Enums\OrderStatus::AWAITING_PAYMENT
                                                && $order->payment
                                                && $order->payment->status === 'pending'
                                                && $order->payment_method->isOnlineGateway();
                                        @endphp
                                        <tr class="hover:bg-gray-50/50 transition">
                                            <td class="px-5 py-4 align-top">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $order->order_number }}</p>
                                                        @php $firstItem = $order->items->first(); @endphp
                                                        @if($firstItem)
                                                            <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">{{ $firstItem->variant?->product?->name ?? $firstItem->product_name }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-5 py-4 hidden md:table-cell align-top">
                                                <p class="text-sm text-gray-900">{{ $order->created_at->format('d/m/Y') }}</p>
                                                <p class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</p>
                                            </td>
                                            <td class="px-5 py-4 hidden sm:table-cell align-top">
                                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $order->status->badgeColor() }}">{{ $order->status->label() }}</span>
                                            </td>
                                            <td class="px-5 py-4 text-right align-top">
                                                <p class="text-sm font-semibold text-gray-900 whitespace-nowrap">{{ number_format($order->total, 0, ',', '.') }}đ</p>
                                            </td>
                                            <td class="px-5 py-4 text-right align-top">
                                                <div class="flex flex-col items-end gap-1.5">
                                                    <a href="{{ route('profile.orders.show', $order) }}"
                                                       class="text-xs font-semibold text-blue-600 hover:text-blue-800 whitespace-nowrap">
                                                        Chi tiết
                                                    </a>
                                                    @if($canPay)
                                                        <a href="{{ route('checkout.retry-payment', $order) }}"
                                                           class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 whitespace-nowrap">
                                                            Thanh toán
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-6">
                            {{ $ordersPaginated->links() }}
                        </div>
                    @else
                        <div class="border border-gray-200 rounded-xl p-12 text-center">
                            <div class="w-14 h-14 rounded-xl bg-gray-100 mx-auto flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </div>
                            <p class="text-gray-700 font-semibold">Chưa có đơn hàng nào</p>
                            <p class="text-gray-500 text-sm mt-1">Hãy chọn sản phẩm và tạo đơn hàng đầu tiên.</p>
                            <a href="{{ route('shop.products') }}" class="inline-flex items-center gap-1.5 mt-4 px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">Bắt đầu mua sắm</a>
                        </div>
                    @endif
                @endif

                @if($tab === 'addresses')
                    <div class="flex items-center justify-between mb-6">
                        <h1 class="text-3xl font-bold text-gray-900">Sổ địa chỉ</h1>
                    </div>

                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
                        <div class="border border-gray-200 rounded-xl overflow-hidden">
                            <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50">
                                <h2 class="text-sm font-bold text-gray-900">Thêm địa chỉ mới</h2>
                            </div>
                            <form action="{{ route('profile.address.store') }}" method="POST" class="p-5 space-y-3">
                                @csrf
                                <div>
                                    <label class="block text-sm text-gray-600 mb-1">Người nhận</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nguyễn Văn A" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-600 mb-1">Số điện thoại</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0912 345 678" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-sm text-gray-600 mb-1">Tỉnh/Thành</label>
                                        <input type="text" name="province" value="{{ old('province') }}" required placeholder="TP. HCM" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    </div>
                                    <div>
                                        <label class="block text-sm text-gray-600 mb-1">Quận/Huyện</label>
                                        <input type="text" name="district" value="{{ old('district') }}" required placeholder="Quận 1" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-600 mb-1">Phường/Xã</label>
                                    <input type="text" name="ward" value="{{ old('ward') }}" required placeholder="Phường Bến Nghé" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-600 mb-1">Địa chỉ cụ thể</label>
                                    <input type="text" name="street" value="{{ old('street') }}" required placeholder="123 Nguyễn Huệ" class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                </div>
                                <button type="submit" class="w-full rounded-lg bg-blue-600 text-white py-2.5 text-sm font-semibold hover:bg-blue-700 transition">Thêm địa chỉ</button>
                            </form>
                        </div>

                        <div class="space-y-3">
                            <p class="text-sm text-gray-500">{{ $addresses->count() }} địa chỉ đã lưu</p>
                            @forelse($addresses as $addr)
                                <div class="border {{ $addr->is_default ? 'border-blue-300 bg-blue-50/30' : 'border-gray-200' }} rounded-xl p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <p class="text-sm font-semibold text-gray-900">{{ $addr->name }}</p>
                                                <span class="text-gray-300">|</span>
                                                <p class="text-sm text-gray-500">{{ $addr->phone }}</p>
                                                @if($addr->is_default)
                                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">Mặc định</span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">{{ $addr->full_address }}</p>
                                        </div>
                                        <div class="flex items-center gap-2 flex-shrink-0">
                                            @if(!$addr->is_default)
                                                <form action="{{ route('profile.address.default', $addr) }}" method="POST">
                                                    @csrf
                                                    <button class="px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-medium hover:bg-blue-100 transition">Mặc định</button>
                                                </form>
                                            @endif
                                            <form action="{{ route('profile.address.destroy', $addr) }}" method="POST" onsubmit="return confirm('Xóa địa chỉ này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 text-xs font-medium hover:bg-red-100 transition">Xóa</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="border border-gray-200 rounded-xl p-10 text-center">
                                    <p class="text-gray-600 font-semibold">Chưa có địa chỉ nào</p>
                                    <p class="text-gray-400 text-sm mt-1">Thêm địa chỉ để đặt hàng nhanh hơn</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif

                @if($tab === 'password')
                    <div class="flex items-center justify-between mb-6">
                        <h1 class="text-3xl font-bold text-gray-900">Đổi mật khẩu</h1>
                    </div>

                    <div class="max-w-xl border border-gray-200 rounded-xl overflow-hidden">
                        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                            <p class="text-sm text-gray-500">Mật khẩu nên có ít nhất 8 ký tự, gồm chữ hoa, chữ thường và số.</p>
                        </div>
                        <form action="{{ route('profile.password') }}" method="POST" class="p-6 space-y-4">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Mật khẩu hiện tại</label>
                                <input type="password" name="current_password" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Mật khẩu mới</label>
                                <input type="password" name="password" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Xác nhận mật khẩu mới</label>
                                <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                            </div>
                            <div class="pt-2 flex justify-end">
                                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">Cập nhật mật khẩu</button>
                            </div>
                        </form>
                    </div>
                @endif

            </main>
        </div>
    </div>
</div>
@endsection
