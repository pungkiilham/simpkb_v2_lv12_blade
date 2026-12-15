<?php

use App\Jobs\CollectVehicleReminderCandidatesJob;
use App\Jobs\SendVehicleReminderJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Hapus semua sesi yang tersimpan di database setiap pukul 15:00 dan 18:00 WIB
Schedule::call(function () {
    DB::table('sessions')->delete();
})->dailyAt('15:00')->timezone('Asia/Jakarta')->name('clear-sessions-15:00');

Schedule::call(function () {
    DB::table('sessions')->delete();
})->dailyAt('18:00')->timezone('Asia/Jakarta')->name('clear-sessions-18:00');

Schedule::job(new CollectVehicleReminderCandidatesJob())
    ->dailyAt('08:00')
    ->timezone('Asia/Jakarta')
    ->name('collect-wa-vehicle-reminders');

Schedule::job(new SendVehicleReminderJob())
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->name('send-next-wa-vehicle-reminder');
