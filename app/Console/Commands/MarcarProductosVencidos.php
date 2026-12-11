<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\VidaUtilService;
use Illuminate\Support\Facades\Log;

class MarcarProductosVencidos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventario:marcar-vencidos';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Marca automáticamente los productos vencidos como "Para Revisión"';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando proceso de marcado de productos vencidos...');
        $vidaUtilService = app(VidaUtilService::class);
        $contador = $vidaUtilService->marcarProductosVencidos();
        
        if ($contador > 0) {
            $this->info("✅ Se marcaron {$contador} productos para revisión");
            Log::info('Productos marcados para revisión automáticamente', [
                'cantidad' => $contador,
                'origen' => self::class,
            ]);
        } else {
            $this->info("ℹ️ No hay productos vencidos que marcar para revisión");
        }
        
        return Command::SUCCESS;
    }
}
