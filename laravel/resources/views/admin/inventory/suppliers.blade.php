@extends('layouts.admin')
@section('title', 'Nhà cung cấp')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Nhà cung cấp</h2>
        <p class="text-sm text-gray-500 mt-1">Tổng: {{ $suppliers->total() }} nhà cung cấp</p>
    </div>
    <a href="{{ route('admin.inventory.index') }}"
       class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 text-sm font-medium transition">
        ← Quay lại kho hàng
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Form thêm/sửa --}}
    <div class="xl:col-span-1">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">
                {{ isset($supplier) ? 'Sửa nhà cung cấp' : 'Thêm nhà cung cấp' }}
            </h3>
            <form action="{{ isset($supplier) ? route('admin.inventory.suppliers.update', $supplier) : route('admin.inventory.suppliers.store') }}"
                  method="POST" class="space-y-4">
                @csrf
                @if(isset($supplier)) @method('PUT') @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tên nhà cung cấp <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $supplier->name ?? '') }}" required
                           class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $supplier->email ?? '') }}"
                               class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Điện thoại</label>
                        <input type="text" name="phone" value="{{ old('phone', $supplier->phone ?? '') }}"
                               class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ</label>
                    <input type="text" name="address" value="{{ old('address', $supplier->address ?? '') }}"
                           class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ghi chú</label>
                    <textarea name="note" rows="2"
                              class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">{{ old('note', $supplier->note ?? '') }}</textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', $supplier->is_active ?? true) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="is_active" class="text-sm text-gray-700">Đang hoạt động</label>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 font-medium text-sm transition">
                        {{ isset($supplier) ? 'Cập nhật' : 'Thêm nhà cung cấp' }}
                    </button>
                    @if(isset($supplier))
                        <a href="{{ route('admin.inventory.suppliers') }}"
                           class="px-4 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-sm font-medium transition">Hủy</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Bảng danh sách --}}
    <div class="xl:col-span-2">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nhà cung cấp</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Liên hệ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nhập kho</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Trạng thái</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($suppliers as $sup)
                        <tr class="hover:bg-gray-50 {{ isset($supplier) && $supplier->id === $sup->id ? 'bg-blue-50' : '' }}">
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900">{{ $sup->name }}</p>
                                @if($sup->address)
                                    <p class="text-xs text-gray-400 mt-0.5">{{ Str::limit($sup->address, 40) }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($sup->email)
                                    <p class="text-sm text-gray-600">{{ $sup->email }}</p>
                                @endif
                                @if($sup->phone)
                                    <p class="text-sm text-gray-500">{{ $sup->phone }}</p>
                                @endif
                                @if(!$sup->email && !$sup->phone)
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-gray-800">{{ $sup->stock_movements_count }}</span>
                                <span class="text-xs text-gray-400">lần</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $sup->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $sup->is_active ? 'Hoạt động' : 'Dừng' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.inventory.suppliers.edit', $sup) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm font-medium transition">Sửa</a>
                                    <form action="{{ route('admin.inventory.suppliers.destroy', $sup) }}" method="POST"
                                          class="js-ajax-delete"
                                          data-confirm="Xóa nhà cung cấp {{ $sup->name }}?">
                                        @csrf @method('DELETE')
                                        <button class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm font-medium transition">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Chưa có nhà cung cấp nào</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $suppliers->links() }}</div>
    </div>
</div>
@endsection
