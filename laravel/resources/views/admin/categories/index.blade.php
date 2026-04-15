@extends('layouts.admin')
@section('title', 'Quản lý Danh mục')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Danh mục sản phẩm</h2>
        <p class="text-sm text-gray-500 mt-1">Tổng: {{ $totalCount }} danh mục</p>
    </div>
    <a href="{{ route('admin.categories.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2 text-sm font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Thêm danh mục
    </a>
</div>

@if(session('error'))
    <div class="js-auto-dismiss-alert mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm transition-opacity duration-500">{{ session('error') }}</div>
@endif

<div class="space-y-4">
    @forelse($parents as $parent)
        <div data-delete-row class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            {{-- Parent row --}}
            <div class="flex items-center justify-between px-5 py-4 bg-gray-50/70 border-b border-gray-100">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    @if($parent->image)
                        <img src="{{ $parent->image_url }}" alt="" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                            </svg>
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-gray-900">{{ $parent->name }}</p>
                        <p class="text-xs text-gray-400">{{ $parent->slug }} &middot; {{ $parent->products_count }} sản phẩm trực tiếp &middot; {{ $parent->children->count() }} danh mục con</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $parent->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $parent->is_active ? 'Hoạt động' : 'Ẩn' }}
                    </span>
                    <div class="flex gap-1.5">
                        <a href="{{ route('admin.categories.edit', $parent) }}"
                           class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm font-medium transition">Sửa</a>
                        <form action="{{ route('admin.categories.destroy', $parent) }}" method="POST"
                              class="js-ajax-delete"
                              data-confirm="Xóa danh mục &quot;{{ $parent->name }}&quot; và tất cả danh mục con?">
                            @csrf @method('DELETE')
                            <button class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm font-medium transition">Xóa</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Children rows --}}
            @if($parent->children->count())
                <div class="divide-y divide-gray-50">
                    @foreach($parent->children as $child)
                        <div data-delete-row class="flex items-center justify-between px-5 py-3 hover:bg-gray-50/50 transition">
                            <div class="flex items-center gap-3 flex-1 min-w-0 pl-8">
                                <div class="flex items-center gap-2 text-gray-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7"/></svg>
                                </div>
                                @if($child->image)
                                    <img src="{{ $child->image_url }}" alt="" class="w-8 h-8 rounded-lg object-cover flex-shrink-0">
                                @else
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-700">{{ $child->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $child->slug }} &middot; {{ $child->products_count }} sản phẩm</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $child->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $child->is_active ? 'Hoạt động' : 'Ẩn' }}
                                </span>
                                <div class="flex gap-1.5">
                                    <a href="{{ route('admin.categories.edit', $child) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm font-medium transition">Sửa</a>
                                    <form action="{{ route('admin.categories.destroy', $child) }}" method="POST"
                                          class="js-ajax-delete"
                                          data-confirm="Xóa danh mục con &quot;{{ $child->name }}&quot;?">
                                        @csrf @method('DELETE')
                                        <button class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm font-medium transition">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="px-5 py-3 text-center">
                    <p class="text-xs text-gray-400 italic">Chưa có danh mục con</p>
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-8 text-center">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
            <p class="text-gray-400">Chưa có danh mục nào</p>
            <a href="{{ route('admin.categories.create') }}" class="inline-block mt-3 text-sm font-medium text-blue-600 hover:text-blue-800">Thêm danh mục đầu tiên &rarr;</a>
        </div>
    @endforelse
</div>
@endsection
