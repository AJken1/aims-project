<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule lifecycle checks daily at 2 AM
Schedule::command('inventory:check-lifecycle')
    ->dailyAt('02:00')
    ->timezone('UTC');
