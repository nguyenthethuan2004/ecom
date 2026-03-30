@extends('layouts.admin')
@section('title', $product->name)

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">{{ $product->name }}</h2>
    <a href="{{ route('admin.products.edit', $product) }}"
       class="ml-auto bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Chỉnh sửa</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-5">
        {{-- Images --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Hình ảnh</h3>
            <div class="flex flex-wrap gap-3">
                @forelse($product->images as $image)
                    <div class="relative">
                        <img src="{{ $image->image_url }}" alt=""
                             class="w-24 h-24 rounded-lg object-cover border {{ $image->is_primary ? 'border-blue-400 border-2' : 'border-gray-200' }}">
                        @if($image->is_primary)
                            <span class="absolute -top-1 -right-1 bg-blue-600 text-white text-xs px-1 rounded">Chính</span>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Chưa có ảnh</p>
                @endforelse
            </div>
        </div>

        {{-- Variants & Inventory --}}
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Biến thể & Tồn kho</h3>
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                        <th class="pb-2">Biến thể</th>
                        <th class="pb-2">SKU</th>
                        <th class="pb-2">Giá bán</th>
                        <th class="pb-2">Tồn kho</th>
                        <th class="pb-2">Trạng thái</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($product->variants as $variant)
                        <tr>
                            <td class="py-2 text-sm font-medium text-gray-800">{{ $variant->name }}</td>
                            <td class="py-2 text-sm text-gray-500 font-mono">{{ $variant->sku }}</td>
                            <td class="py-2 text-sm font-semibold text-gray-800">{{ number_format($variant->price, 0, ',', '.') }}₫</td>
                            <td class="py-2">
                                <span class="text-sm font-medium {{ $variant->inventory?->isLowStock() ? 'text-red-600' : 'text-gray-800' }}">
                                    {{ $variant->inventory?->quantity ?? 0 }}
                                </span>
                                @if($variant->inventory?->isLowStock())
                                    <span class="text-xs text-red-500 ml-1">Sắp hết</span>
                                @endif
                            </td>
                            <td class="py-2">
                                <span class="px-2 py-0.5 text-xs rounded-full {{ $variant->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $variant->is_active ? 'Đang bán' : 'Ẩn' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-gray-400 text-sm">Chưa có biến thể</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Attributes --}}
        @if($product->attributes->isNotEmpty())
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Thuộc tính</h3>
            <dl class="grid grid-cols-2 gap-3">
                @foreach($product->attributes as $attr)
                    <div><dt class="text-xs font-medium text-gray-500">{{ $attr->name }}</dt><dd class="text-sm text-gray-800">{{ $attr->value }}</dd></div>
                @endforeach
            </dl>
        </div>
        @endif
    </div>

    {{-- Sidebar Info --}}
    <div class="space-y-5">
        <div class="bg-white rounded-xl shadow-sm p-6 space-y-3">
            <h3 class="font-semibold text-gray-700 border-b pb-3">Thông tin</h3>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Danh mục</span><span class="font-medium">{{ $product->category?->name ?? '—' }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Thương hiệu</span><span class="font-medium">{{ $product->brand?->name ?? '—' }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Giá cơ bản</span><span class="font-semibold text-blue-600">{{ number_format($product->base_price, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Giá vốn</span><span class="font-medium">{{ number_format($product->cost_price, 0, ',', '.') }}₫</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Trạng thái</span>
                <span class="px-2 py-0.5 text-xs font-medium rounded-full {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                    {{ $product->is_active ? 'Đang bán' : 'Ẩn' }}
                </span>
            </div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Lượt xem</span><span class="font-medium">{{ number_format($product->views, 0, '.', ',') }}</span></div>
            <div class="flex justify-between text-sm"><span class="text-gray-500">Ngày tạo</span><span>{{ $product->created_at->format('d/m/Y') }}</span></div>
        </div>
    </div>
</div>
@endsection
