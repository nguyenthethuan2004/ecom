<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\UserItemEvent;
use App\Services\RecommendationClientService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private RecommendationClientService $recommendationService) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $cart = $user->cart()
            ->with([
                'items.productVariant.product.primaryImage',
                'items.productVariant.product.coverImage',
                'items.productVariant.inventory',
            ])
            ->first();

        return view('shop.cart', compact('cart'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'variant_id.required' => 'Vui lòng chọn phân loại sản phẩm.',
            'variant_id.exists' => 'Phân loại đã chọn không hợp lệ.',
            'quantity.required' => 'Vui lòng chọn số lượng.',
            'quantity.min' => 'Số lượng tối thiểu là 1.',
            'quantity.max' => 'Số lượng tối đa là 99.',
        ]);

        $variant = ProductVariant::query()
            ->active()
            ->with(['inventory', 'product'])
            ->findOrFail((int) $data['variant_id']);

        if (! $variant->product?->is_active) {
            abort(404);
        }

        $qty = (int) $data['quantity'];

        if ($variant->stock < $qty) {
            return back()->with('error', "Sản phẩm chỉ còn {$variant->stock} trong kho.");
        }

        $user = $request->user();
        $cart = $user->cart()->firstOrCreate(
            ['user_id' => $user->id],
            ['session_id' => $request->session()->getId()]
        );

        $existing = $cart->items()
            ->where('product_variant_id', $variant->id)
            ->first();

        $newQty = $qty + (int) ($existing?->quantity ?? 0);

        if ($newQty > 99) {
            $newQty = 99;
        }

        if ($variant->stock < $newQty) {
            return back()->with('error', "Sản phẩm chỉ còn {$variant->stock} trong kho.");
        }

        if ($existing) {
            $existing->update([
                'quantity' => $newQty,
                'price' => $variant->price,
            ]);
        } else {
            $cart->items()->create([
                'product_variant_id' => $variant->id,
                'quantity' => $newQty,
                'price' => $variant->price,
            ]);
        }

        UserItemEvent::create([
            'user_id' => $user->id,
            'session_id' => $request->session()->getId(),
            'product_id' => $variant->product_id,
            'event_type' => 'add_to_cart',
            'weight' => 3,
            'meta_json' => ['quantity' => $qty],
            'occurred_at' => now(),
        ]);

        // User vừa có hành vi mới, xoá cache để lần tải sau nhận gợi ý mới ngay.
        $this->recommendationService->invalidateHomeCache($user->id, $request->session()->getId());

        return back()->with('success', 'Đã thêm vào giỏ hàng.');
    }

    public function update(Request $request, CartItem $item)
    {
        $user = $request->user();

        if ($item->cart?->user_id !== $user->id) {
            abort(404);
        }

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'quantity.required' => 'Vui lòng chọn số lượng.',
            'quantity.min' => 'Số lượng tối thiểu là 1.',
            'quantity.max' => 'Số lượng tối đa là 99.',
        ]);

        $variant = $item->productVariant()->with('inventory')->first();
        if (! $variant) {
            return back()->with('error', 'Sản phẩm không còn tồn tại.');
        }

        $qty = (int) $data['quantity'];

        if ($variant->stock < $qty) {
            return back()->with('error', "Sản phẩm chỉ còn {$variant->stock} trong kho.");
        }

        $item->update([
            'quantity' => $qty,
            'price' => $variant->price,
        ]);

        return back()->with('success', 'Đã cập nhật giỏ hàng.');
    }

    public function destroy(Request $request, CartItem $item)
    {
        $user = $request->user();

        if ($item->cart?->user_id !== $user->id) {
            abort(404);
        }

        $item->delete();

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
