<?php

use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\LeadController as ClientLeadController;
use App\Http\Controllers\Client\ReportScheduleController;
use App\Http\Controllers\Magic\MagicLeadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\WerkenbijController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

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
});

Route::get('/settings/reports', [ReportScheduleController::class, 'edit'])->name('settings.reports.edit');
Route::patch('/settings/reports', [ReportScheduleController::class, 'update'])->name('settings.reports.update');

require __DIR__.'/auth.php';
