<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Product;
use App\Observers\ProductObserver;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
    private const SLOW_QUERY_THRESHOLD_MS = 500;

    public function boot(): void
    {
        Product::observe(ProductObserver::class);

        DB::listen(function (QueryExecuted $event): void {
            if ($event->time >= self::SLOW_QUERY_THRESHOLD_MS) {
                Log::warning('Slow query detected', [
                    'sql' => $event->sql,
                    'bindings' => $event->bindings,
                    'time_ms' => $event->time,
                ]);
            }
        });
    }
}
