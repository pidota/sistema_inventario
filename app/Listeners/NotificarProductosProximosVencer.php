<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\ProductosProximosVencer;
use Illuminate\Support\Facades\Log;

class NotificarProductosProximosVencer
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ProductosProximosVencer $event): void
    {
        Log::info('Productos próximos a vencer detectados', [
            'productos_count' => $event->productos->count(),
            'estadisticas' => $event->estadisticas
        ]);

        // Aquí podrías agregar lógica para enviar notificaciones por email
        // o cualquier otro sistema de notificación
    }
}
