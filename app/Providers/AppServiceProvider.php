<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(RateLimiter $rateLimiter): void
    {
        $rateLimiter->for('login', function (Request $request) {
            return Limit::perMinute(5)->by(
                $request->input('email') ?: $request->ip()
            );
        });

        Paginator::useBootstrapFive();
    }
}
