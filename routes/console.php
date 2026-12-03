<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Purge GDPR-expired leads every night at 02:00 without overlapping runs.
Schedule::command('gdpr:purge-expired')
    ->dailyAt('02:00')
    ->withoutOverlapping();

// Evaluate per-tenant custom report schedules (and Monday 08:00 defaults) every hour.
Schedule::command('reports:weekly-digest')
    ->hourly()
    ->withoutOverlapping();

// Sync external ad and analytics stats hourly for active tenants.
Schedule::command('stats:sync')
    ->hourly()
    ->withoutOverlapping();
