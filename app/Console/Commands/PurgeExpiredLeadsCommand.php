<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Purges expired leads and their activities in safe batches to enforce Belgian AVG/GDPR retention.
 */
class PurgeExpiredLeadsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gdpr:purge-expired {--dry-run : Count expired leads without deleting them}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Purge leads whose GDPR retention window (expires_at) has elapsed';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $cutoff = now();
        $isDryRun = (bool) $this->option('dry-run');

        $query = Lead::query()
            ->select(['id'])
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $cutoff);

        if ($isDryRun) {
            $count = $query->count();
            $this->info("Dry run: {$count} expired lead(s) would be purged.");

            return self::SUCCESS;
        }

        $purgedCount = 0;

        // Use chunkById() instead of offset chunk() so deleting rows never shifts offsets and skips records.
        $query->chunkById(100, function (Collection $leads) use (&$purgedCount): void {
            $leadIds = $leads->pluck('id')->all();

            DB::transaction(function () use ($leadIds): void {
                LeadActivity::query()->whereIn('lead_id', $leadIds)->delete();
                Lead::query()->whereIn('id', $leadIds)->delete();
            });

            $purgedCount += count($leadIds);
        });

        // Log only aggregate counts—never log PII (names, emails, or phone numbers).
        Log::info('GDPR expired leads purge completed.', [
            'purged_leads_count' => $purgedCount,
        ]);

        $this->info("Purged {$purgedCount} expired lead(s).");

        return self::SUCCESS;
    }
}
