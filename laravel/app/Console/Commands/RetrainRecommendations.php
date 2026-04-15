<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class RetrainRecommendations extends Command
{
    protected $signature = 'recs:retrain {--days=180 : Khoang thoi gian huan luyen (ngay)}';

    protected $description = 'Goi recsys-service retrain SAR/BPR';

    public function handle(): int
    {
        $serviceUrl = rtrim((string) config('recommendation.service_url', ''), '/');
        if ($serviceUrl === '') {
            $this->error('Thieu RECOMMENDATION_SERVICE_URL.');

            return self::FAILURE;
        }

        $days = max(1, (int) $this->option('days'));

        try {
            $response = Http::connectTimeout((int) config('recommendation.timeout_seconds', 2))
                ->timeout(60)
                ->retry([500, 1000], throw: false)
                ->acceptJson()
                ->post($serviceUrl.'/train', ['days' => $days]);

            if (! $response->successful()) {
                $this->error('Retrain fail: HTTP '.$response->status());

                return self::FAILURE;
            }

            $events = (int) $response->json('events', 0);
            $products = (int) $response->json('products', 0);
            $this->info("Retrain OK. events={$events}, products={$products}");

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Retrain exception: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
