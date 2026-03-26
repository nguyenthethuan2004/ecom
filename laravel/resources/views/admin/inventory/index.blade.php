@extends('layouts.admin')
@section('title', 'Quản lý Kho hàng')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Kho hàng</h2>
        <p class="text-sm text-gray-500 mt-1">Quản lý tồn kho theo biến thể sản phẩm</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.inventory.suppliers') }}"
           class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition text-sm font-medium">
            Nhà cung cấp
        </a>
        <a href="{{ request()->fullUrlWithQuery(['low_stock' => 1]) }}"
           class="border border-orange-300 text-orange-700 px-4 py-2 rounded-lg hover:bg-orange-50 transition text-sm font-medium">
            Sắp hết hàng
        </a>
    </div>
</div>

<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5 flex gap-3 items-end">
    <div class="flex-1">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm sản phẩm..."
               class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
    </div>
    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">Tìm</button>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sản phẩm / Biến thể</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tồn kho</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ngưỡng cảnh báo</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($inventories as $inv)
                <tr class="hover:bg-gray-50 {{ $inv->isLowStock() ? 'bg-red-50' : '' }}">
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-900">{{ $inv->productVariant->product->name }}</p>
                        <p class="text-xs text-gray-500">{{ $inv->productVariant->name }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm font-mono text-gray-600">{{ $inv->productVariant->sku }}</td>
                    <td class="px-6 py-4">
                        <span class="text-lg font-bold {{ $inv->isLowStock() ? 'text-red-600' : 'text-gray-800' }}">
                            {{ $inv->quantity }}
                        </span>
                        @if($inv->isLowStock())
                            <span class="ml-2 px-2 py-0.5 bg-red-100 text-red-700 text-xs rounded-full font-medium">Sắp hết</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $inv->low_stock_threshold }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.inventory.show', $inv) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">Xem & Nhập kho</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Không có dữ liệu kho</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $inventories->links() }}</div>
@endsection
