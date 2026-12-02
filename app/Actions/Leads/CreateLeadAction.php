<?php

declare(strict_types=1);

namespace App\Actions\Leads;

use App\DTOs\CreateLeadData;
use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Jobs\SendLeadAlertJob;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

/**
 * Central domain action for creating leads across all ingestion channels (werkenbij, API, webhooks).
 */
class CreateLeadAction
{
    /**
     * Persist a lead with Belgian GBA/AVG retention defaults and queue Speed-to-Lead alerts after commit.
     */
    public function execute(Tenant $tenant, CreateLeadData $data): Lead
    {
        return DB::transaction(function () use ($tenant, $data): Lead {
            $lead = new Lead([
                'campaign_id' => $data->campaignId,
                'source' => $data->source,
                'external_lead_id' => $data->externalLeadId,
                'full_name' => $data->fullName,
                'phone' => $data->phone,
                'email' => $data->email,
                'estimated_value_cents' => $data->estimatedValueCents,
                'extra_data' => $data->extraData,
                'status' => LeadStatus::New,
                'gdpr_talent_pool_consent' => $data->gdprTalentPoolConsent,
                'whatsapp_opt_in' => $data->whatsappOptIn,
            ]);

            // Set non-fillable ownership and compliance timestamps explicitly on the server.
            $lead->tenant_id = $tenant->id;
            $lead->gdpr_consented_at = now();
            $lead->expires_at = $data->gdprTalentPoolConsent ? now()->addMonths(6) : null;
            $lead->save();

            LeadActivity::create([
                'lead_id' => $lead->id,
                'type' => LeadActivityType::Note,
                'content' => "Nieuwe lead ontvangen via {$data->source}.",
            ]);

            // Dispatch after DB commit so queued workers never read an uncommitted lead row.
            SendLeadAlertJob::dispatch($lead->id)->afterCommit();

            return $lead;
        });
    }
}
