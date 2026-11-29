<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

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
        // Mencegah brute-force pada login admin (5 percobaan/menit)
        RateLimiter::for('admin-login', function (Request $request){
            $email = strtolower((string) $request->input('email'));
            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        // Mencegah spam pada contact form (5 pesan/menit per IP)
        RateLimiter::for('public-contact', function (Request $request){
            return Limit::perMinute(5)->by($request->ip());
        });

        // Mencegah flooding pada pencatatan page views (60 request/menit per IP)
        RateLimiter::for('public-views', function (Request $request){
            return Limit::perMinute(60)->by($request->ip());
        });
    }
}
