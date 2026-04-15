<?php

namespace App\Providers;

use App\Models\AiChatSetting;
use App\Models\Cart;
use App\Models\MenuItem;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('ai-chat', function (Request $request) {
            $max = (int) env('AI_CHAT_RATE_MAX', 60);
            if ($max <= 0) {
                return Limit::none();
            }

            $seconds = (int) env('AI_CHAT_RATE_SECONDS', 300);
            if ($seconds < 1) {
                $seconds = 300;
            }

            return (new Limit('', $max, $seconds))->by($request->ip());
        });

        View::composer('layouts.shop', function ($view) {
            $headerMenus = collect();
            $footerMenus = collect();
            $aiChatSetting = null;
            $cartItemCount = 0;

            if (Auth::check() && Schema::hasTable('carts') && Schema::hasTable('cart_items')) {
                $cart = Cart::query()
                    ->where('user_id', Auth::id())
                    ->withSum('items', 'quantity')
                    ->first();

                $cartItemCount = (int) ($cart?->items_sum_quantity ?? 0);
            }

            if (Schema::hasTable('menu_items')) {
                $headerMenus = MenuItem::active()
                    ->position('header')
                    ->whereNull('parent_id')
                    ->with(['children' => fn ($q) => $q->active()])
                    ->orderBy('sort_order')
                    ->orderBy('title')
                    ->get();

                $footerMenus = MenuItem::active()
                    ->position('footer')
                    ->whereNull('parent_id')
                    ->with(['children' => fn ($q) => $q->active()])
                    ->orderBy('sort_order')
                    ->orderBy('title')
                    ->get();
            }

            if (Schema::hasTable('ai_chat_settings')) {
                $aiChatSetting = AiChatSetting::query()->first();
            }

            $view->with([
                'headerMenus' => $headerMenus,
                'footerMenus' => $footerMenus,
                'aiChatSetting' => $aiChatSetting,
                'cartItemCount' => $cartItemCount,
            ]);
        });
    }
}
