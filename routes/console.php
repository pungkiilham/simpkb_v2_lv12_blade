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

// Auto-logout di luar jam kerja (window 17:00-06:00 WIB, promo 22 Des 2026):
// purge semua sesi per jam. Pengganti blok purge lama dailyAt('15:00') &
// dailyAt('18:00') — purge 15:00 malah mematikan sesi pada jam kerja.
// Cron server memanggil command ini langsung per jam (menit-05) tanpa
// menyalakan scheduler penuh (job WA masih ON HOLD sampai go-live).
Schedule::command('jamkerja:purge-sesi')
    ->hourly()
    ->timezone('Asia/Jakarta')
    ->name('jamkerja-purge-sesi');

Schedule::job(new CollectVehicleReminderCandidatesJob())
    ->dailyAt('08:00')
    ->timezone('Asia/Jakarta')
    ->name('collect-wa-vehicle-reminders');

Schedule::job(new SendVehicleReminderJob())
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->name('send-next-wa-vehicle-reminder');
