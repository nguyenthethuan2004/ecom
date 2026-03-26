<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case VNPAY = 'vnpay';
    case MOMO  = 'momo';
    case COD   = 'cod';

    public function label(): string
    {
        return match($this) {
            self::VNPAY => 'VNPay',
            self::MOMO  => 'MoMo',
            self::COD   => 'Thanh toán khi nhận hàng (COD)',
        };
    }
}
