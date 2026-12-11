<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\VidaUtilService;
use Illuminate\Support\Facades\Log;

class ProcesarProductosVencidos implements ShouldQueue
{
    use Queueable;

    protected $vidaUtilService;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        $this->vidaUtilService = new VidaUtilService();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Iniciando procesamiento de productos vencidos en segundo plano');
        
        try {
            $productosMarcados = $this->vidaUtilService->marcarProductosVencidos();
            
            Log::info("Procesamiento completado: {$productosMarcados} productos marcados para revisión");
            
        } catch (\Exception $e) {
            Log::error('Error al procesar productos vencidos: ' . $e->getMessage());
            throw $e;
        }
    }
}
