<?php

namespace App\Providers;

use App\Models\Order;
use App\Observers\OrderObserver;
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
        // Daftarkan OrderObserver:
        // Setiap kali status order berubah menjadi 'selesai' atau 'batal',
        // Observer akan otomatis set expires_at = now() + 24 jam
        // pada semua pesan yang terkait order tersebut.
        Order::observe(OrderObserver::class);
    }
}