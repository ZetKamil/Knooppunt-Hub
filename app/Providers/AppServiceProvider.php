<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\AdPlatformServiceInterface;
use App\Contracts\AnalyticsServiceInterface;
use App\Services\Ga4AnalyticsService;
use App\Services\MockAdPlatformService;
use App\Services\MockAnalyticsService;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AdPlatformServiceInterface::class, function (): AdPlatformServiceInterface {
            $driver = config('services.ad_stats.driver', 'mock');

            return match ($driver) {
                'mock', 'manual' => new MockAdPlatformService,
                'meta' => throw new RuntimeException('MetaMarketingApiService is not implemented yet (scheduled for Week 2).'),
                default => throw new InvalidArgumentException("Unsupported ad stats driver [{$driver}]."),
            };

        });

        $this->app->bind(AnalyticsServiceInterface::class, function (): AnalyticsServiceInterface {
            $driver = config('services.analytics.driver', 'mock');

            return match ($driver) {
                'mock' => new MockAnalyticsService,
                'ga4' => new Ga4AnalyticsService,
                default => throw new InvalidArgumentException("Unsupported analytics driver [{$driver}]."),
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::shouldBeStrict(! app()->isProduction());
        Date::use(CarbonImmutable::class);

        Vite::prefetch(concurrency: 3);

        Queue::failing(function (JobFailed $event): void {
            // Log only opaque job metadata—never dump serialized job payloads that may contain PII.
            Log::error('Queued job failed.', [
                'connection' => $event->connectionName,
                'queue' => $event->job->getQueue(),
                'job' => $event->job->resolveName(),
                'exception' => $event->exception->getMessage(),
            ]);
        });
    }
}
