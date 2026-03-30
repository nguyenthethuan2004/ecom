@extends('layouts.admin')
@section('title', 'Chi tiết kho hàng')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.inventory.index') }}" class="text-gray-500 hover:text-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">{{ $inventory->productVariant->product->name }}</h2>
        <p class="text-sm text-gray-500">{{ $inventory->productVariant->name }} — SKU: {{ $inventory->productVariant->sku }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6 text-center">
        <p class="text-sm text-gray-500 mb-1">Tồn kho hiện tại</p>
        <p class="text-4xl font-bold {{ $inventory->isLowStock() ? 'text-red-600' : 'text-blue-600' }}">
            {{ $inventory->quantity }}
        </p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 text-center">
        <p class="text-sm text-gray-500 mb-1">Ngưỡng cảnh báo</p>
        <p class="text-4xl font-bold text-orange-500">{{ $inventory->low_stock_threshold }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 text-center">
        <p class="text-sm text-gray-500 mb-1">Giá bán</p>
        <p class="text-2xl font-bold text-gray-800">{{ number_format($inventory->productVariant->price, 0, ',', '.') }}₫</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Add stock form --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Nhập / Điều chỉnh kho</h3>
        <form action="{{ route('admin.inventory.add-stock', $inventory) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Loại giao dịch</label>
                <select name="type" class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="import">Nhập kho (+)</option>
                    <option value="return">Nhập hàng trả về (+)</option>
                    <option value="export">Xuất kho (-)</option>
                    <option value="adjustment">Điều chỉnh (+)</option>
                </select>
                <p class="text-xs text-gray-400 mt-1">Không cho phép giảm tồn trực tiếp trong màn sửa sản phẩm. Giảm tồn phải qua &quot;Xuất kho&quot; hoặc khi phát sinh đơn hàng.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Số lượng *</label>
                <input type="number" name="quantity" min="1" required
                       class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nhà cung cấp</label>
                <select name="supplier_id" class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">— Không có —</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Giá nhập (₫)</label>
                <input type="number" name="unit_cost" min="0" step="1000"
                       class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ghi chú</label>
                <textarea name="note" rows="2" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                Cập nhật kho
            </button>
        </form>
    </div>

    {{-- Movement history --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Lịch sử giao dịch</h3>
        <div class="space-y-3 max-h-96 overflow-y-auto">
            @forelse($movements as $mov)
                <div class="flex items-start gap-3 pb-3 border-b border-gray-100 last:border-0">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0
                        {{ in_array($mov->type?->value, ['import','return']) ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                        {{ in_array($mov->type?->value, ['import','return']) ? '+' : '~' }}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-800">
                            {{ $mov->type?->label() }} — <span class="font-bold">{{ $mov->quantity }} đơn vị</span>
                        </p>
                        @if($mov->supplier)
                            <p class="text-xs text-gray-500">NCC: {{ $mov->supplier->name }}</p>
                        @endif
                        @if($mov->note)
                            <p class="text-xs text-gray-500 italic">{{ $mov->note }}</p>
                        @endif
                        <p class="text-xs text-gray-400">{{ $mov->created_at->format('d/m/Y H:i') }} • {{ $mov->user?->name ?? 'Hệ thống' }}</p>
                    </div>
                    @if($mov->unit_cost)
                        <p class="text-xs text-gray-600 flex-shrink-0">{{ number_format($mov->unit_cost, 0, ',', '.') }}₫/cái</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-gray-400 text-center py-4">Chưa có lịch sử giao dịch</p>
            @endforelse
        </div>
        <div class="mt-3">{{ $movements->links() }}</div>
    </div>
</div>
@endsection
