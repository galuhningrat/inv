<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('intangible:check-expiry')
    ->dailyAt('07:30')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('borrowings:remind-overdue')
    ->dailyAt('07:30')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Schedule::command('email-notifications:recover-queue')
    ->everyFiveMinutes()
    ->withoutOverlapping();
