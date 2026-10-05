<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('vagas:verificar-links')->dailyAt('04:30');
