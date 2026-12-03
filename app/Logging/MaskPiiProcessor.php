<?php

declare(strict_types=1);

namespace App\Logging;

use Illuminate\Log\Logger;
use Monolog\LogRecord;

/**
 * Redacts PII (emails, phones) and secrets (API keys, tokens) from Monolog records before disk write.
 */
class MaskPiiProcessor
{
    /** @var list<string> */
    private const SENSITIVE_KEYS = [
        'phone',
        'email',
        'api_key',
        'token',
        'password',
        'secret',
        'authorization',
    ];

    /**
     * Register the Monolog processor on the given Illuminate logger instance.
     */
    public function __invoke(Logger $logger): void
    {
        $monolog = $logger->getLogger();

        if (! method_exists($monolog, 'pushProcessor')) {
            return;
        }

        $monolog->pushProcessor(function (LogRecord $record): LogRecord {
            $maskedMessage = (string) preg_replace(
                '/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}/',
                '[REDACTED_EMAIL]',
                $record->message,
            );

            return $record->with(
                message: $maskedMessage,
                context: $this->maskArray($record->context),
                extra: $this->maskArray($record->extra),
            );
        });
    }

    /**
     * Recursively redact sensitive keys from log context arrays.
     *
     * @param  array<mixed>  $data
     * @return array<mixed>
     */
    private function maskArray(array $data): array
    {
        $masked = [];

        foreach ($data as $key => $value) {
            if (is_string($key) && $this->isSensitiveKey($key)) {
                $masked[$key] = '[REDACTED]';

                continue;
            }

            if (is_array($value)) {
                $masked[$key] = $this->maskArray($value);

                continue;
            }

            $masked[$key] = $value;
        }

        return $masked;
    }

    private function isSensitiveKey(string $key): bool
    {
        $lower = strtolower($key);

        foreach (self::SENSITIVE_KEYS as $sensitive) {
            if (str_contains($lower, $sensitive)) {
                return true;
            }
        }

        return false;
    }
}
