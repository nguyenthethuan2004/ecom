<?php

namespace App\Enums;

enum StockMovementType: string
{
    case IMPORT     = 'import';
    case EXPORT     = 'export';
    case ADJUSTMENT = 'adjustment';
    case RETURN     = 'return';

    public function label(): string
    {
        return match($this) {
            self::IMPORT     => 'Nhập kho',
            self::EXPORT     => 'Xuất kho',
            self::ADJUSTMENT => 'Điều chỉnh',
            self::RETURN     => 'Trả hàng',
        };
    }
}
