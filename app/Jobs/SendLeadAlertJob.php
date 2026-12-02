<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\NewLeadAlertMail;
use App\Models\Lead;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\Backoff;
use Illuminate\Queue\Attributes\FailOnTimeout;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

/**
 * Delivers immediate Speed-to-Lead alerts via Telegram and email with a 7-day signed Magic Link.
 */
#[Tries(3)]
#[Backoff([10, 60, 300])]
#[FailOnTimeout]
class SendLeadAlertJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly int $leadId,
    ) {}

    /**
     * Send Telegram first so transient SMTP failures do not block real-time phone notifications.
     */
    public function handle(): void
    {
        $lead = Lead::with('tenant')->find($this->leadId);

        if (! $lead || ! $lead->tenant || ! $lead->tenant->is_active) {
            return;
        }

        $tenant = $lead->tenant;
        $magicUrl = URL::temporarySignedRoute('leads.magic-link', now()->addDays(7), [
            'lead' => $lead->id,
        ]);

        $botToken = config('services.telegram.bot_token');

        if ($botToken && $tenant->telegram_chat_id) {
            $message = "🔔 Nieuwe aanvraag voor {$tenant->name}\n"
                ."👤 {$lead->full_name}\n"
                ."📞 {$lead->phone}\n"
                ."🔗 Open fiche: {$magicUrl}";

            Http::timeout(10)->post("https://api.telegram.org/bot{$botToken}/sendMessage", [
                'chat_id' => $tenant->telegram_chat_id,
                'text' => $message,
            ]);
        }

        if ($tenant->notification_email) {
            Mail::to($tenant->notification_email)->send(new NewLeadAlertMail($lead, $magicUrl));
        }

    }
}
