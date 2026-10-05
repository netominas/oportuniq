<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('vagas:coletar')->everyThreeHours()->withoutOverlapping();
Schedule::command('vagas:verificar-links')->dailyAt('04:30');

// Publicação automática: 1 artigo em cada horário de WRITE_HOURS (liga com AUTO_WRITE=true)
Schedule::command('vagas:escrever', ['--limite' => 1])
    ->cron('0 '.config('portal.write_hours').' * * *')
    ->withoutOverlapping()
    ->when(fn () => config('portal.auto_write'));
