<?php

namespace App\Providers;

use App\Models\MenuItem;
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
        View::composer('layouts.shop', function ($view) {
            $headerMenus = collect();
            $footerMenus = collect();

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

            $view->with([
                'headerMenus' => $headerMenus,
                'footerMenus' => $footerMenus,
            ]);
        });
    }
}
