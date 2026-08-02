<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Generates today's pending reminders and sends the admin daily digest at midnight.
Schedule::command('crm:scan-reminders')
    ->dailyAt('00:00')
    ->withoutOverlapping(10);

// Actual client-facing dispatch is delayed to 09:30 AM so clients aren't messaged at midnight.
Schedule::command('crm:send-reminders')
    ->dailyAt('09:30')
    ->withoutOverlapping(10);

// Keeps the festival calendar populated with Indian public holidays for the upcoming year.
Schedule::command('crm:sync-holidays')
    ->yearlyOn(1, 1, '01:00')
    ->withoutOverlapping(10);
