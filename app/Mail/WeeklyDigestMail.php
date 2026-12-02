<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\Attributes\Backoff;
use Illuminate\Queue\Attributes\FailOnTimeout;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Queue\SerializesModels;

/**
 * Queued Monday morning Dutch executive digest summarizing the past 7 days for a client tenant.
 */
#[Tries(3)]
#[Backoff([60, 300])]
#[FailOnTimeout]
class WeeklyDigestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * @param  array{
     *     spend_formatted: string,
     *     leads_count: int,
     *     cpl_formatted: string,
     *     unhandled_new_count: int,
     *     agency_updates: list<array{title: string, published_at: string|null}>,
     * }  $summary
     */
    public function __construct(
        public readonly string $tenantName,
        public readonly string $dashboardUrl,
        public readonly array $summary,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Wekelijks overzicht: {$this->tenantName}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.weekly-digest',
        );
    }
}
