<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Prospects\ConvertProspectToTenantAction;
use App\Enums\ProspectStatus;
use App\Http\Controllers\Controller;
use App\Jobs\AuditProspectJob;
use App\Models\NicheBlueprint;
use App\Models\Prospect;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Super Admin private sales CRM for managing VDAB/KBO prospects, CSV import/export, and conversion.
 */
class ProspectController extends Controller
{
    /**
     * Display a filtered, paginated list of sales prospects.
     */
    public function index(Request $request): Response
    {
        $city = $request->string('city')->trim()->value() ?: null;
        $industry = $request->string('industry')->trim()->value() ?: null;
        $status = $request->string('status')->trim()->value() ?: null;
        $followUp = $request->string('follow_up')->trim()->value() ?: null;
        $search = $request->string('search')->trim()->value() ?: null;

        $prospects = Prospect::query()
            ->select([
                'id',
                'source',
                'company_name',
                'industry',
                'city',
                'owner_name',
                'phone',
                'email',
                'website_url',
                'vdab_vacancy_url',
                'status',
                'pitch_token',
                'niche_blueprint_id',
                'ai_audit_summary',
                'next_follow_up_at',
                'notes',
            ])
            ->when($city !== null, fn ($q) => $q->where('city', 'like', "%{$city}%"))
            ->when($industry !== null, fn ($q) => $q->where('industry', 'like', "%{$industry}%"))
            ->when($status !== null, fn ($q) => $q->where('status', $status))
            ->when($followUp === 'due', fn ($q) => $q->whereNotNull('next_follow_up_at')->where('next_follow_up_at', '<=', now()->endOfDay()))
            ->when($search !== null, fn ($q) => $q->where(function ($sub) use ($search): void {
                $sub->where('company_name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%");
            }))
            ->orderByRaw('CASE WHEN next_follow_up_at IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('next_follow_up_at')
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return Inertia::render('Admin/Prospects/Index', [
            'prospects' => $prospects,
            'filters' => [
                'city' => $city,
                'industry' => $industry,
                'status' => $status,
                'follow_up' => $followUp,
                'search' => $search,
            ],
            'statuses' => collect(ProspectStatus::cases())->map(fn (ProspectStatus $s): array => [
                'value' => $s->value,
                'label' => $s->label(),
            ])->all(),
            'blueprints' => NicheBlueprint::query()
                ->select(['id', 'name'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Store a manually added prospect from VDAB/KBO research.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email:rfc', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'vdab_vacancy_url' => ['nullable', 'url', 'max:255'],
            'status' => ['sometimes', 'string', Rule::enum(ProspectStatus::class)],
            'next_follow_up_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        Prospect::create([
            ...$validated,
            'source' => 'vdab_kbo',
            'status' => $validated['status'] ?? ProspectStatus::New->value,
        ]);

        return redirect()
            ->route('admin.prospects.index')
            ->with('success', 'Prospect został dodany.');
    }

    /**
     * Dispatch an asynchronous SSRF-hardened AI website audit for the prospect.
     */
    public function audit(Prospect $prospect): RedirectResponse
    {
        if (! $prospect->website_url) {
            return redirect()->back()->withErrors(['audit' => 'Najpierw podaj adres WWW (website_url) firmy.']);
        }

        AuditProspectJob::dispatch($prospect->id);

        return redirect()
            ->back()
            ->with('success', "Audyt AI dla {$prospect->company_name} został zakolejkowany.");
    }

    /**
     * Quick-edit prospect status, follow-up date, and call notes.
     */
    public function update(Request $request, Prospect $prospect): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::enum(ProspectStatus::class)],
            'next_follow_up_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $prospect->fill([
            'status' => $validated['status'],
            'next_follow_up_at' => isset($validated['next_follow_up_at'])
                ? Carbon::parse($validated['next_follow_up_at'])
                : null,
            'notes' => $validated['notes'] ?? null,
            'last_contacted_at' => now(),
        ]);
        $prospect->save();

        return redirect()
            ->back()
            ->with('success', 'Zaktualizowano prospecta.');
    }

