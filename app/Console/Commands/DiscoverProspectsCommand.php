<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\ProspectStatus;
use App\Models\Prospect;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Discovers local Belgian prospects via Google Places API (New) while storing only place IDs per ToS 3.2.3.
 */
class DiscoverProspectsCommand extends Command
{
    /** @var list<string> */
    private const INDUSTRIES = [
        'dakwerker',
        'bouwbedrijf',
        'transportbedrijf',
        'elektricien',
        'schrijnwerker',
    ];

    /** @var list<string> */
    private const CITIES = [
        'Roeselare',
        'Izegem',
        'Waregem',
        'Kortrijk',
        'Brugge',
    ];

    /**
     * @var string
     */
    protected $signature = 'prospects:discover {--limit=10 : Maximum Google Places queries per run}';

    /**
     * @var string
     */
    protected $description = 'Discover new prospect google_place_id records compliant with Google Maps ToS 3.2.3';

    public function handle(): int
    {
        $apiKey = config('services.google_places.api_key');

        if (! is_string($apiKey) || $apiKey === '') {
            $this->warn('GOOGLE_PLACES_API_KEY is not configured. Skipping discovery.');

            return self::SUCCESS;
        }

        $maxQueries = max(1, min(15, (int) $this->option('limit')));
        $pairs = $this->buildRotatingPairs($maxQueries);
        $createdCount = 0;

        foreach ($pairs as [$industry, $city]) {
            $response = Http::withHeaders([
                'X-Goog-Api-Key' => $apiKey,
                // Request ONLY places.id to comply strictly with Google Maps Platform ToS 3.2.3.
                'X-Goog-FieldMask' => 'places.id',
            ])
                ->timeout(10)
                ->post('https://places.googleapis.com/v1/places:searchText', [
                    'textQuery' => "{$industry} {$city} België",
                    'languageCode' => 'nl',
                    'maxResultCount' => 10,
                ]);

            if ($response->failed()) {
                Log::warning('Google Places discovery request failed.', [
                    'status' => $response->status(),
                ]);

                continue;
            }

            foreach ($response->json('places', []) as $place) {
                $placeId = $place['id'] ?? null;
                if (! is_string($placeId) || $placeId === '') {
                    continue;
                }

                if (Prospect::query()->where('google_place_id', $placeId)->exists()) {
                    continue;
                }

                Prospect::create([
                    'google_place_id' => $placeId,
                    'source' => 'google_places',
                    'company_name' => ucfirst($industry)." ({$city}) — {$placeId}",
                    'industry' => $industry,
                    'city' => $city,
                    'status' => ProspectStatus::New,
                ]);

                $createdCount++;
            }
        }

        Log::info('Google Places prospect discovery finished.', [
            'created_count' => $createdCount,
        ]);

        $this->info("Discovered {$createdCount} new prospect(s).");

        return self::SUCCESS;
    }

    /**
     * Rotate through industry/city pairs deterministically based on day of year.
     *
     * @return list<array{0: string, 1: string}>
     */
    private function buildRotatingPairs(int $limit): array
    {
        $all = [];
        foreach (self::INDUSTRIES as $industry) {
            foreach (self::CITIES as $city) {
                $all[] = [$industry, $city];
            }
        }

        $offset = now()->dayOfYear % count($all);
        $rotated = array_merge(array_slice($all, $offset), array_slice($all, 0, $offset));

        return array_slice($rotated, 0, $limit);
    }
}
