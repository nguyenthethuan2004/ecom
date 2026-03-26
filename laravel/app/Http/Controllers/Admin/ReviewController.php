<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'product', 'images'])
            ->when(request('status') === 'pending', fn($q) => $q->where('is_approved', false))
            ->when(request('status') === 'approved', fn($q) => $q->where('is_approved', true))
            ->when(request('rating'), fn($q) => $q->where('rating', request('rating')))
            ->latest()
            ->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Đánh giá đã được duyệt.');
    }

    public function reject(Review $review)
    {
        $review->update(['is_approved' => false]);
        return redirect()->back()->with('success', 'Đánh giá đã bị từ chối.');
    }

    public function destroy(Request $request, Review $review)
    {
        $productName = $review->product?->name;
        $review->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $productName
                    ? "Đã xóa đánh giá của sản phẩm \"{$productName}\"."
                    : 'Đã xóa đánh giá.',
            ]);
        }

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Đánh giá đã được xóa.');
    }
}
