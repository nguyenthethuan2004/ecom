@extends('layouts.admin')
@section('title', 'Quản lý Menu')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Quản lý menu</h2>
        <p class="text-sm text-gray-500 mt-1">Tổng: <span id="menu-total-count">{{ $totalCount }}</span> mục menu</p>
    </div>
    <a href="{{ route('admin.menus.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2 text-sm font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Thêm menu
    </a>
</div>

@if(session('error'))
    <div class="js-auto-dismiss-alert mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm transition-opacity duration-500">{{ session('error') }}</div>
@endif

@php
    $headerParents = $parents->where('position', 'header');
    $footerParents = $parents->where('position', 'footer');
@endphp

@foreach([
    ['label' => 'Header', 'icon' => 'M3 4h18v2H3V4zm0 7h18v2H3v-2zm0 7h12v2H3v-2z', 'items' => $headerParents, 'desc' => 'Hiển thị trên thanh điều hướng chính của website'],
    ['label' => 'Footer', 'icon' => 'M3 4h12v2H3V4zm0 7h18v2H3v-2zm0 7h18v2H3v-2z', 'items' => $footerParents, 'desc' => 'Hiển thị ở phần chân trang website'],
] as $section)
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-3">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $section['icon'] }}"/>
            </svg>
            <h3 class="text-base font-semibold text-gray-700">{{ $section['label'] }}</h3>
            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $section['items']->count() }}</span>
        </div>
        <p class="text-xs text-gray-400 mb-3">{{ $section['desc'] }}</p>

        @if($section['items']->isNotEmpty())
            <div class="space-y-3">
                @foreach($section['items'] as $parent)
                    <div id="menu-item-{{ $parent->id }}" data-delete-row class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
                        <div class="flex items-center justify-between px-5 py-4 bg-gray-50/70 border-b border-gray-100">
                            <div class="min-w-0 flex items-center gap-3">
                                <span class="text-xs text-gray-400 font-mono w-6 text-center">{{ $parent->sort_order }}</span>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ $parent->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $parent->url }} &middot; {{ $parent->children->count() }} menu con</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 flex-shrink-0">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $parent->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $parent->is_active ? 'Hiển thị' : 'Ẩn' }}
                                </span>
                                <div class="flex gap-1.5">
                                    <a href="{{ route('admin.menus.edit', $parent) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm font-medium transition">Sửa</a>
                                    <form action="{{ route('admin.menus.destroy', $parent) }}" method="POST"
                                          class="js-ajax-delete"
                                          data-row-id="menu-item-{{ $parent->id }}"
                                          data-confirm="Xóa menu &quot;{{ $parent->title }}&quot;?">
                                        @csrf @method('DELETE')
                                        <button class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm font-medium transition">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        @if($parent->children->count())
                            <div class="divide-y divide-gray-50">
                                @foreach($parent->children as $child)
                                    <div id="menu-item-{{ $child->id }}" data-delete-row class="flex items-center justify-between px-5 py-3 hover:bg-gray-50/50 transition">
                                        <div class="min-w-0 pl-8 flex items-center gap-3">
                                            <span class="text-xs text-gray-400 font-mono w-6 text-center">{{ $child->sort_order }}</span>
                                            <div>
                                                <p class="text-sm font-medium text-gray-700">↳ {{ $child->title }}</p>
                                                <p class="text-xs text-gray-500">{{ $child->url }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 flex-shrink-0">
                                            <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $child->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $child->is_active ? 'Hiển thị' : 'Ẩn' }}
                                            </span>
                                            <div class="flex gap-1.5">
                                                <a href="{{ route('admin.menus.edit', $child) }}"
                                                   class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm font-medium transition">Sửa</a>
                                                <form action="{{ route('admin.menus.destroy', $child) }}" method="POST"
                                                      class="js-ajax-delete"
                                                      data-row-id="menu-item-{{ $child->id }}"
                                                      data-confirm="Xóa menu con &quot;{{ $child->title }}&quot;?">
                                                    @csrf @method('DELETE')
                                                    <button class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm font-medium transition">Xóa</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm p-6 text-center border border-dashed border-gray-200">
                <p class="text-sm text-gray-400">Chưa có menu {{ strtolower($section['label']) }} nào</p>
                <a href="{{ route('admin.menus.create') }}" class="inline-block mt-2 text-sm font-medium text-blue-600 hover:text-blue-800">+ Thêm menu</a>
            </div>
        @endif
    </div>
@endforeach
@endsection

