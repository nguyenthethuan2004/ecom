<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Services\CheckoutService;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user'])
            ->when(request('status'), fn ($q) => $q->where('status', request('status')))
            ->when(request('search'), fn ($q) => $q->where('order_number', 'like', '%'.request('search').'%')
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%'.request('search').'%')))
            ->when(request('date_from'), fn ($q) => $q->whereDate('created_at', '>=', request('date_from')))
            ->when(request('date_to'), fn ($q) => $q->whereDate('created_at', '<=', request('date_to')))
            ->latest()
            ->paginate(20);

        $statuses = OrderStatus::cases();
        $statusCounts = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('admin.orders.index', compact('orders', 'statuses', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items', 'address', 'payment', 'statusHistories.user', 'coupon']);
        $allowedStatuses = $order->status instanceof OrderStatus
            ? $order->status->allowedNextStatuses()
            : [];

        return view('admin.orders.show', compact('order', 'allowedStatuses'));
    }

    public function updateStatus(Order $order, CheckoutService $checkoutService)
    {
        $data = request()->validate([
            'status' => 'required|in:'.implode(',', array_column(OrderStatus::cases(), 'value')),
            'note' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($order, $data, $checkoutService) {
            $o = Order::query()->lockForUpdate()->findOrFail($order->id);
            $fromStatus = $o->status instanceof OrderStatus ? $o->status->value : $o->status;

            OrderStatusHistory::create([
                'order_id' => $o->id,
                'user_id' => auth()->id(),
                'from_status' => $fromStatus,
                'to_status' => $data['status'],
                'note' => $data['note'] ?? null,
            ]);

            $o->update(['status' => $data['status']]);

            // Đơn cổng online xác nhận tay: trừ kho tương đương thanh toán thành công.
            $checkoutService->commitInventoryIfPending($o);
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Trạng thái đơn hàng đã được cập nhật.');
    }
}
