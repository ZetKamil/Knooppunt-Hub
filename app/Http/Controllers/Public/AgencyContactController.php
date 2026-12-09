<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Enums\ProspectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreAgencyContactRequest;
use App\Mail\AgencyContactInquiryMail;
use App\Models\Prospect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * Handles public contact and 15-minute intake requests from the agency homepage.
 */
class AgencyContactController extends Controller
{
    private const SUCCESS_MESSAGE = 'Bedankt, uw aanvraag is verstuurd. We nemen binnen één werkdag contact op.';

    /**
     * Validate, store as an interested prospect, and queue an agency alert email.
     */
    public function __invoke(StoreAgencyContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Silently discard automated honeypot submissions without creating database noise.
        if (! empty($validated['website_hp'])) {
            return redirect()->to(route('home').'#contact')->with('success', self::SUCCESS_MESSAGE);
        }

        $prospect = DB::transaction(function () use ($validated): Prospect {
            $prospect = Prospect::create([
                'source' => 'website_contact',
                'company_name' => $validated['company_name'],
                'owner_name' => $validated['owner_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'city' => $validated['city'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => ProspectStatus::Interested,
            ]);

            $recipient = config('knooppunt.contact_email');

            if (is_string($recipient) && $recipient !== '') {
                Mail::to($recipient)->queue(
                    (new AgencyContactInquiryMail($prospect))->afterCommit(),
                );
            }

            return $prospect;
        });

        Context::add([
            'prospect_id' => $prospect->id,
            'source' => 'website_contact',
        ]);

        return redirect()->to(route('home').'#contact')->with('success', self::SUCCESS_MESSAGE);
    }
}
