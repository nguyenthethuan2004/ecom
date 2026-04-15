<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case VNPAY = 'vnpay';
    case MOMO = 'momo';
    case SEPAY = 'sepay';
    case COD = 'cod';

    public function label(): string
    {
        return match ($this) {
            self::VNPAY => 'VNPay',
            self::MOMO => 'MoMo',
            self::SEPAY => 'SePay',
            self::COD => 'Thanh toán khi nhận hàng (COD)',
        };
    }

    public function isCod(): bool
    {
        return $this === self::COD;
    }

    public function isOnlineGateway(): bool
    {
        return $this === self::VNPAY || $this === self::MOMO || $this === self::SEPAY;
    }

    /**
     * Cổng online đã được bật trong `.env` / `config/payment.php`.
     */
    public function isGatewayEnabled(): bool
    {
        if ($this === self::COD) {
            return true;
        }

        return match ($this) {
            self::VNPAY => (bool) config('payment.vnpay.enabled'),
            self::MOMO => (bool) config('payment.momo.enabled'),
            self::SEPAY => (bool) config('payment.sepay.enabled'),
        };
    }

    /**
     * Thứ tự hiển thị trên trang checkout (luôn đủ các lựa chọn cho người dùng).
     *
     * @return list<self>
     */
    public static function forDisplay(): array
    {
        return [self::COD, self::VNPAY, self::MOMO, self::SEPAY];
    }

    /**
     * Chỉ các phương thức đang bật cấu hình (dùng khi cần danh sách “khả dụng” thuần).
     *
     * @return list<self>
     */
    public static function forCheckout(): array
    {
        $list = [self::COD];

        if (config('payment.vnpay.enabled')) {
            $list[] = self::VNPAY;
        }
        if (config('payment.momo.enabled')) {
            $list[] = self::MOMO;
        }
        if (config('payment.sepay.enabled')) {
            $list[] = self::SEPAY;
        }

        return $list;
    }

    /**
     * @return list<string>
     */
    public static function forCheckoutValues(): array
    {
        return array_map(fn (self $m) => $m->value, self::forCheckout());
    }
}
