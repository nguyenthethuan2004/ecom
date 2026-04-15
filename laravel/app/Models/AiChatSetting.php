<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiChatSetting extends Model
{
    protected $fillable = [
        'is_enabled',
        'bot_name',
        'greeting',
        'placeholder',
        'max_messages',
        'enable_streaming',
        'use_product_catalog',
        'use_product_retrieval',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'enable_streaming' => 'boolean',
        'use_product_catalog' => 'boolean',
        'use_product_retrieval' => 'boolean',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'is_enabled' => true,
            'bot_name' => 'Trợ lý AI',
            'greeting' => 'Xin chào! Mình có thể hỗ trợ thông tin sản phẩm, đơn hàng và giao hàng cho bạn.',
            'placeholder' => 'Nhập nội dung… (Enter gửi, Shift+Enter xuống dòng)',
            'max_messages' => 40,
            'enable_streaming' => true,
            'use_product_catalog' => true,
            'use_product_retrieval' => true,
        ]);
    }
}
