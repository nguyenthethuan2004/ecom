@extends('layouts.admin')
@section('title', 'Thêm Cấu hình Thuế')

@section('content')
<div class="max-w-5xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.taxes.index') }}" class="text-gray-500 hover:text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Thêm cấu hình thuế</h2>
    </div>

    <form action="{{ route('admin.taxes.store') }}" method="POST" class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tên thuế *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="VD: VAT 10%"
                   class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tỷ lệ thuế (0–1) *</label>
            <input type="number" name="rate" value="{{ old('rate', '0.1') }}" min="0" max="1" step="0.01" required
                   class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            <p class="text-xs text-gray-400 mt-1">VD: nhập 0.1 = 10%, nhập 0.05 = 5%</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Áp dụng cho danh mục</label>
            <select name="category_id" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                <option value="">Tất cả danh mục</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-blue-600">
            <label class="text-sm text-gray-700">Đang áp dụng</label>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">Lưu</button>
            <a href="{{ route('admin.taxes.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Hủy</a>
        </div>
    </form>
</div>
@endsection
