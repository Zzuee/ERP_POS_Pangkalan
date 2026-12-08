<?php

namespace App\Providers;

use App\Models\ProductBooking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        if (app()->environment('production') || isset($_SERVER['VERCEL']) || isset($_ENV['VERCEL'])) {
            URL::forceScheme('https');
        }

        Schema::defaultStringLength(191);

        View::composer('layouts.map', function ($view) {
            $pendingBookingsCount = 0;

            if (Auth::check() && ! Auth::user()->isCustomer()) {
                try {
                    $pendingBookingsCount = ProductBooking::where('status', 'pending')->count();
                } catch (\Throwable $e) {
                    $pendingBookingsCount = 0;
                }
            }

            $view->with('pendingBookingsCount', $pendingBookingsCount);
        });
    }
}
