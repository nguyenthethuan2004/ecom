@extends('layouts.admin')
@section('title', 'Chi tiết Người dùng')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="space-y-5">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="text-center mb-5">
                <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-3xl mx-auto mb-3">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <h3 class="font-semibold text-gray-800">{{ $user->name }}</h3>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Điện thoại</span><span>{{ $user->phone ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Vai trò</span>
                    <span class="font-medium">
                        {{ $user->role instanceof \App\Enums\UserRole ? $user->role->label() : $user->role }}
                    </span>
                </div>
                <div class="flex justify-between"><span class="text-gray-500">Trạng thái</span>
                    <span class="{{ $user->is_active ? 'text-green-600' : 'text-red-600' }} font-medium">
                        {{ $user->is_active ? 'Hoạt động' : 'Bị khóa' }}
                    </span>
                </div>
                <div class="flex justify-between"><span class="text-gray-500">Ngày đăng ký</span><span>{{ $user->created_at->format('d/m/Y') }}</span></div>
            </div>
        </div>

        {{-- Update role --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-3">Phân quyền</h3>
            <form action="{{ route('admin.users.update-role', $user) }}" method="POST" class="space-y-3">
                @csrf
                <select name="role" class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="customer" {{ ($user->role instanceof \App\Enums\UserRole ? $user->role->value : $user->role) === 'customer' ? 'selected' : '' }}>Khách hàng</option>
                    <option value="staff" {{ ($user->role instanceof \App\Enums\UserRole ? $user->role->value : $user->role) === 'staff' ? 'selected' : '' }}>Nhân viên</option>
                    <option value="admin" {{ ($user->role instanceof \App\Enums\UserRole ? $user->role->value : $user->role) === 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                </select>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg text-sm hover:bg-blue-700">Cập nhật vai trò</button>
            </form>
        </div>
    </div>

    {{-- Orders --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Lịch sử đơn hàng</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                        <th class="pb-2">Mã đơn</th>
                        <th class="pb-2 text-right">Tổng tiền</th>
                        <th class="pb-2">Trạng thái</th>
                        <th class="pb-2">Ngày đặt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($user->orders as $order)
                        <tr>
                            <td class="py-2">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline text-sm font-mono">{{ $order->order_number }}</a>
                            </td>
                            <td class="py-2 text-sm font-semibold text-right text-gray-800">{{ number_format($order->total, 0, ',', '.') }}₫</td>
                            <td class="py-2">
                                @if($order->status instanceof \App\Enums\OrderStatus)
                                    <span class="px-2 py-0.5 text-xs rounded-full {{ $order->status->badgeColor() }}">{{ $order->status->label() }}</span>
                                @endif
                            </td>
                            <td class="py-2 text-xs text-gray-500">{{ $order->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-center text-gray-400 text-sm">Chưa có đơn hàng</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
