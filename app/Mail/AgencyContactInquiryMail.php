<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Prospect;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AgencyContactInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Prospect $prospect,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Nieuwe kennismakingsaanvraag: {$this->prospect->company_name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.agency-contact-inquiry',
        );
    }
}
