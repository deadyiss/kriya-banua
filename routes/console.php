<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// UC-03 & FR-20: Jalankan pembatalan otomatis checkout kedaluwarsa setiap menit
Schedule::command('orders:expire-unpaid')->everyMinute()->withoutOverlapping();
