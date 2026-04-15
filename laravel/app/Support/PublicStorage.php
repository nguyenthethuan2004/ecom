<?php

namespace App\Support;

/**
 * URL file trên disk public để hiển thị trong HTML.
 *
 * Dùng đường dẫn gốc /storage/... thay vì ghép APP_URL — tránh lỗi khi
 * APP_URL (vd. http://localhost) khác host thực tế (vd. http://127.0.0.1:8000).
 *
 * Cần chạy: php artisan storage:link
 */
final class PublicStorage
{
    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $normalized = ltrim(str_replace('\\', '/', trim($path)), '/');

        // Prevent duplicated "storage/" prefix when old data already stores it.
        if (str_starts_with($normalized, 'storage/')) {
            return '/'.$normalized;
        }

        return '/storage/'.$normalized;
    }
}
