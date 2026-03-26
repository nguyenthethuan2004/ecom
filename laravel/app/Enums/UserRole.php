<?php

namespace App\Enums;

enum UserRole: string
{
    case CUSTOMER = 'customer';
    case ADMIN    = 'admin';
    case STAFF    = 'staff';

    public function label(): string
    {
        return match($this) {
            self::CUSTOMER => 'Khách hàng',
            self::ADMIN    => 'Quản trị viên',
            self::STAFF    => 'Nhân viên',
        };
    }
}
