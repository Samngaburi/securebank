<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('savings:calculate-interest')
    ->monthly()
    ->at('00:00')
    ->onOneServer()
    ->appendOutputTo(storage_path('logs/interest_calculation.log'));
Schedule::command('bank:process-interest')->monthlyOn(1, '00:00');