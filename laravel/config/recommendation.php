<?php

return [
    'enabled' => filter_var(env('RECOMMENDATION_ENABLED', true), FILTER_VALIDATE_BOOL),
    'service_url' => rtrim((string) env('RECOMMENDATION_SERVICE_URL', 'http://localhost:8001'), '/'),
    'timeout_seconds' => (int) env('RECOMMENDATION_TIMEOUT_SECONDS', 2),
    'cache_ttl' => (int) env('RECOMMENDATION_CACHE_TTL', 900),
    'top_k' => (int) env('RECOMMENDATION_TOP_K', 8),
    'internal_token' => (string) env('RECOMMENDATION_INTERNAL_TOKEN', ''),
    'fallback' => [
        'top_selling_days' => (int) env('RECOMMENDATION_TOP_SELLING_DAYS', 90),
    ],
];
