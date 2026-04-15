<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ngữ cảnh sản phẩm cho AI chat (widget /api/chat)
    |--------------------------------------------------------------------------
    |
    | Đưa danh sách sản phẩm tóm tắt vào system prompt. Bật/tắt thêm qua
    | admin (ai_chat_settings.use_product_catalog) khi cần.
    |
    */

    'product_context' => [
        'enabled' => filter_var(env('AI_PRODUCT_CONTEXT_ENABLED', true), FILTER_VALIDATE_BOOL),
        /** Giới hạn SP trong bảng tổng quan (nổi bật / views). */
        'overview_limit' => max(5, min(200, (int) env('AI_PRODUCT_CONTEXT_OVERVIEW_LIMIT', 15))),
        /** Giữ key cũ cho tài liệu; snapshot tổng quan dùng overview_cache_key. */
        'limit' => max(1, min(200, (int) env('AI_PRODUCT_CONTEXT_LIMIT', 30))),
        'cache_seconds' => max(60, (int) env('AI_PRODUCT_CONTEXT_CACHE_SECONDS', 600)),
        'description_max_chars' => max(20, min(2000, (int) env('AI_PRODUCT_DESCRIPTION_MAX_CHARS', 220))),
        'overview_cache_key' => env('AI_PRODUCT_OVERVIEW_CACHE_KEY', 'ai_chat_product_overview_v1'),
        'cache_key' => env('AI_PRODUCT_CONTEXT_CACHE_KEY', 'ai_chat_product_context_v2'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Truy xuất SP theo câu hỏi (bổ sung cho catalog lớn)
    |--------------------------------------------------------------------------
    */
    'product_retrieval' => [
        'enabled' => filter_var(env('AI_PRODUCT_RETRIEVAL_ENABLED', true), FILTER_VALIDATE_BOOL),
        'limit' => max(1, min(50, (int) env('AI_PRODUCT_RETRIEVAL_LIMIT', 10))),
        'cache_seconds' => max(10, min(600, (int) env('AI_PRODUCT_RETRIEVAL_CACHE_SECONDS', 60))),
        'cache_key_prefix' => env('AI_PRODUCT_RETRIEVAL_CACHE_PREFIX', 'ai_chat_product_relevant_v1'),
        'candidate_cap' => max(20, min(300, (int) env('AI_PRODUCT_RETRIEVAL_CANDIDATE_CAP', 120))),
        'token_min_length' => max(1, min(10, (int) env('AI_PRODUCT_RETRIEVAL_TOKEN_MIN_LENGTH', 2))),
        'max_tokens' => max(1, min(20, (int) env('AI_PRODUCT_RETRIEVAL_MAX_TOKENS', 8))),
        'query_max_chars' => max(50, min(2000, (int) env('AI_PRODUCT_RETRIEVAL_QUERY_MAX_CHARS', 500))),
    ],

    /*
    |--------------------------------------------------------------------------
    | Gợi ý vận hành (admin + traffic)
    |--------------------------------------------------------------------------
    |
    | - Trong admin: bật/tắt use_product_catalog và use_product_retrieval khi sự cố hoặc giảm phạm vi LLM.
    | - Tăng overview_limit / retrieval limit khi cần context rộng (đổi token và tải DB).
    | - Giảm AI_PRODUCT_*_CACHE_SECONDS khi cần giá/tồn “mới” hơn (đổi tải cache/DB).
    |
    */
];
