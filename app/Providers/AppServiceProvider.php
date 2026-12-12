<?php

namespace App\Providers;

use App\Support\Cms;
use App\Support\Content;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Not while config is being cached: overrides must stay out of the cached file.
        if (! ($this->app->runningInConsole() && in_array($_SERVER['argv'][1] ?? '', ['config:cache', 'optimize']))) {
            Cms::applySettings();
        }

        if ($proxies = config('site.trusted_proxies')) {
            TrustProxies::at($proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }

        // Contact form: 5 submissions per 10 minutes and 20 per day, per IP.
        RateLimiter::for('contact', fn (Request $request) => [
            Limit::perMinutes(10, 5)->by($request->ip()),
            Limit::perDay(20)->by('day:'.$request->ip()),
        ]);

        RateLimiter::for('admin-login', fn (Request $request) => [
            Limit::perMinute(5)->by('admin:'.$request->ip()),
            Limit::perHour(30)->by('admin-email:'.mb_strtolower((string) $request->string('email'))),
        ]);

        Paginator::defaultView('partials.pagination');

        // Shared layout data: navigation (hiding sections with no content) and footer services.
        View::composer(['partials.header', 'partials.footer'], function ($view) {
            $available = [
                'portfolio.index' => Content::projects()->isNotEmpty(),
                'industries.index' => Content::industries()->isNotEmpty(),
            ];

            $view->with([
                'navItems' => collect(config('site.nav'))->filter(fn ($i) => $available[$i['route']] ?? true),
                'footerServices' => Content::services(),
            ]);
        });
    }
}
