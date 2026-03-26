@php
    $isEdit = isset($menu);
@endphp

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tiêu đề menu <span class="text-red-500">*</span></label>
            <input type="text" name="title" required
                   value="{{ old('title', $menu->title ?? '') }}"
                   class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            @error('title')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Đường dẫn (URL) <span class="text-red-500">*</span></label>
            <input type="text" name="url" required
                   placeholder="/san-pham hoặc https://..."
                   value="{{ old('url', $menu->url ?? '') }}"
                   class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            @error('url')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Vị trí <span class="text-red-500">*</span></label>
            <select name="position" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="header" @selected(old('position', $menu->position ?? 'header') === 'header')>Header</option>
                <option value="footer" @selected(old('position', $menu->position ?? 'header') === 'footer')>Footer</option>
            </select>
            @error('position')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Menu cha</label>
            <select name="parent_id" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Không có --</option>
                @foreach($parents as $parent)
                    <option value="{{ $parent->id }}" @selected((string) old('parent_id', $menu->parent_id ?? '') === (string) $parent->id)>
                        [{{ strtoupper($parent->position) }}] {{ $parent->title }}
                    </option>
                @endforeach
            </select>
            @error('parent_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Thứ tự</label>
            <input type="number" name="sort_order" min="0"
                   value="{{ old('sort_order', $menu->sort_order ?? 0) }}"
                   class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            @error('sort_order')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-6 pt-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $menu->is_active ?? true))
                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            Hiển thị menu
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="open_in_new_tab" value="1"
                   @checked(old('open_in_new_tab', $menu->open_in_new_tab ?? false))
                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            Mở ở tab mới
        </label>
    </div>

    <div class="pt-4 border-t border-gray-100 flex items-center gap-3">
        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm font-medium">
            {{ $isEdit ? 'Cập nhật menu' : 'Tạo menu' }}
        </button>
        <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition">
            Quay lại
        </a>
    </div>
</div>

