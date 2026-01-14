<?php 

use Illuminate\Support\Facades\Schedule;

Schedule::command('loans:process-payments')
    ->dailyAt('03:00')
    ->withoutOverlapping()
    ->onOneServer()
    ->emailOutputOnFailure('finance@example.com');
