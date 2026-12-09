<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Validates generated recruitment ad copy and targeting against market-specific Employment and Google RSA rules.
 */
final readonly class EmploymentComplianceLinter
{
    /**
     * @param  array<string, mixed>  $metaCopy
     * @param  array<string, mixed>  $googleCopy
     * @return list<string>
     */
    public function lint(
        array $metaCopy,
        array $googleCopy,
        int $radiusKm,
        string $marketCode = 'BE',
    ): array {
        $market = config("markets.{$marketCode}", config('markets.BE'));
        $minRadius = (int) ($market['min_radius_km'] ?? 15);
        $forbiddenTerms = $market['forbidden_terms'] ?? [];

        $warnings = [];

        if ($radiusKm < $minRadius) {
            $warnings[] = "[{$marketCode}] Meta Employment requires minimum radius {$minRadius} km (current: {$radiusKm} km).";
        }

        $allTexts = array_merge(
            $metaCopy['primary_texts'] ?? [],
            $metaCopy['headlines'] ?? [],
            $googleCopy['headlines'] ?? [],
            $googleCopy['descriptions'] ?? [],
        );

        foreach ($allTexts as $text) {
            if (! is_string($text)) {
                continue;
            }

            $lower = mb_strtolower($text);
            foreach ($forbiddenTerms as $term) {
                if (preg_match('/\b'.preg_quote((string) $term, '/').'\b/u', $lower) === 1) {
                    $warnings[] = "[{$marketCode}] Potentially discriminatory term detected: \"{$term}\".";
                }
            }
        }

        foreach ($googleCopy['headlines'] ?? [] as $headline) {
            if (is_string($headline) && mb_strlen($headline) > 30) {
                $warnings[] = "Google RSA headline exceeds 30 chars: \"{$headline}\".";
            }
        }

        foreach ($googleCopy['descriptions'] ?? [] as $desc) {
            if (is_string($desc) && mb_strlen($desc) > 90) {
                $warnings[] = "Google RSA description exceeds 90 chars: \"{$desc}\".";
            }
        }

        return array_values(array_unique($warnings));
    }
}
