<?php

namespace App\Providers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Rating;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer('layouts.dashboard', function (ViewInstance $view): void {
            if (! auth()->user()?->isAdmin()) {
                return;
            }

            $notifications = [
                'low_stock' => Produk::aktif()->whereColumn('stok', '<=', 'stok_minimum')->count(),
                'pending_reviews' => Rating::query()->where('status', 'pending')->count(),
                'pending_whatsapp' => Pesanan::query()->where('status', 'pending_whatsapp')->count(),
            ];

            $view->with('adminNotifications', $notifications + ['total' => array_sum($notifications)]);
        });
    }
}
