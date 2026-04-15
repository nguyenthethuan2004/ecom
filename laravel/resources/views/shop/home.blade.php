@extends('layouts.shop')

@section('title', 'Trang chủ')

@section('content')
    {{-- Hero Banner --}}
    <section class="relative bg-gradient-to-r from-rose-600 via-fuchsia-600 to-indigo-700 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/></pattern></defs>
                <rect width="100" height="100" fill="url(#grid)"/>
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24 relative">
            <div class="max-w-2xl">
                <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight">
                    Thời trang cho mọi phong cách<br>
                    <span class="text-rose-100">Quần áo · Giày · Phụ kiện</span>
                </h1>
                <p class="mt-4 text-lg text-white/90 max-w-lg">
                    Bộ sưu tập nam, nữ, trẻ em cập nhật theo mùa. Chất vải thoáng, form chuẩn — giao nhanh, đổi size trong 30 ngày.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('shop.products') }}" class="bg-white text-rose-700 font-semibold px-6 py-3 rounded-full hover:bg-rose-50 transition shadow-lg">
                        Xem bộ sưu tập
                    </a>
                    <a href="{{ route('shop.products', ['sort' => 'popular']) }}" class="border-2 border-white text-white font-semibold px-6 py-3 rounded-full hover:bg-white/10 transition">
                        Bán chạy nhất
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Danh mục sản phẩm</h2>
            <a href="{{ route('shop.products') }}" class="text-sm font-medium text-rose-600 hover:text-rose-800 transition">Xem tất cả &rarr;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($categories as $cat)
                <a href="{{ route('shop.category', $cat->slug) }}"
                   class="group flex flex-col items-center p-5 bg-white rounded-xl border border-gray-100 hover:border-rose-200 hover:shadow-md transition-all duration-200">
                    <div class="w-14 h-14 bg-rose-50 rounded-xl flex items-center justify-center group-hover:bg-rose-100 transition mb-3">
                        <svg class="w-7 h-7 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-800 text-center group-hover:text-rose-600 transition">{{ $cat->name }}</h3>
                    <span class="text-xs text-gray-400 mt-1">{{ $cat->products_count }} sản phẩm</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured Products --}}
    @if($featuredProducts->count())
        <section class="bg-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Sản phẩm nổi bật</h2>
                        <p class="text-sm text-gray-500 mt-1">Được yêu thích và bán chạy nhất</p>
                    </div>
                    <a href="{{ route('shop.products', ['featured' => 1]) }}" class="text-sm font-medium text-rose-600 hover:text-rose-800 transition">Xem tất cả &rarr;</a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($featuredProducts as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    {{-- Personalized Recommendations --}}
    @if(isset($recommendedProducts) && $recommendedProducts->count())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Dành cho bạn</h2>
                    <p class="text-sm text-gray-500 mt-1">Gợi ý dựa trên hành vi gần đây của bạn</p>
                </div>
                <a href="{{ route('shop.products') }}" class="text-sm font-medium text-rose-600 hover:text-rose-800 transition">Khám phá thêm &rarr;</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($recommendedProducts as $product)
                    @include('shop.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Top Selling Fallback --}}
    @if(isset($topSellingProducts) && $topSellingProducts->count())
        <section class="bg-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Bán chạy theo đơn hàng</h2>
                        <p class="text-sm text-gray-500 mt-1">Top sản phẩm được mua nhiều trong thời gian gần đây</p>
                    </div>
                    <a href="{{ route('shop.products', ['sort' => 'popular']) }}" class="text-sm font-medium text-rose-600 hover:text-rose-800 transition">Xem thêm &rarr;</a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($topSellingProducts as $product)
                        @include('shop.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    {{-- Latest Products --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Sản phẩm mới</h2>
                <p class="text-sm text-gray-500 mt-1">Cập nhật mới nhất</p>
            </div>
            <a href="{{ route('shop.products', ['sort' => 'newest']) }}" class="text-sm font-medium text-rose-600 hover:text-rose-800 transition">Xem tất cả &rarr;</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($latestProducts as $product)
                @include('shop.partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>

    {{-- Features --}}
    <section class="bg-gray-100 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-center gap-4 bg-white p-5 rounded-xl">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Miễn phí vận chuyển</h4>
                        <p class="text-xs text-gray-500">Đơn hàng từ 500.000đ</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 bg-white p-5 rounded-xl">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Thanh toán an toàn</h4>
                        <p class="text-xs text-gray-500">Bảo mật 100%</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 bg-white p-5 rounded-xl">
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Đổi trả miễn phí</h4>
                        <p class="text-xs text-gray-500">Trong vòng 30 ngày</p>
                    </div>
                </div>
                <div class="flex items-center gap-4 bg-white p-5 rounded-xl">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 text-sm">Hỗ trợ 24/7</h4>
                        <p class="text-xs text-gray-500">Hotline: 1900 0000</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
