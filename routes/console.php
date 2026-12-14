<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Publikasi otomatis artikel scheduled (butuh cron server: * * * * * php artisan schedule:run)
Schedule::command('articles:publish-scheduled')->everyMinute()->withoutOverlapping();
