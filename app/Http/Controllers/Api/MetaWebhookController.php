<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessMetaLeadWebhookJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Handles Meta Lead Ads webhook verification (GET) and HMAC-signed leadgen events (POST).
 */
class MetaWebhookController extends Controller
{
    /**
     * Respond to Meta's webhook subscription verification handshake.
     */
    public function verify(Request $request): Response
    {
        $expectedToken = config('services.meta.webhook_verify_token');
        $mode = (string) $request->query('hub_mode', '');
        $verifyToken = (string) $request->query('hub_verify_token', '');
        $challenge = (string) $request->query('hub_challenge', '');

        if (
            ! is_string($expectedToken)
            || $expectedToken === ''
            || $mode !== 'subscribe'
            || ! hash_equals($expectedToken, $verifyToken)
        ) {
            abort(403, 'Invalid Meta webhook verification token.');
        }

        return response($challenge, 200)->header('Content-Type', 'text/plain');
    }

    /**
     * Verify the X-Hub-Signature-256 HMAC against the raw request body and queue leadgen events.
     */
    public function handle(Request $request): JsonResponse
    {
        $appSecret = config('services.meta.app_secret');
        $signature = $request->header('X-Hub-Signature-256');

        if (! is_string($appSecret) || $appSecret === '' || ! is_string($signature) || $signature === '') {
            abort(403, 'Missing Meta webhook signature or secret.');
        }

        // Compute HMAC-SHA256 strictly over raw body bytes, never re-encoded $request->all().
        $expectedSignature = 'sha256='.hash_hmac('sha256', $request->getContent(), $appSecret);

        if (! hash_equals($expectedSignature, $signature)) {
            abort(403, 'Invalid Meta webhook signature.');
        }

        $entries = $request->input('entry', []);

        if (is_array($entries)) {
            foreach ($entries as $entry) {
                $changes = $entry['changes'] ?? [];
                if (! is_array($changes)) {
                    continue;
                }

                foreach ($changes as $change) {
                    if (($change['field'] ?? null) !== 'leadgen') {
                        continue;
                    }

                    $value = $change['value'] ?? [];
                    $pageId = (string) ($value['page_id'] ?? $entry['id'] ?? '');
                    $leadgenId = (string) ($value['leadgen_id'] ?? '');
                    $formId = isset($value['form_id']) ? (string) $value['form_id'] : null;

                    if ($pageId !== '' && $leadgenId !== '') {
                        ProcessMetaLeadWebhookJob::dispatch($pageId, $leadgenId, $formId);
                    }
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
