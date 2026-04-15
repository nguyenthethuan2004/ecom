<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Order $order,
        public string $fromStatus,
        public string $toStatus,
        public ?int $updatedByUserId = null,
    ) {}

    public function broadcastAs(): string
    {
        return 'order.status.updated';
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin.orders'),
            new PrivateChannel('order.'.$this->order->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'orderId' => $this->order->id,
            'orderNumber' => $this->order->order_number,
            'fromStatus' => $this->fromStatus,
            'toStatus' => $this->toStatus,
            'updatedBy' => $this->updatedByUserId,
            'updatedAt' => now()->toISOString(),
        ];
    }
}
