<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:rebalance-order-dates {--from= : Start date (Y-m-d), default: 365 days ago} {--to= : End date (Y-m-d), default: yesterday} {--only-today : Only rebalance orders created today} {--dry-run : Preview only} {--force : Skip confirmation}')]
#[Description('Redistribute order created_at/updated_at (and related payment/history) across a date range to make demo data look realistic.')]
class RebalanceOrderDates extends Command
{
    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');
        $onlyToday = (bool) $this->option('only-today');

        $from = $this->option('from')
            ? Carbon::parse($this->option('from'))->startOfDay()
            : now()->subDays(365)->startOfDay();

        $to = $this->option('to')
            ? Carbon::parse($this->option('to'))->endOfDay()
            : now()->subDay()->endOfDay();

        if ($from->greaterThan($to)) {
            $this->error('from must be <= to');
            return self::FAILURE;
        }

        $q = DB::table('orders')->select('id', 'created_at', 'updated_at');
        if ($onlyToday) {
            $q->whereDate('created_at', now()->toDateString());
        }

        $orders = $q->orderBy('id')->get();
        $count = $orders->count();
        if ($count === 0) {
            $this->warn('No orders matched.');
            return self::SUCCESS;
        }

        $this->info("Matched {$count} orders. Redistribute between {$from->toDateString()} and {$to->toDateString()}.");

        if (! $dry && ! $force) {
            if (! $this->confirm('Proceed to update timestamps?')) {
                $this->warn('Cancelled.');
                return self::SUCCESS;
            }
        }

        $days = max(1, $from->diffInDays($to) + 1);

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        foreach ($orders as $idx => $o) {
            // Even distribution across days + random time-of-day
            $dayOffset = $idx % $days;
            $base = $from->copy()->addDays($dayOffset);

            $createdAt = $base->copy()->addMinutes(random_int(8 * 60, 22 * 60));
            $updatedAt = $createdAt->copy()->addMinutes(random_int(15, 360));

            if ($dry) {
                $bar->advance();
                continue;
            }

            DB::table('orders')->where('id', $o->id)->update([
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);

            // Move order status histories to within same timeline
            $histories = DB::table('order_status_histories')
                ->where('order_id', $o->id)
                ->orderBy('id')
                ->get(['id']);

            foreach ($histories as $hIdx => $h) {
                $t = $createdAt->copy()->addMinutes($hIdx * 45);
                DB::table('order_status_histories')->where('id', $h->id)->update([
                    'created_at' => $t,
                    'updated_at' => $t,
                ]);
            }

            // Payment timestamps
            $payment = DB::table('payments')->where('order_id', $o->id)->first(['id', 'paid_at']);
            if ($payment) {
                $paidAt = $createdAt->copy()->addMinutes(random_int(5, 180));
                DB::table('payments')->where('id', $payment->id)->update([
                    'paid_at' => $paidAt,
                    'created_at' => $paidAt,
                    'updated_at' => $paidAt,
                ]);
            }

            // Order items timestamps
            DB::table('order_items')->where('order_id', $o->id)->update([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('DONE');

        return self::SUCCESS;
    }
}
