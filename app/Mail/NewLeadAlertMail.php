<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewLeadAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Lead $lead,
        public readonly string $magicUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Nieuwe kandidaat/lead: {$this->lead->full_name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-lead-alert',
        );
    }
}
