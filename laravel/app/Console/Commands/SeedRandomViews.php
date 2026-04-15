<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\User;
use App\Models\UserItemEvent;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SeedRandomViews extends Command
{
    protected $signature = 'recs:seed-views
                            {--users=3 : Số user sẽ được seed view (bỏ qua khi dùng --all-users=1)}
                            {--all-users=0 : Seed cho toàn bộ user active (1/0)}
                            {--role=customer : Vai trò user: customer|admin|staff|all}
                            {--events=200 : Số lượt xem mỗi user (khi min=max)}
                            {--events-min=200 : Số lượt xem tối thiểu mỗi user}
                            {--events-max=200 : Số lượt xem tối đa mỗi user}
                            {--days=14 : Rải dữ liệu trong N ngày gần đây}
                            {--only-purchasers=1 : Chỉ chọn user đã có đơn (1/0)}';

    protected $description = 'Seed ngẫu nhiên lượt xem sản phẩm (view_product) để test hệ gợi ý';

    public function handle(): int
    {
        $userCount = max(1, (int) $this->option('users'));
        $fixedEvents = max(1, (int) $this->option('events'));
        $eventsMin = max(1, (int) $this->option('events-min'));
        $eventsMax = max($eventsMin, (int) $this->option('events-max'));
        $days = max(1, (int) $this->option('days'));
        $onlyPurchasers = (bool) ((int) $this->option('only-purchasers'));
        $allUsers = (bool) ((int) $this->option('all-users'));
        $role = (string) $this->option('role');

        if ($eventsMin === $eventsMax && $eventsMin === 200 && $fixedEvents !== 200) {
            $eventsMin = $fixedEvents;
            $eventsMax = $fixedEvents;
        }

        $products = Product::query()
            ->select('id')
            ->where('is_active', true)
            ->pluck('id');

        if ($products->isEmpty()) {
            $this->error('Không có sản phẩm active để seed.');

            return self::FAILURE;
        }

        $usersQuery = User::query()->where('is_active', true);

        if ($role !== 'all') {
            $usersQuery->where('role', $role);
        }

        if ($onlyPurchasers) {
            $usersQuery->whereHas('orders');
        }

        $users = $allUsers
            ? $usersQuery->orderBy('id')->get(['id', 'email'])
            : $usersQuery->inRandomOrder()->limit($userCount)->get(['id', 'email']);

        if ($users->isEmpty()) {
            $this->error('Không tìm thấy user phù hợp để seed (thử --only-purchasers=0).');

            return self::FAILURE;
        }

        $now = now();
        $rows = [];
        $productIncrements = [];

        foreach ($users as $user) {
            $eventsPerUser = random_int($eventsMin, $eventsMax);
            for ($i = 0; $i < $eventsPerUser; $i++) {
                $productId = (int) $products->random();
                $occurredAt = $now
                    ->copy()
                    ->subDays(random_int(0, $days - 1))
                    ->subMinutes(random_int(0, 60 * 24 - 1));

                $rows[] = [
                    'user_id' => (int) $user->id,
                    'session_id' => null,
                    'product_id' => $productId,
                    'event_type' => 'view_product',
                    'weight' => 1,
                    'meta_json' => json_encode(['seed' => true], JSON_UNESCAPED_UNICODE),
                    'occurred_at' => $occurredAt,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $productIncrements[$productId] = ($productIncrements[$productId] ?? 0) + 1;
            }
        }

        DB::transaction(function () use ($rows, $productIncrements) {
            foreach (array_chunk($rows, 1000) as $chunk) {
                DB::table((new UserItemEvent)->getTable())->insert($chunk);
            }

            foreach ($productIncrements as $productId => $inc) {
                Product::query()->whereKey($productId)->increment('views', $inc);
            }
        });

        $this->info(sprintf(
            'Đã seed %d lượt xem cho %d user (%d sp).',
            count($rows),
            $users->count(),
            count($productIncrements)
        ));

        $this->line('Users: '.$users->pluck('email')->implode(', '));

        return self::SUCCESS;
    }
}
