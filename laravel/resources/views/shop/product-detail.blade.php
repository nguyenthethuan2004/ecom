@extends('layouts.shop')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Trang chủ</a>
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        @if($product->category)
            <a href="{{ route('shop.category', $product->category->slug) }}" class="hover:text-blue-600 transition">{{ $product->category->name }}</a>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        @endif
        <span class="text-gray-900 font-medium line-clamp-1">{{ $product->name }}</span>
    </nav>

    {{-- Product Info --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden" x-data="productDetail()">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
            {{-- Images --}}
            <div class="p-6 lg:p-8 border-b lg:border-b-0 lg:border-r border-gray-100">
                <div class="relative aspect-square bg-gray-50 rounded-xl overflow-hidden mb-4">
                    <img :src="selectedImage" alt="{{ $product->name }}" class="w-full h-full object-contain">
                </div>
                @if($product->images->count() > 1)
                    <div class="flex gap-2 overflow-x-auto pb-2">
                        @foreach($product->images as $img)
                            <button @click="selectedImage = '{{ $img->image_url }}'"
                                    class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden border-2 transition"
                                    :class="selectedImage === '{{ $img->image_url }}' ? 'border-blue-500' : 'border-gray-200 hover:border-gray-300'">
                                <img src="{{ $img->image_url }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Details --}}
            <div class="p-6 lg:p-8">
                @if($product->brand)
                    <a href="{{ route('shop.products', ['brand' => $product->brand->slug]) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800 transition">{{ $product->brand->name }}</a>
                @endif

                <h1 class="text-2xl font-bold text-gray-900 mt-1">{{ $product->name }}</h1>

                {{-- Rating --}}
                @php $avgRating = $product->average_rating; $totalReviews = $product->reviews->count(); @endphp
                <div class="flex items-center gap-3 mt-3">
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 {{ $i <= round($avgRating) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-500">{{ number_format($avgRating, 1) }} ({{ $totalReviews }} đánh giá)</span>
                    <span class="text-sm text-gray-400">|</span>
                    <span class="text-sm text-gray-500">{{ number_format($product->views, 0, '.', ',') }} lượt xem</span>
                </div>

                {{-- Price --}}
                <div class="mt-5 p-4 bg-red-50 rounded-xl">
                    @php
                        $minPrice = $product->variants->min('price') ?? $product->base_price;
                        $maxPrice = $product->variants->max('price') ?? $product->base_price;
                        $defaultVariant = $product->variants->first(fn($v) => $v->stock > 0) ?? $product->variants->first();

                        $defaultProductImage = $product->primaryImage?->image_url
                            ?? $product->images->first()?->image_url
                            ?? 'https://placehold.co/600x600/e2e8f0/94a3b8?text=No+Image';

                        $initialImage = $defaultVariant?->image_url ?: $defaultProductImage;
                    @endphp
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-bold text-red-600" x-text="formatPrice(selectedPrice || {{ $minPrice }})"></span>
                        @if($minPrice != $maxPrice)
                            <span class="text-sm text-gray-400" x-show="!selectedVariant">- {{ number_format($maxPrice, 0, ',', '.') }}đ</span>
                        @endif
                    </div>
                </div>

                {{-- Variants --}}
                @if($product->variants->count())
                    <div class="mt-5">
                        <h3 class="text-sm font-semibold text-gray-700 mb-2">Phân loại</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->variants as $variant)
                                <button @click="selectVariant({{ $variant->id }}, {{ (float) $variant->price }}, {{ $variant->stock }}, @js($variant->name), @js($variant->image_url))"
                                        class="px-4 py-2 rounded-lg border text-sm font-medium transition"
                                        :class="selectedVariant === {{ $variant->id }}
                                            ? 'border-blue-500 bg-blue-50 text-blue-700'
                                            : '{{ $variant->stock > 0 ? 'border-gray-200 hover:border-blue-300 text-gray-700' : 'border-gray-100 text-gray-400 cursor-not-allowed' }}'">
                                    {{ $variant->name }}
                                    @if($variant->stock <= 0)
                                        <span class="text-xs">(Hết)</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Quantity --}}
                <div class="mt-5">
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">Số lượng</h3>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center border border-gray-200 rounded-lg">
                            <button @click="qty > 1 && qty--" class="px-3 py-2 text-gray-500 hover:text-gray-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                            </button>
                            <input type="number" x-model.number="qty" min="1" :max="currentStock"
                                   class="w-14 text-center border-x border-gray-200 py-2 text-sm focus:outline-none">
                            <button @click="qty < currentStock && qty++" class="px-3 py-2 text-gray-500 hover:text-gray-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>
                        <span class="text-sm text-gray-500" x-show="currentStock > 0" x-text="currentStock + ' sản phẩm có sẵn'"></span>
                        <span class="text-sm text-red-500" x-show="currentStock <= 0">Hết hàng</span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-6 flex gap-3">
                    <form action="{{ route('cart.store') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="variant_id" :value="selectedVariant">
                        <input type="hidden" name="quantity" :value="qty">
                        <button type="submit"
                                class="w-full bg-blue-600 text-white font-semibold py-3 px-6 rounded-xl hover:bg-blue-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition"
                                :disabled="currentStock <= 0 || !selectedVariant">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                Thêm vào giỏ hàng
                            </span>
                        </button>
                    </form>
                    <form action="{{ route('checkout.buy-now', $product->slug) }}" method="POST" class="contents">
                        @csrf
                        <input type="hidden" name="variant_id" :value="selectedVariant">
                        <input type="hidden" name="quantity" :value="qty">
                        <button type="submit"
                                class="bg-red-600 text-white font-semibold py-3 px-6 rounded-xl hover:bg-red-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition"
                                :disabled="currentStock <= 0 || !selectedVariant">
                            Mua ngay
                        </button>
                    </form>
                </div>

                {{-- Short Description --}}
                @if($product->short_description)
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <p class="text-sm text-gray-600 leading-relaxed">{{ $product->short_description }}</p>
                    </div>
                @endif

                {{-- Attributes --}}
                @if($product->attributes->count())
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Thông số kỹ thuật</h3>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($product->attributes as $attr)
                                <div class="bg-gray-50 rounded-lg px-3 py-2">
                                    <span class="text-xs text-gray-500">{{ $attr->attribute_name }}</span>
                                    <p class="text-sm font-medium text-gray-900">{{ $attr->attribute_value }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Description --}}
    @if($product->description)
        <div class="mt-8 bg-white rounded-2xl border border-gray-100 p-6 lg:p-8">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Mô tả sản phẩm</h2>
            <div class="prose max-w-none text-gray-600">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>
    @endif

    {{-- Reviews --}}
    <div class="mt-8 bg-white rounded-2xl border border-gray-100 p-6 lg:p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Đánh giá sản phẩm</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            {{-- Rating Summary --}}
            <div class="text-center lg:border-r border-gray-100 pr-8">
                <div class="text-5xl font-bold text-gray-900">{{ number_format($avgRating, 1) }}</div>
                <div class="flex justify-center mt-2">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= round($avgRating) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <p class="text-sm text-gray-500 mt-1">{{ $totalReviews }} đánh giá</p>
            </div>

            {{-- Rating Bars --}}
            <div class="lg:col-span-2 space-y-2">
                @for($i = 5; $i >= 1; $i--)
                    @php $count = $ratingStats[$i] ?? 0; $percent = $totalReviews > 0 ? ($count / $totalReviews * 100) : 0; @endphp
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-600 w-6 text-right">{{ $i }}</span>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-400 rounded-full" style="width: {{ $percent }}%"></div>
                        </div>
                        <span class="text-sm text-gray-500 w-8">{{ $count }}</span>
                    </div>
                @endfor
            </div>
        </div>

        {{-- Review List --}}
        @if($product->reviews->count())
            <div class="space-y-6 border-t border-gray-100 pt-6">
                @foreach($product->reviews as $review)
                    <div class="flex gap-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-sm font-bold text-blue-600">{{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}</span>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-semibold text-gray-900 text-sm">{{ $review->user->name ?? 'Ẩn danh' }}</span>
                                <span class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex gap-0.5 mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $review->comment }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 border-t border-gray-100">
                <p class="text-gray-500 text-sm">Chưa có đánh giá nào cho sản phẩm này</p>
            </div>
        @endif
    </div>


    {{-- Frequently Bought Together --}}
    @if(isset($alsoBoughtProducts) && $alsoBoughtProducts->count())
        <section class="mt-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Khách thường mua cùng</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach($alsoBoughtProducts as $suggested)
                    @include('shop.partials.product-card', ['product' => $suggested])
                @endforeach
            </div>
        </section>
    @endif
    {{-- Related Products --}}
    @if($relatedProducts->count())
        <section class="mt-8">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Sản phẩm liên quan</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach($relatedProducts as $related)
                    @include('shop.partials.product-card', ['product' => $related])
                @endforeach
            </div>
        </section>
    @endif
</div>

@push('scripts')
<script>
function productDetail() {
    return {
        selectedVariant: @json($defaultVariant?->id),
        selectedPrice: @json((float) ($defaultVariant?->price ?? ($product->variants->min('price') ?? $product->base_price))),
        currentStock: @json((int) ($defaultVariant?->stock ?? 0)),
        defaultProductImage: @js($defaultProductImage),
        selectedImage: @js($initialImage),
        qty: 1,
        selectVariant(id, price, stock, name, imageUrl) {
            if (stock <= 0) return;
            this.selectedVariant = id;
            this.selectedPrice = price;
            this.currentStock = stock;
            this.selectedImage = imageUrl || this.defaultProductImage;
            this.qty = 1;
        },
        formatPrice(price) {
            return new Intl.NumberFormat('vi-VN').format(price) + 'đ';
        }
    }
}
</script>
@endpush
@endsection
