@extends('layouts.shop')

@section('title', 'Sản phẩm')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Trang chủ</a>
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        <span class="text-gray-900 font-medium">Sản phẩm</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        {{-- Sidebar Filters --}}
        <aside class="lg:w-64 flex-shrink-0" x-data="{ showFilters: false }">
            <button @click="showFilters = !showFilters" class="lg:hidden w-full flex items-center justify-between bg-white p-3 rounded-lg border mb-4">
                <span class="font-medium text-sm">Bộ lọc</span>
                <svg class="w-5 h-5 transition-transform" :class="showFilters && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div :class="showFilters ? 'block' : 'hidden lg:block'" class="space-y-6">
                {{-- Categories --}}
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Danh mục</h3>
                    <ul class="space-y-1.5">
                        <li>
                            <a href="{{ route('shop.products', request()->except('category', 'page')) }}"
                               class="text-sm py-1 block {{ !request('category') ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600' }} transition">
                                Tất cả
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('shop.products', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
                                   class="text-sm py-1 flex items-center justify-between {{ request('category') == $cat->slug ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600' }} transition">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-xs text-gray-400">({{ $cat->products_count }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Brands --}}
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Thương hiệu</h3>
                    <ul class="space-y-1.5">
                        @foreach($brands as $brand)
                            <li>
                                <a href="{{ route('shop.products', array_merge(request()->except('page'), ['brand' => $brand->slug])) }}"
                                   class="text-sm py-1 flex items-center justify-between {{ request('brand') == $brand->slug ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600' }} transition">
                                    <span>{{ $brand->name }}</span>
                                    <span class="text-xs text-gray-400">({{ $brand->products_count }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Price Range --}}
                <div class="bg-white rounded-xl border border-gray-100 p-5"
                     x-data="{
                        selected: '{{ request('min_price') }}_{{ request('max_price') }}' || '_',
                        customMin: '{{ request('min_price') }}',
                        customMax: '{{ request('max_price') }}',
                        useCustom: false,
                        select(min, max) {
                            this.selected = min + '_' + max;
                            this.customMin = min;
                            this.customMax = max;
                            this.useCustom = false;
                        },
                        apply() {
                            let params = new URLSearchParams(window.location.search);
                            params.delete('min_price');
                            params.delete('max_price');
                            params.delete('page');
                            if (this.customMin) params.set('min_price', this.customMin);
                            if (this.customMax) params.set('max_price', this.customMax);
                            window.location.href = '{{ route('shop.products') }}' + '?' + params.toString();
                        }
                     }">
                    <h3 class="font-semibold text-gray-900 text-sm mb-3">Khoảng giá</h3>
                    @php
                        $currentKey = request('min_price') . '_' . request('max_price');
                        $priceRanges = [
                            ['label' => 'Tất cả', 'min' => '', 'max' => ''],
                            ['label' => 'Dưới 10 triệu', 'min' => '', 'max' => '10000000'],
                            ['label' => 'Từ 10 - 15 triệu', 'min' => '10000000', 'max' => '15000000'],
                            ['label' => 'Từ 15 - 20 triệu', 'min' => '15000000', 'max' => '20000000'],
                            ['label' => 'Từ 20 - 25 triệu', 'min' => '20000000', 'max' => '25000000'],
                            ['label' => 'Từ 25 - 30 triệu', 'min' => '25000000', 'max' => '30000000'],
                            ['label' => 'Trên 30 triệu', 'min' => '30000000', 'max' => ''],
                        ];
                    @endphp
                    <ul class="space-y-1">
                        @foreach($priceRanges as $range)
                            <li>
                                <button type="button"
                                        @click="select('{{ $range['min'] }}', '{{ $range['max'] }}')"
                                        class="flex items-center gap-2.5 py-1.5 text-sm w-full text-left transition group"
                                        :class="selected === '{{ $range['min'] }}_{{ $range['max'] }}' ? 'text-blue-600 font-medium' : 'text-gray-600 hover:text-blue-600'">
                                    <span class="w-4 h-4 rounded border-2 flex items-center justify-center flex-shrink-0 transition"
                                          :class="selected === '{{ $range['min'] }}_{{ $range['max'] }}' ? 'border-blue-600 bg-blue-600' : 'border-gray-300 group-hover:border-blue-400'">
                                        <svg x-show="selected === '{{ $range['min'] }}_{{ $range['max'] }}'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </span>
                                    {{ $range['label'] }}
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-xs text-gray-500 mb-2">Hoặc nhập khoảng giá:</p>
                        <div class="flex items-center gap-1.5">
                            <input type="text" x-model="customMin" @input="useCustom = true; selected = ''" placeholder="Từ"
                                   class="w-full border border-gray-200 rounded-lg text-sm px-2.5 py-1.5 focus:ring-blue-500 focus:border-blue-500 text-right">
                            <span class="text-gray-400 text-xs flex-shrink-0">~</span>
                            <input type="text" x-model="customMax" @input="useCustom = true; selected = ''" placeholder="Đến"
                                   class="w-full border border-gray-200 rounded-lg text-sm px-2.5 py-1.5 focus:ring-blue-500 focus:border-blue-500 text-right">
                        </div>
                        <button @click="apply()" type="button"
                                class="w-full mt-2 bg-blue-600 text-white text-sm font-medium py-2 rounded-lg hover:bg-blue-700 transition">
                            Áp dụng
                        </button>
                    </div>
                </div>

                @if(request()->hasAny(['category', 'brand', 'min_price', 'max_price', 'q']))
                    <a href="{{ route('shop.products') }}" class="block text-center text-sm text-red-500 hover:text-red-700 transition font-medium">
                        Xóa bộ lọc
                    </a>
                @endif
            </div>
        </aside>

        {{-- Products Grid --}}
        <div class="flex-1">
            {{-- Sort Bar --}}
            <div class="flex flex-wrap items-center justify-between bg-white rounded-xl border border-gray-100 p-4 mb-6">
                <p class="text-sm text-gray-500">
                    Hiển thị <span class="font-semibold text-gray-900">{{ $products->total() }}</span> sản phẩm
                    @if(request('q'))
                        cho "<span class="font-semibold text-gray-900">{{ request('q') }}</span>"
                    @endif
                </p>
                <div class="flex items-center gap-2 mt-2 sm:mt-0">
                    <span class="text-sm text-gray-500">Sắp xếp:</span>
                    <select onchange="window.location.href=this.value" class="border border-gray-200 rounded-lg text-sm px-3 py-1.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        @php
                            $sorts = ['newest' => 'Mới nhất', 'price_asc' => 'Giá tăng dần', 'price_desc' => 'Giá giảm dần', 'popular' => 'Phổ biến', 'name' => 'Tên A-Z'];
                        @endphp
                        @foreach($sorts as $key => $label)
                            <option value="{{ route('shop.products', array_merge(request()->except('page'), ['sort' => $key])) }}" {{ request('sort', 'newest') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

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
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Không tìm thấy sản phẩm</h3>
                    <p class="text-gray-500 text-sm">Thử thay đổi bộ lọc hoặc tìm kiếm với từ khóa khác</p>
                    <a href="{{ route('shop.products') }}" class="inline-block mt-4 text-sm font-medium text-blue-600 hover:text-blue-800 transition">Xem tất cả sản phẩm &rarr;</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
