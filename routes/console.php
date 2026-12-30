<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// berjalan kalau cron hosting memanggil "php artisan schedule:run" tiap menit
Schedule::command('perpus:rawat')->hourly();
