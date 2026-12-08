<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Prospects\GenerateProspectPitchAction;
use App\Http\Controllers\Controller;
use App\Models\NicheBlueprint;
use App\Models\Prospect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Generates or refreshes a 14-day personalized /demo/{pitch_token} preview for a Prospect.
 */
class ProspectPitchController extends Controller
{
    public function __invoke(
        Request $request,
        Prospect $prospect,
        GenerateProspectPitchAction $action,
    ): RedirectResponse {
        $validated = $request->validate([
            'niche_blueprint_id' => ['nullable', 'integer', 'exists:niche_blueprints,id'],
        ]);

        $blueprint = isset($validated['niche_blueprint_id'])
            ? NicheBlueprint::query()->findOrFail($validated['niche_blueprint_id'])
            : null;

        $updated = $action->execute($prospect, $blueprint);

        return redirect()
            ->back()
            ->with('success', "Demo wygenerowane dla {$updated->company_name}.")
            ->with('generated_pitch', [
                'company_name' => $updated->company_name,
                'url' => route('demo.show', $updated->pitch_token),
            ]);
    }
}
