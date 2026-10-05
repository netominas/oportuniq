<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('vagas:coletar')->everyThreeHours()->withoutOverlapping();
Schedule::command('vagas:verificar-links')->dailyAt('04:30');

// Publicação automática: liga com AUTO_WRITE=true no .env
Schedule::command('vagas:escrever', ['--limite' => config('portal.articles_per_hour')])
    ->hourly()->between('7:00', '22:00')
    ->withoutOverlapping()
    ->when(fn () => config('portal.auto_write'));
