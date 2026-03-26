@extends('layouts.admin')
@section('title', 'Quản lý Mã giảm giá')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Mã giảm giá</h2>
        <p class="text-sm text-gray-500 mt-1">Tổng: {{ $coupons->total() }} mã</p>
    </div>
    <a href="{{ route('admin.coupons.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tạo mã giảm giá
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mã</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Loại</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Giá trị</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Đã dùng</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hết hạn</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($coupons as $coupon)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <span class="font-mono font-bold text-gray-900 bg-gray-100 px-2 py-1 rounded text-sm">{{ $coupon->code }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $coupon->type === 'percent' ? 'Phần trăm' : 'Số tiền cố định' }}
                    </td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                        {{ $coupon->type === 'percent' ? $coupon->value . '%' : number_format($coupon->value, 0, ',', '.') . '₫' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        {{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $coupon->expires_at ? $coupon->expires_at->format('d/m/Y') : '—' }}
                    </td>
                    <td class="px-6 py-4">
                        @php $valid = $coupon->isActiveAndNotExpired(); @endphp
                        <span class="px-2 py-0.5 text-xs rounded-full {{ $valid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $valid ? 'Có hiệu lực' : 'Hết hiệu lực' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm font-medium transition">Sửa</a>
                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="js-ajax-delete" data-confirm="Xóa mã này?">
                                @csrf @method('DELETE')
                                <button class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm font-medium transition">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-6 py-8 text-center text-gray-400">Chưa có mã giảm giá nào</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $coupons->links() }}</div>
@endsection
