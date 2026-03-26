@extends('layouts.admin')
@section('title', 'Quản lý Đánh giá')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Đánh giá sản phẩm</h2>
        <p class="text-sm text-gray-500 mt-1">Tổng: {{ $reviews->total() }} đánh giá</p>
    </div>
</div>

<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-5 flex flex-wrap gap-3 items-end">
    <div>
        <select name="status" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
            <option value="">Tất cả</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã duyệt</option>
        </select>
    </div>
    <div>
        <select name="rating" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
            <option value="">Tất cả sao</option>
            @for($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} sao</option>
            @endfor
        </select>
    </div>
    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm">Lọc</button>
</form>

<div class="space-y-4">
    @forelse($reviews as $review)
        <div class="bg-white rounded-xl shadow-sm p-5">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs flex-shrink-0">
                            {{ substr($review->user->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $review->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $review->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>

                    <p class="text-sm text-gray-700 mb-2">{{ $review->comment }}</p>

                    @if($review->images->isNotEmpty())
                        <div class="flex gap-2 mb-2">
                            @foreach($review->images as $img)
                                <img src="{{ $img->image_url }}" alt="" class="w-16 h-16 rounded-lg object-cover">
                            @endforeach
                        </div>
                    @endif

                    <p class="text-xs text-gray-400">Sản phẩm: <span class="text-gray-600">{{ $review->product->name }}</span></p>
                </div>

                <div class="flex flex-col items-end gap-2 flex-shrink-0">
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $review->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $review->is_approved ? 'Đã duyệt' : 'Chờ duyệt' }}
                    </span>
                    <div class="flex gap-2">
                        @if(!$review->is_approved)
                            <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">
                                @csrf
                                <button class="px-3 py-1 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700">Duyệt</button>
                            </form>
                        @else
                            <form action="{{ route('admin.reviews.reject', $review) }}" method="POST">
                                @csrf
                                <button class="px-3 py-1 bg-orange-500 text-white text-xs rounded-lg hover:bg-orange-600">Từ chối</button>
                            </form>
                        @endif
                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="js-ajax-delete" data-confirm="Xóa đánh giá này?">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 bg-red-100 text-red-700 text-xs rounded-lg hover:bg-red-200">Xóa</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl shadow-sm p-8 text-center text-gray-400">Không có đánh giá nào</div>
    @endforelse
</div>
<div class="mt-4">{{ $reviews->appends(request()->query())->links() }}</div>
@endsection
