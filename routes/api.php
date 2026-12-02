<?php

use App\Http\Controllers\Api\V1\LeadController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/v1/leads', [LeadController::class, 'store'])
    ->middleware(['api.tenant', 'throttle:30,1']);
