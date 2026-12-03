<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Penerbitan retribusi tahunan otomatis setiap 1 Januari.
Schedule::command('retribusi:terbitkan')->yearlyOn(1, 1, '00:05');
