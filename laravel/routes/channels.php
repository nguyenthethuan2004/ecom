<?php

use App\Models\Order;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Admin listens to all order updates
Broadcast::channel('admin.orders', function ($user) {
    return $user && $user->isStaff();
});

// Customer listens to their own order updates
Broadcast::channel('order.{orderId}', function ($user, $orderId) {
    if (! $user) {
        return false;
    }

    $order = Order::query()->select('id', 'user_id')->find($orderId);

    return $order && (int) $order->user_id === (int) $user->id;
});
