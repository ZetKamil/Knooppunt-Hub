<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\SyncTenantStatsJob;
use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;

/**
 * Dispatches unique per-tenant background jobs to sync ad and website analytics statistics.
 */
class SyncExternalStatsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'stats:sync';

    /**
     * @var string
     */
    protected $description = 'Dispatch hourly ad and GA4 stats synchronization jobs for active tenants';

    public function handle(): int
    {
        $dispatched = 0;

        Tenant::query()
            ->select(['id'])
            ->where('is_active', true)
            ->chunkById(50, function (Collection $tenants) use (&$dispatched): void {
                foreach ($tenants as $tenant) {
                    SyncTenantStatsJob::dispatch($tenant->id);
                    $dispatched++;
                }
            });

        $this->info("Dispatched stats sync for {$dispatched} active tenant(s).");

        return self::SUCCESS;
    }
}
