<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Policies\OrderPolicy;
use App\Policies\ReviewPolicy;
use App\Services\BikramSambatService;
use App\Services\Sms\LogSmsGateway;
use App\Services\Sms\SmsGatewayInterface;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(BikramSambatService::class);
        $this->app->bind(SmsGatewayInterface::class, LogSmsGateway::class);
    }

    public function boot(): void
    {
        Carbon::macro('toBs', function () {
            /** @var Carbon $this */
            return app(BikramSambatService::class)->toBs($this);
        });

        Carbon::macro('formatBs', function (?string $locale = null) {
            /** @var Carbon $this */
            return app(BikramSambatService::class)->formatBs($this, $locale);
        });

        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);

        RateLimiter::for('checkout', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('forms', function (Request $request) {
            return Limit::perMinute(8)->by($request->user()?->id ?: $request->ip());
        });

        View::composer(['layouts.*', 'components.*'], function ($view) {
            if (! $view->offsetExists('navCategories')) {
                try {
                    $navCategories = Cache::remember('nav_categories', 3600, function () {
                        return Category::whereNull('parent_id')->orderBy('sort_order')->get();
                    });
                    $view->with('navCategories', $navCategories);
                } catch (\Throwable) {
                    $view->with('navCategories', collect());
                }
            }
        });
    }
}
