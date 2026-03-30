@extends('layouts.admin')
@section('title', 'Thêm Sản phẩm')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">Thêm sản phẩm mới</h2>
</div>

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" x-data="productForm()">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main info --}}
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
                <h3 class="font-semibold text-gray-700 border-b pb-3">Thông tin cơ bản</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tên sản phẩm <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    @error('name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả ngắn</label>
                    <textarea name="short_description" rows="2"
                              class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('short_description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả chi tiết</label>
                    <textarea name="description" rows="6"
                              class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                </div>
            </div>

            {{-- Images --}}
            <div class="bg-white rounded-xl shadow-sm p-6 space-y-4">
                <h3 class="font-semibold text-gray-700 border-b pb-3">Hình ảnh sản phẩm</h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload từ máy</label>
                    <input type="file" name="images[]" accept="image/*" multiple
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-2">Ảnh đầu tiên (file hoặc URL) sẽ là ảnh đại diện. Tối đa 4MB mỗi file.</p>
                </div>
                <div class="border-t border-gray-100 pt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hoặc dán link ảnh (HTTPS)</label>
                    <div class="space-y-2">
                        <template x-for="(row, i) in imageUrlRows" :key="i">
                            <input type="url" :name="`image_urls[${i}]`" x-model="imageUrlRows[i]"
                                   placeholder="https://example.com/ao-thun.jpg"
                                   class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                        </template>
                    </div>
                    <button type="button" @click="imageUrlRows.push('')"
                            class="mt-2 text-sm text-blue-600 hover:text-blue-800 font-medium">+ Thêm dòng URL</button>
                    <div class="mt-3 flex items-start gap-2">
                        <input type="hidden" name="download_remote_images" value="0">
                        <input type="checkbox" name="download_remote_images" id="download_remote_images" value="1" checked
                               class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="download_remote_images" class="text-sm text-gray-600">
                            <span class="font-medium text-gray-800">Tải ảnh về máy chủ</span> (khuyến nghị): lưu vào <code class="text-xs bg-gray-100 px-1 rounded">storage/app/public/products/</code>, hiển thị qua <code class="text-xs bg-gray-100 px-1 rounded">/storage/...</code>.
                            Bỏ chọn nếu muốn lưu nguyên URL ngoài (link phải ngắn hơn 255 ký tự).
                        </label>
                    </div>
                </div>
            </div>

            {{-- Attributes --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="font-semibold text-gray-700">Thuộc tính sản phẩm</h3>
                    <button type="button" @click="addAttribute()"
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Thêm thuộc tính
                    </button>
                </div>
                <div class="space-y-3">
                    <template x-for="(attr, i) in attributes" :key="i">
                        <div class="flex gap-3 items-start">
                            <input type="text" :name="`attributes[${i}][name]`" x-model="attr.name"
                                   placeholder="Tên (VD: Chất liệu)"
                                   class="flex-1 border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            <input type="text" :name="`attributes[${i}][value]`" x-model="attr.value"
                                   placeholder="Giá trị (VD: Cotton)"
                                   class="flex-1 border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            <button type="button" @click="attributes.splice(i, 1)"
                                    class="text-red-400 hover:text-red-600 mt-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                    <p x-show="attributes.length === 0" class="text-sm text-gray-400">Chưa có thuộc tính nào</p>
                </div>
            </div>

            {{-- Variants --}}
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center border-b pb-3 mb-4">
                    <h3 class="font-semibold text-gray-700">Biến thể & Tồn kho</h3>
                    <button type="button" @click="addVariant()"
                            class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Thêm biến thể
                    </button>
                </div>
                <div class="space-y-4">
                    <template x-for="(v, i) in variants" :key="i">
                        <div class="border border-gray-200 rounded-lg p-4 grid grid-cols-2 md:grid-cols-4 gap-3">
                            <div>
                                <label class="text-xs font-medium text-gray-500">Tên biến thể *</label>
                                <input type="text" :name="`variants[${i}][name]`" x-model="v.name"
                                       placeholder="VD: Size M - Đỏ"
                                       class="mt-1 w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-500">SKU</label>
                                <input type="text" :name="`variants[${i}][sku]`" x-model="v.sku"
                                       class="mt-1 w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-500">Giá bán (₫) *</label>
                                <input type="number" :name="`variants[${i}][price]`" x-model="v.price" min="0"
                                       class="mt-1 w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-500">Giá vốn (₫)</label>
                                <input type="number" :name="`variants[${i}][cost_price]`" x-model="v.cost_price" min="0"
                                       class="mt-1 w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-gray-500">Tồn kho ban đầu</label>
                                <input type="number" :name="`variants[${i}][quantity]`" x-model="v.quantity" min="0"
                                       class="mt-1 w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                                <p class="text-xs text-gray-400 mt-1">Chỉ dùng khi tạo mới để set tồn ban đầu. Sau đó mọi tăng/giảm phải qua module Kho hàng.</p>
                            </div>
                            <div class="md:col-span-3">
                                <label class="text-xs font-medium text-gray-500">Ảnh biến thể</label>
                                <input type="file" :name="`variants[${i}][image]`" accept="image/*"
                                       class="mt-1 block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="text-xs text-gray-400 mt-1">Tuỳ chọn: ảnh đại diện cho biến thể (ví dụ: màu sắc).</p>
                            </div>
                            <div class="md:col-span-4 flex items-end justify-end">
                                <button type="button" @click="variants.splice(i, 1)"
                                        class="text-red-500 hover:text-red-700 text-sm flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Xóa biến thể
                                </button>
                            </div>
                        </div>
                    </template>
                    <p x-show="variants.length === 0" class="text-sm text-gray-400">Chưa có biến thể nào. Nhấn "Thêm biến thể" để thêm.</p>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-5">
            <div class="bg-white rounded-xl shadow-sm p-6 space-y-5">
                <h3 class="font-semibold text-gray-700 border-b pb-3">Phân loại & Giá</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Danh mục</label>
                    <select name="category_id" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <option value="">— Chọn danh mục —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Thương hiệu</label>
                    <select name="brand_id" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <option value="">— Chọn thương hiệu —</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Giá cơ bản (₫) <span class="text-red-500">*</span></label>
                    <input type="number" name="base_price" value="{{ old('base_price', 0) }}" min="0" required
                           class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-400 mt-1">Giá hiển thị khi chưa chọn biến thể</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Giá vốn (₫)</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price', 0) }}" min="0"
                           class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 space-y-3">
                <h3 class="font-semibold text-gray-700 border-b pb-3">Tùy chọn</h3>
                <div class="flex items-center justify-between">
                    <label for="is_active" class="text-sm text-gray-700">Đang bán</label>
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                </div>
                <div class="flex items-center justify-between">
                    <label for="is_featured" class="text-sm text-gray-700">Sản phẩm nổi bật</label>
                    <input type="checkbox" name="is_featured" id="is_featured" value="1"
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition font-medium">
                Lưu sản phẩm
            </button>
            <a href="{{ route('admin.products.index') }}" class="block w-full text-center py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-50 transition font-medium text-sm">
                Hủy
            </a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function productForm() {
    return {
        attributes: [],
        variants: [],
        imageUrlRows: [''],
        addAttribute() {
            this.attributes.push({ name: '', value: '' });
        },
        addVariant() {
            this.variants.push({ name: '', sku: '', price: 0, cost_price: 0, quantity: 0 });
        }
    }
}
</script>
@endpush
