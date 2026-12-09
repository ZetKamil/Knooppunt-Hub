<?php

use App\Http\Controllers\Admin\ProspectController;
use App\Http\Controllers\Admin\ProspectPitchController;
use App\Http\Controllers\Admin\TenantController as AdminTenantController;
use App\Http\Controllers\Admin\TenantFulfillmentController;
use App\Http\Controllers\Admin\TenantOperationsController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\LeadController as ClientLeadController;
use App\Http\Controllers\Client\ReportScheduleController;
use App\Http\Controllers\Contractor\TaskController as ContractorTaskController;
use App\Http\Controllers\Magic\MagicLeadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AgencyContactController;
use App\Http\Controllers\Public\ProspectDemoController;
use App\Http\Controllers\Public\WerkenbijController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'agency' => [
            'brand_name' => config('knooppunt.brand_name'),
            'legal_name' => config('knooppunt.legal_name'),
            'legal_form' => config('knooppunt.legal_form'),
            'street_address' => config('knooppunt.street_address'),
            'kbo_number' => config('knooppunt.kbo_number'),
            'vat_number' => config('knooppunt.vat_number'),
            'rpr_city' => config('knooppunt.rpr_city'),
            'city' => config('knooppunt.city'),
            'contact_email' => config('knooppunt.contact_email'),
            'privacy_email' => config('knooppunt.privacy_email'),
            'contact_phone' => config('knooppunt.contact_phone'),
        ],
    ]);
})->name('home');

Route::post('/contact', AgencyContactController::class)
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/w/{tenant:slug}', [WerkenbijController::class, 'show'])->name('werkenbij.show');
Route::post('/w/{tenant:slug}', [WerkenbijController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('werkenbij.store');

Route::get('/privacy', fn () => Inertia::render('Public/Privacy', [
    'agency' => [
        'brand_name' => config('knooppunt.brand_name'),
        'legal_name' => config('knooppunt.legal_name'),
        'legal_form' => config('knooppunt.legal_form'),
        'street_address' => config('knooppunt.street_address'),
        'kbo_number' => config('knooppunt.kbo_number'),
        'vat_number' => config('knooppunt.vat_number'),
        'privacy_email' => config('knooppunt.privacy_email'),
    ],
]))->name('privacy');

Route::get('/data-deletion', fn () => Inertia::render('Public/DataDeletion', [
    'agency' => [
        'brand_name' => config('knooppunt.brand_name'),
        'privacy_email' => config('knooppunt.privacy_email'),
    ],
]))->name('data-deletion');

Route::get('/demo/{prospect:pitch_token}', [ProspectDemoController::class, 'show'])->name('demo.show');
Route::post('/demo/{prospect:pitch_token}/simulate', [ProspectDemoController::class, 'simulate'])
    ->middleware('throttle:20,1')
    ->name('demo.simulate');

Route::middleware(['signed', 'throttle:60,1'])->group(function () {
    Route::get('/magic/leads/{lead}', [MagicLeadController::class, 'show'])->name('leads.magic-link');
    Route::patch('/magic/leads/{lead}', [MagicLeadController::class, 'update'])->name('leads.magic-link.update');
    Route::post('/magic/leads/{lead}/notes', [MagicLeadController::class, 'storeNote'])->name('leads.magic-link.note');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/leads', [ClientLeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/{lead}', [ClientLeadController::class, 'show'])->name('leads.show');
    Route::patch('/leads/{lead}', [ClientLeadController::class, 'update'])->name('leads.update');
    Route::post('/leads/{lead}/notes', [ClientLeadController::class, 'storeNote'])->name('leads.notes.store');
    Route::post('/leads/{lead}/quick-reply', [ClientLeadController::class, 'logQuickReply'])->name('leads.quick-reply');

    Route::get('/settings/reports', [ReportScheduleController::class, 'edit'])->name('settings.reports.edit');
    Route::patch('/settings/reports', [ReportScheduleController::class, 'update'])->name('settings.reports.update');
});

Route::middleware(['auth', 'verified', 'superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tenants', [AdminTenantController::class, 'index'])->name('tenants.index');
    Route::post('/tenants', [AdminTenantController::class, 'store'])->name('tenants.store');
    Route::get('/tenants/{tenant}', [AdminTenantController::class, 'show'])->name('tenants.show');
    Route::patch('/tenants/{tenant}', [AdminTenantController::class, 'update'])->name('tenants.update');
    Route::post('/tenants/{tenant}/rotate-api-key', [AdminTenantController::class, 'rotateApiKey'])->name('tenants.rotate-api-key');
    Route::patch('/tenants/{tenant}/toggle-active', [AdminTenantController::class, 'toggleActive'])->name('tenants.toggle-active');

    Route::post('/tenants/{tenant}/campaigns', [TenantOperationsController::class, 'storeCampaign'])->name('tenants.campaigns.store');
    Route::post('/tenants/{tenant}/campaigns/{campaign}/stats', [TenantOperationsController::class, 'storeAdStat'])
        ->scopeBindings()
        ->name('tenants.campaigns.stats.store');
    Route::post('/tenants/{tenant}/agency-updates', [TenantOperationsController::class, 'storeAgencyUpdate'])->name('tenants.agency-updates.store');
    Route::post('/tenants/{tenant}/sync-stats', [TenantOperationsController::class, 'syncStats'])->name('tenants.sync-stats');

    Route::get('/prospects', [ProspectController::class, 'index'])->name('prospects.index');
    Route::post('/prospects', [ProspectController::class, 'store'])->name('prospects.store');
    Route::patch('/prospects/{prospect}', [ProspectController::class, 'update'])->name('prospects.update');
    Route::post('/prospects/{prospect}/audit', [ProspectController::class, 'audit'])->name('prospects.audit');
    Route::post('/prospects/{prospect}/convert', [ProspectController::class, 'convert'])->name('prospects.convert');
    Route::post('/prospects/import-csv', [ProspectController::class, 'importCsv'])->name('prospects.import');
    Route::get('/prospects/export-csv', [ProspectController::class, 'exportCsv'])->name('prospects.export');
    Route::post('/prospects/{prospect}/pitch', ProspectPitchController::class)->name('prospects.pitch');

    Route::post('/tenants/{tenant}/apply-blueprint', [TenantFulfillmentController::class, 'applyBlueprint'])->name('tenants.apply-blueprint');
    Route::post('/tenants/{tenant}/assets', [TenantFulfillmentController::class, 'storeAsset'])->name('tenants.assets.store');
    Route::post('/tenants/{tenant}/dbr-import', [TenantFulfillmentController::class, 'importDbr'])->name('tenants.dbr-import');
    Route::patch('/tenants/{tenant}/tasks/{task}', [TenantFulfillmentController::class, 'updateTask'])
        ->scopeBindings()
        ->name('tenants.tasks.update');
});

Route::middleware(['auth', 'verified', 'contractor'])->prefix('contractor')->name('contractor.')->group(function () {
    Route::get('/tasks', [ContractorTaskController::class, 'index'])->name('tasks.index');
    Route::patch('/tasks/{task}', [ContractorTaskController::class, 'update'])->name('tasks.update');
});

require __DIR__.'/auth.php';
