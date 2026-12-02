<?php

use Illuminate\Support\Facades\Schedule;

Schedule::useCache('database');

if (config('workflows.cron_worker')) {
    Schedule::command('queue:work database --queue=school-mail --stop-when-empty --max-time=40 --timeout=25 --tries=4')
        ->name('bagimu-school-mail')
        ->everyMinute()
        ->onOneServer()
        ->withoutOverlapping(3);
}
