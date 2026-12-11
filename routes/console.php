<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Generate jadwal AI setiap hari jam 03:00 subuh (hanya production)
if (app()->environment('production')) {
    Schedule::command('ai:generate-schedule')
        ->dailyAt('03:00')
        ->timezone('Asia/Jakarta')
        ->appendOutputTo(storage_path('logs/ai-schedule.log'));
}
