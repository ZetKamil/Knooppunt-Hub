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
 * Queued Day-1 Database Reactivation email inviting past candidates to re-apply via /w/{slug}.
 */
#[Tries(3)]
#[Backoff([60, 300])]
#[FailOnTimeout]
class DbrReactivationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $candidateName,
        public readonly string $companyName,
        public readonly string $jobTitle,
        public readonly string $werkenbijUrl,
        public readonly string $marketCode = 'BE',
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->marketCode === 'UK'
            ? "Still looking for a {$this->jobTitle} role at {$this->companyName}?"
            : "Nog op zoek naar werk als {$this->jobTitle} bij {$this->companyName}?";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.dbr-reactivation');
    }
}
