@props(['product'])

@php
    $minPrice = $product->variants->min('price') ?? $product->base_price;
    $maxPrice = $product->variants->max('price') ?? $product->base_price;
    $totalStock = $product->variants->sum(fn($v) => $v->inventory?->quantity ?? 0);
    $image = $product->primaryImage?->image_url
        ?? $product->coverImage?->image_url
        ?? 'https://placehold.co/400x400/e2e8f0/94a3b8?text=No+Image';
@endphp

<div class="group bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden border border-gray-100">
    <a href="{{ route('shop.product', $product->slug) }}" class="block">
        <div class="relative aspect-square overflow-hidden bg-gray-100">
            <img src="{{ $image }}" alt="{{ $product->name }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

            @if($product->is_featured)
                <span class="absolute top-3 left-3 bg-amber-500 text-white text-xs font-bold px-2.5 py-1 rounded-full">HOT</span>
            @endif

            @if($totalStock <= 0)
                <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                    <span class="bg-white text-gray-800 text-sm font-semibold px-4 py-2 rounded-full">Hết hàng</span>
                </div>
            @endif
        </div>
    </a>

    <div class="p-4">
        @if($product->category)
            <span class="text-xs text-blue-600 font-medium">{{ $product->category->name }}</span>
        @endif

        <h3 class="mt-1 text-sm font-semibold text-gray-900 line-clamp-2 group-hover:text-blue-600 transition-colors">
            <a href="{{ route('shop.product', $product->slug) }}">{{ $product->name }}</a>
        </h3>

        @if($product->brand)
            <p class="text-xs text-gray-400 mt-0.5">{{ $product->brand->name }}</p>
        @endif

        <div class="mt-2 flex items-baseline gap-1.5">
            <span class="text-lg font-bold text-red-600">{{ number_format($minPrice, 0, ',', '.') }}đ</span>
            @if($minPrice != $maxPrice)
                <span class="text-xs text-gray-400">- {{ number_format($maxPrice, 0, ',', '.') }}đ</span>
            @endif
        </div>

        @php $rating = $product->average_rating; @endphp
        @if($rating > 0)
            <div class="mt-1.5 flex items-center gap-1">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-3.5 h-3.5 {{ $i <= round($rating) ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                @endfor
                <span class="text-xs text-gray-400 ml-1">({{ $product->reviews_count ?? $product->reviews->count() }})</span>
            </div>
        @endif
    </div>
</div>
