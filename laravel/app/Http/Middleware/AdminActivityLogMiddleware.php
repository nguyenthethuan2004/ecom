<?php

namespace App\Http\Middleware;

use App\Models\AdminActivityLog;
use Closure;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AdminActivityLogMiddleware
{
    private static ?bool $enabled = null;

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$this->shouldLog($request)) {
            return $response;
        }

        try {
            if (self::$enabled === null) {
                self::$enabled = Schema::hasTable('admin_activity_logs');
            }

            if (!self::$enabled) {
                return $response;
            }

            $route = $request->route();
            $routeName = $route?->getName();

            $user = $request->user();
            $subject = $this->extractSubject($route?->parameters() ?? []);

            AdminActivityLog::create([
                'user_id' => $user?->id,
                'user_name' => $user?->name,
                'user_role' => $user?->role?->value ?? ($user?->role ? (string) $user->role : null),
                'action' => $this->inferAction($request, $routeName),
                'method' => $request->method(),
                'route_name' => $routeName,
                'path' => $request->path(),
                'url' => $request->fullUrl(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'response_status' => method_exists($response, 'status') ? $response->status() : null,
                'subject_type' => $subject['type'] ?? null,
                'subject_id' => $subject['id'] ?? null,
                'description' => $this->buildDescription($request, $routeName, $subject),
                'request_data' => $this->sanitizeRequestData($request),
            ]);
        } catch (Throwable $e) {
            // Never break admin pages because of logging.
        }

        return $response;
    }

    private function shouldLog(Request $request): bool
    {
        $routeName = $request->route()?->getName();

        if (!$routeName || !str_starts_with($routeName, 'admin.')) {
            return false;
        }

        $user = $request->user();

        return (bool) ($user && method_exists($user, 'isStaff') && $user->isStaff());
    }

    private function inferAction(Request $request, ?string $routeName): string
    {
        $method = strtoupper($request->method());
        $routeName = $routeName ?? '';

        if ($method === 'DELETE') {
            return 'delete';
        }

        if (in_array($method, ['PUT', 'PATCH'], true)) {
            return 'update';
        }

        if ($method === 'POST') {
            if (str_ends_with($routeName, '.store')) {
                return 'create';
            }

            if (str_contains($routeName, 'destroy') || str_contains($routeName, 'delete')) {
                return 'delete';
            }

            if (
                str_contains($routeName, 'update') ||
                str_contains($routeName, 'toggle') ||
                str_contains($routeName, 'approve') ||
                str_contains($routeName, 'reject') ||
                str_contains($routeName, 'add-stock') ||
                str_contains($routeName, 'status')
            ) {
                return 'update';
            }

            return 'action';
        }

        return 'view';
    }

    /**
     * Extract the first Eloquent model (or numeric id) from route parameters.
     *
     * @param  array<string, mixed>  $parameters
     * @return array{type?:string,id?:int|null}
     */
    private function extractSubject(array $parameters): array
    {
        foreach ($parameters as $value) {
            if ($value instanceof EloquentModel) {
                return [
                    'type' => get_class($value),
                    'id' => (int) $value->getKey(),
                ];
            }

            if (is_numeric($value)) {
                return [
                    'type' => null,
                    'id' => (int) $value,
                ];
            }
        }

        return [];
    }

    private function buildDescription(Request $request, ?string $routeName, array $subject): string
    {
        $action = $this->inferAction($request, $routeName);
        $actionLabel = match ($action) {
            'create' => 'Tạo',
            'update' => 'Cập nhật',
            'delete' => 'Xóa',
            'view'   => 'Xem',
            default  => 'Thao tác',
        };

        $module = $this->moduleLabel($routeName);
        $suffix = isset($subject['id']) && $subject['id'] ? " (ID: {$subject['id']})" : '';

        return "{$actionLabel} {$module}{$suffix}";
    }

    private function moduleLabel(?string $routeName): string
    {
        if (!$routeName) {
            return 'Admin';
        }

        if (str_contains($routeName, 'inventory.suppliers')) {
            return 'Nhà cung cấp';
        }

        $segments = explode('.', $routeName);
        $resource = $segments[1] ?? '';

        return match ($resource) {
            'dashboard' => 'Dashboard',
            'products' => 'Sản phẩm',
            'categories' => 'Danh mục',
            'brands' => 'Thương hiệu',
            'orders' => 'Đơn hàng',
            'inventory' => 'Kho hàng',
            'coupons' => 'Khuyến mãi',
            'taxes' => 'Thuế',
            'shipping' => 'Vận chuyển',
            'reports' => 'Báo cáo',
            'menus' => 'Menu',
            'ai-chat' => 'AI Chatbox',
            'users' => 'Người dùng',
            'reviews' => 'Đánh giá',
            'activity-logs' => 'Theo dõi hoạt động',
            default => 'Admin',
        };
    }

    private function sanitizeRequestData(Request $request): array
    {
        $input = $request->except([
            '_token',
            'password',
            'password_confirmation',
        ]);

        // Remove files from $input (UploadedFile can't be json-encoded).
        foreach (array_keys($request->allFiles()) as $key) {
            unset($input[$key]);
        }

        $files = $this->describeFiles($request->allFiles());
        if (!empty($files)) {
            $input['_files'] = $files;
        }

        return $input;
    }

    /**
     * @param  array<string, mixed>  $files
     * @return array<string, mixed>
     */
    private function describeFiles(array $files): array
    {
        $out = [];

        foreach ($files as $key => $value) {
            if ($value instanceof UploadedFile) {
                $out[$key] = [
                    'name' => $value->getClientOriginalName(),
                    'size' => $value->getSize(),
                    'mime' => $value->getClientMimeType(),
                ];
                continue;
            }

            if (is_array($value)) {
                $out[$key] = $this->describeFiles($value);
            }
        }

        return $out;
    }
}
