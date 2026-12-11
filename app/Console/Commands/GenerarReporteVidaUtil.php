<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\VidaUtilService;
use Illuminate\Support\Facades\Log;

class GenerarReporteVidaUtil extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventario:reporte-vida-util {--email : Enviar reporte por email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Genera un reporte de vida útil de productos y opcionalmente lo envía por email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generando reporte de vida útil de productos...');
        $vidaUtilService = app(VidaUtilService::class);
        $estadisticas = $vidaUtilService->getEstadisticas();

        // Mostrar estadísticas
        $this->table(
            ['Métrica', 'Cantidad'],
            [
                ['Total Productos con Fecha', $estadisticas['total']],
                ['Productos Vencidos', $estadisticas['vencidos']],
                ['Productos por Vencer (ventana configurada)', $estadisticas['por_vencer']],
                ['Productos para Revisión', $estadisticas['para_revision']],
                ['Productos en Buen Estado', $estadisticas['buen_estado']],
            ]
        );

        // Log del reporte
        Log::info('Reporte de vida útil generado', [
            'productos_vencidos' => $estadisticas['vencidos'],
            'productos_por_vencer' => $estadisticas['por_vencer'],
            'productos_para_revision' => $estadisticas['para_revision'],
            'productos_buen_estado' => $estadisticas['buen_estado'],
            'total_productos' => $estadisticas['total'],
            'fecha_reporte' => now(),
        ]);

        $this->info('✅ Reporte generado exitosamente');
        
        return Command::SUCCESS;
    }
}
