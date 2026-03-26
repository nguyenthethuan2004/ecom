@extends('layouts.shop')

@section('title', $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Trang chủ</a>
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        <a href="{{ route('shop.products') }}" class="hover:text-blue-600 transition">Sản phẩm</a>
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        @if($category->parent)
            <a href="{{ route('shop.category', $category->parent->slug) }}" class="hover:text-blue-600 transition">{{ $category->parent->name }}</a>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        @endif
        <span class="text-gray-900 font-medium">{{ $category->name }}</span>
    </nav>

    {{-- Category Header --}}
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-8 mb-8 text-white">
        <h1 class="text-2xl md:text-3xl font-bold">{{ $category->name }}</h1>
        @if($category->description)
            <p class="mt-2 text-blue-100 max-w-2xl">{{ $category->description }}</p>
        @endif
        <p class="mt-3 text-sm text-blue-200">{{ $category->products_count }} sản phẩm</p>
    </div>

    {{-- Subcategories --}}
    @if($subcategories->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-8">
            @foreach($subcategories as $sub)
                <a href="{{ route('shop.category', $sub->slug) }}"
                   class="flex items-center gap-2 bg-white border border-gray-100 rounded-lg px-4 py-3 hover:border-blue-200 hover:shadow-sm transition group">
                    <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-blue-600 transition">{{ $sub->name }}</span>
                    <span class="text-xs text-gray-400 ml-auto">({{ $sub->products_count }})</span>
                </a>
            @endforeach
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Sidebar --}}
        <aside class="lg:w-64 flex-shrink-0">
            {{-- Brands in this category --}}
            @if($brands->count())
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Thương hiệu</h3>
                    <ul class="space-y-1.5">
                        @foreach($brands as $brand)
                            <li>
                                <a href="{{ route('shop.products', ['category' => $category->slug, 'brand' => $brand->slug]) }}"
                                   class="text-sm py-1 flex items-center justify-between text-gray-600 hover:text-blue-600 transition">
                                    <span>{{ $brand->name }}</span>
                                    <span class="text-xs text-gray-400">({{ $brand->products_count }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>

        {{-- Products --}}
        <div class="flex-1">
            @if($products->count())
                <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                    @foreach($products as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-xl border border-gray-100">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Chưa có sản phẩm</h3>
                    <p class="text-gray-500 text-sm">Danh mục này chưa có sản phẩm nào</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
