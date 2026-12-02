<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\WerkenbijController;
use App\Models\Lead;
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

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/w/{tenant:slug}', [WerkenbijController::class, 'show'])->name('werkenbij.show');
Route::post('/w/{tenant:slug}', [WerkenbijController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('werkenbij.store');

Route::get('/magic/leads/{lead}', function (Lead $lead) {
    return response()->json([
        'id' => $lead->id,
        'full_name' => $lead->full_name,
        'phone' => $lead->phone,
    ]);
})->middleware(['signed', 'throttle:60,1'])->name('leads.magic-link');

require __DIR__.'/auth.php';
