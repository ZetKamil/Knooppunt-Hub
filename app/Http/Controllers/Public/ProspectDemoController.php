<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Prospect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves the public, sandboxed sales demo (/demo/{pitch_token}) with Interim ROI calculator.
 */
class ProspectDemoController extends Controller
{
    /**
     * Render the personalized mobile funnel preview and Interim savings calculator.
     */
    public function show(Request $request, Prospect $prospect): Response
    {
        abort_if(
            $prospect->pitch_expires_at === null || $prospect->pitch_expires_at->isPast() || ! is_array($prospect->pitch_config),
            404,
        );

        // Expose only public pitch_config—never leak private CRM notes, phone, email, or AI audit text.
        return Inertia::render('Public/ProspectDemo', [
            'pitchToken' => $prospect->pitch_token,
            'demo' => $prospect->pitch_config,
        ])
            ->toResponse($request)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    /**
     * Simulate a 3-second Speed-to-Lead phone alert in sandbox mode without persisting to leads.
     */
    public function simulate(Request $request, Prospect $prospect): RedirectResponse
    {
        abort_if(
            $prospect->pitch_expires_at === null || $prospect->pitch_expires_at->isPast(),
            404,
        );

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        return redirect()
            ->route('demo.show', $prospect->pitch_token)
            ->with('demo_simulated', [
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'],
                'triggered_at' => now()->format('H:i:s'),
            ]);
    }
}
