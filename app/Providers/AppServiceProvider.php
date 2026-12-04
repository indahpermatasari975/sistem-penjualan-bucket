<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL; // <-- Tambahkan baris ini
use App\Models\Order;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 1. TAMBAHKAN KODE INI UNTUK MEMAKSA HTTPS DI PRODUKSI
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // 2. Kode bawaan Anda untuk notifikasi pesanan
        View::composer('*', function ($view) {
            if (Auth::check()) {
                // Hitung pesanan yang statusnya BUKAN 'Selesai' dan BUKAN 'Dibatalkan'
                $jumlahPesananAktif = Order::where('user_id', Auth::id())
                    ->whereNotIn('status', ['Selesai', 'Dibatalkan', 'selesai', 'Dibatalkan'])
                    ->count();

                $view->with('jumlahPesananAktif', $jumlahPesananAktif);
            }
        });
    }
}
