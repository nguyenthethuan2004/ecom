<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    /** Đơn cổng online: đã tạo đơn, chưa nhận thanh toán thành công (khác trạng thái chờ shop xác nhận của COD). */
    case AWAITING_PAYMENT = 'awaiting_payment';
    case CONFIRMED = 'confirmed';
    case PROCESSING = 'processing';
    case SHIPPING = 'shipping';
    case DELIVERED = 'delivered';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case RETURN_REQUESTED = 'return_requested';
    case RETURNED = 'returned';
    case REFUNDED = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Chờ xác nhận',
            self::AWAITING_PAYMENT => 'Chờ thanh toán',
            self::CONFIRMED => 'Đã xác nhận',
            self::PROCESSING => 'Đang xử lý',
            self::SHIPPING => 'Đang giao hàng',
            self::DELIVERED => 'Đã giao',
            self::COMPLETED => 'Hoàn thành',
            self::CANCELLED => 'Đã hủy',
            self::RETURN_REQUESTED => 'Yêu cầu trả hàng',
            self::RETURNED => 'Đã trả hàng',
            self::REFUNDED => 'Đã hoàn tiền',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => 'bg-yellow-100 text-yellow-800',
            self::AWAITING_PAYMENT => 'bg-sky-100 text-sky-900',
            self::CONFIRMED => 'bg-blue-100 text-blue-800',
            self::PROCESSING => 'bg-indigo-100 text-indigo-800',
            self::SHIPPING => 'bg-purple-100 text-purple-800',
            self::DELIVERED => 'bg-cyan-100 text-cyan-800',
            self::COMPLETED => 'bg-green-100 text-green-800',
            self::CANCELLED => 'bg-red-100 text-red-800',
            self::RETURN_REQUESTED => 'bg-orange-100 text-orange-800',
            self::RETURNED => 'bg-gray-100 text-gray-800',
            self::REFUNDED => 'bg-pink-100 text-pink-800',
        };
    }

    public function allowedNextStatuses(): array
    {
        return match ($this) {
            self::PENDING => [self::CONFIRMED, self::CANCELLED],
            self::AWAITING_PAYMENT => [self::CONFIRMED, self::CANCELLED],
            self::CONFIRMED => [self::PROCESSING, self::CANCELLED],
            self::PROCESSING => [self::SHIPPING],
            self::SHIPPING => [self::DELIVERED],
            self::DELIVERED => [self::COMPLETED, self::RETURN_REQUESTED],
            self::RETURN_REQUESTED => [self::RETURNED, self::CANCELLED],
            self::RETURNED => [self::REFUNDED],
            default => [],
        };
    }
}
