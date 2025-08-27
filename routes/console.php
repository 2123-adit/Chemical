<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule email notifications for expired materials
Schedule::command('materials:send-expired-notifications')
    ->dailyAt('08:00')
    ->timezone('Asia/Jakarta')
    ->name('Daily Expired Materials Notification')
    ->description('Send daily email notifications for expired and expiring materials')
    ->onFailure(function () {
        \Log::error('Failed to send expired materials notifications');
    })
    ->onSuccess(function () {
        \Log::info('Successfully sent expired materials notifications');
    });