    /**
     * Convert a prospect into an active client tenant and owner user.
     */
    public function convert(
        Request $request,
        Prospect $prospect,
        ConvertProspectToTenantAction $action,
    ): RedirectResponse {
        $validated = $request->validate([
            'owner_email' => ['nullable', 'email:rfc', 'max:255'],
        ]);

        try {
            $result = $action->execute($prospect, $validated['owner_email'] ?? null);
        } catch (DomainException $e) {
            return redirect()
                ->back()
                ->withErrors(['convert' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.tenants.show', $result['tenant']->id)
            ->with('success', 'Prospect skonwertowany na nowego klienta!')
            ->with('generated_secrets', [
                'api_key' => $result['plain_api_key'],
                'temporary_password' => $result['temporary_password'],
            ]);
    }

    /**
     * Import prospects from a CSV file while neutralizing potential formula-injection payloads.
     */
    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'rb');
        if ($handle === false) {
            return redirect()->back()->withErrors(['file' => 'Nie udało się odczytać pliku CSV.']);
        }

        $imported = 0;
        $headerSkipped = false;

        while (($row = fgetcsv($handle, 4096, ',')) !== false && $imported < 1000) {
            if (! $headerSkipped) {
                $headerSkipped = true;
                // Skip header row if the first column matches expected column name.
                if (strtolower(trim((string) ($row[0] ?? ''))) === 'company_name') {
                    continue;
                }
            }

            $companyName = $this->sanitizeCsvInput($row[0] ?? '');
            if ($companyName === '') {
                continue;
            }

            Prospect::create([
                'source' => 'csv_import',
                'company_name' => $companyName,
                'industry' => $this->sanitizeCsvInput($row[1] ?? '') ?: null,
                'city' => $this->sanitizeCsvInput($row[2] ?? '') ?: null,
                'owner_name' => $this->sanitizeCsvInput($row[3] ?? '') ?: null,
                'phone' => $this->sanitizeCsvInput($row[4] ?? '') ?: null,
                'email' => filter_var(trim((string) ($row[5] ?? '')), FILTER_VALIDATE_EMAIL) ?: null,
                'website_url' => filter_var(trim((string) ($row[6] ?? '')), FILTER_VALIDATE_URL) ?: null,
                'vdab_vacancy_url' => filter_var(trim((string) ($row[7] ?? '')), FILTER_VALIDATE_URL) ?: null,
                'notes' => $this->sanitizeCsvInput($row[8] ?? '') ?: null,
                'status' => ProspectStatus::New,
            ]);

            $imported++;
        }

        fclose($handle);

        return redirect()
            ->route('admin.prospects.index')
            ->with('success', "Zaimportowano {$imported} firm z CSV.");
    }

    /**
     * Stream prospects to CSV with formula-injection neutralization on every exported cell.
     */
    public function exportCsv(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'wb');
            if ($output === false) {
                return;
            }

            fputcsv($output, [
                'company_name',
                'industry',
                'city',
                'owner_name',
                'phone',
                'email',
                'website_url',
                'vdab_vacancy_url',
                'status',
                'notes',
            ]);

            Prospect::query()
                ->select([
                    'id',
                    'company_name',
                    'industry',
                    'city',
                    'owner_name',
                    'phone',
                    'email',
                    'website_url',
                    'vdab_vacancy_url',
                    'status',
                    'notes',
                ])
                ->chunkById(200, function (Collection $prospects) use ($output): void {
                    foreach ($prospects as $prospect) {
                        fputcsv($output, [
                            $this->sanitizeCsvOutput($prospect->company_name),
                            $this->sanitizeCsvOutput($prospect->industry),
                            $this->sanitizeCsvOutput($prospect->city),
                            $this->sanitizeCsvOutput($prospect->owner_name),
                            $this->sanitizeCsvOutput($prospect->phone),
                            $this->sanitizeCsvOutput($prospect->email),
                            $this->sanitizeCsvOutput($prospect->website_url),
                            $this->sanitizeCsvOutput($prospect->vdab_vacancy_url),
                            $this->sanitizeCsvOutput($prospect->status->value),
                            $this->sanitizeCsvOutput($prospect->notes),
                        ]);
                    }
                });

            fclose($output);
        }, 'prospects-export.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Strip leading formula-triggering characters from imported CSV cells.
     */
    private function sanitizeCsvInput(?string $value): string
    {
        return ltrim(trim((string) $value), "=+\-@\t\r");
    }

    /**
     * Prefix exported CSV cells starting with formula characters to prevent spreadsheet execution.
     */
    private function sanitizeCsvOutput(?string $value): string
    {
        $text = (string) $value;

        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$text;
        }

        return $text;
    }
}
