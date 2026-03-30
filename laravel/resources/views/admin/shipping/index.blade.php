@extends('layouts.admin')
@section('title', 'Quản lý Vận chuyển')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Phương thức vận chuyển</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Add method form --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4">Thêm phương thức vận chuyển</h3>
        <form action="{{ route('admin.shipping.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tên phương thức *</label>
                <input type="text" name="name" required placeholder="VD: Giao hàng tiêu chuẩn"
                       class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mã (code) *</label>
                <input type="text" name="code" required placeholder="VD: standard"
                       class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
                <textarea name="description" rows="2"
                          class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phí cơ bản (₫)</label>
                <input type="number" name="base_fee" value="0" min="0"
                       class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                <p class="text-xs text-gray-400 mt-1">Áp dụng nếu tỉnh/thành không có phí riêng</p>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-blue-600">
                <label class="text-sm text-gray-700">Đang hoạt động</label>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg text-sm hover:bg-blue-700 font-medium">
                Thêm phương thức
            </button>
        </form>
    </div>

    {{-- Existing methods --}}
    <div class="space-y-4">
        @forelse($methods as $method)
            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $method->name }}</h4>
                        <p class="text-xs text-gray-400 font-mono">{{ $method->code }}</p>
                        @if($method->description)<p class="text-sm text-gray-500 mt-1">{{ $method->description }}</p>@endif
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 text-xs rounded-full {{ $method->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $method->is_active ? 'Hoạt động' : 'Tắt' }}
                        </span>
                        <form action="{{ route('admin.shipping.destroy', $method) }}" method="POST" class="js-ajax-delete" data-confirm="Xóa phương thức này?">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 text-xs font-medium">Xóa</button>
                        </form>
                    </div>
                </div>

                <details class="mt-3">
                    <summary class="cursor-pointer text-xs font-medium text-blue-600 hover:text-blue-800">Chỉnh sửa phương thức</summary>
                    <form action="{{ route('admin.shipping.update', $method) }}" method="POST" class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3">
                        @csrf @method('PUT')

                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Tên phương thức *</label>
                            <input type="text" name="name" required value="{{ $method->name }}"
                                   class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Mô tả</label>
                            <textarea name="description" rows="2"
                                      class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">{{ $method->description }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Phí cơ bản (₫)</label>
                            <input type="number" name="base_fee" min="0" value="{{ (float) $method->base_fee }}"
                                   class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>

                        <div class="flex items-end">
                            <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="is_active" value="1" @checked($method->is_active)
                                       class="rounded border-gray-300 text-blue-600">
                                Đang hoạt động
                            </label>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg text-sm hover:bg-blue-700 font-medium">
                                Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </details>

                <div class="flex justify-between text-sm mb-3">
                    <span class="text-gray-500">Phí cơ bản:</span>
                    <span class="font-medium text-gray-800">{{ number_format($method->base_fee, 0, ',', '.') }}₫</span>
                </div>

                {{-- Fee by province --}}
                <div class="border-t pt-3">
                    <p class="text-xs font-medium text-gray-500 mb-2">Phí theo tỉnh/thành ({{ $method->fees_count ?? $method->fees->count() }} tỉnh)</p>
                    <form action="{{ route('admin.shipping.fees.store', $method) }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="province" placeholder="Tỉnh/thành" required
                               class="flex-1 border-gray-300 rounded-lg text-xs focus:ring-blue-500 focus:border-blue-500">
                        <input type="number" name="fee" placeholder="Phí (₫)" min="0" required
                               class="w-28 border-gray-300 rounded-lg text-xs focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit" class="bg-gray-700 text-white px-3 py-1 rounded-lg text-xs hover:bg-gray-800">Thêm</button>
                    </form>

                    @if(($method->fees_count ?? $method->fees->count()) > 0)
                        <div class="mt-3 space-y-2">
                            @foreach($method->fees as $fee)
                                <div data-delete-row class="px-3 py-2 rounded-lg bg-gray-50 border border-gray-100">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-gray-700 truncate">{{ $fee->province }}</p>
                                        </div>
                                        <div class="flex items-center gap-3 flex-shrink-0">
                                            <span class="text-xs font-semibold text-gray-900">{{ number_format($fee->fee, 0, ',', '.') }}₫</span>

                                            <details>
                                                <summary class="cursor-pointer text-blue-600 hover:text-blue-800 text-xs font-medium">Sửa</summary>
                                                <form action="{{ route('admin.shipping.fees.update', [$method, $fee]) }}" method="POST" class="mt-2 grid grid-cols-1 md:grid-cols-3 gap-2">
                                                    @csrf @method('PUT')
                                                    <input type="text" name="province" required value="{{ $fee->province }}"
                                                           class="md:col-span-2 border-gray-300 rounded-lg text-xs focus:ring-blue-500 focus:border-blue-500">
                                                    <input type="number" name="fee" min="0" required value="{{ (float) $fee->fee }}"
                                                           class="border-gray-300 rounded-lg text-xs focus:ring-blue-500 focus:border-blue-500">
                                                    <button type="submit" class="md:col-span-3 bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs hover:bg-blue-700 font-medium">
                                                        Cập nhật
                                                    </button>
                                                </form>
                                            </details>

                                            <form action="{{ route('admin.shipping.fees.destroy', [$method, $fee]) }}" method="POST"
                                                  class="js-ajax-delete"
                                                  data-confirm="Xóa phí vận chuyển của &quot;{{ $fee->province }}&quot;?">
                                                @csrf @method('DELETE')
                                                <button class="text-red-500 hover:text-red-700 text-xs font-medium">Xóa</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-gray-400 mt-2 italic">Chưa có phí riêng theo tỉnh/thành</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl p-8 text-center text-gray-400">Chưa có phương thức vận chuyển</div>
        @endforelse
    </div>
</div>
@endsection
