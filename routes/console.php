<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Programar comando para marcar productos vencidos diariamente
Schedule::command('inventario:marcar-vencidos')
    ->daily()
    ->at('09:00')
    ->description('Marcar asignaciones vencidas como "Para Revisión"');
