<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\QrCode;
use App\Models\User;

class AdministrarQRs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'qr:administrar {action} {--usuario= : ID del usuario} {--codigo= : Código del QR}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Administrar códigos QR del sistema';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');
        
        switch ($action) {
            case 'listar':
                $this->listarQRs();
                break;
            case 'estadisticas':
                $this->mostrarEstadisticas();
                break;
            case 'desactivar':
                $this->desactivarQR();
                break;
            case 'reactivar':
                $this->reactivarQR();
                break;
            case 'limpiar':
                $this->limpiarQRsInactivos();
                break;
            default:
                $this->error('Acción no válida. Use: listar, estadisticas, desactivar, reactivar, limpiar');
                return 1;
        }
        
        return 0;
    }

    /**
     * Listar todos los QRs
     */
    private function listarQRs()
    {
        $qrs = QrCode::with('usuario')->get();
        
        $this->info('📋 Lista de Códigos QR:');
        $this->newLine();
        
        $headers = ['ID', 'Usuario', 'Código', 'Estado', 'Generado', 'Accesos', 'Último Acceso'];
        $rows = [];
        
        foreach ($qrs as $qr) {
            $rows[] = [
                $qr->id,
                $qr->usuario->name,
                substr($qr->codigo, 0, 10) . '...',
                $qr->activo ? '✅ Activo' : '❌ Inactivo',
                $qr->fecha_generacion->format('d/m/Y H:i'),
                $qr->veces_accedido,
                $qr->ultimo_acceso ? $qr->ultimo_acceso->format('d/m/Y H:i') : 'Nunca'
            ];
        }
        
        $this->table($headers, $rows);
    }

    /**
     * Mostrar estadísticas
     */
    private function mostrarEstadisticas()
    {
        $total = QrCode::count();
        $activos = QrCode::where('activo', true)->count();
        $inactivos = QrCode::where('activo', false)->count();
        $conAccesos = QrCode::where('veces_accedido', '>', 0)->count();
        $totalAccesos = QrCode::sum('veces_accedido');
        
        $this->info('📊 Estadísticas de Códigos QR:');
        $this->newLine();
        $this->line("Total de QRs: {$total}");
        $this->line("QRs Activos: {$activos}");
        $this->line("QRs Inactivos: {$inactivos}");
        $this->line("QRs con accesos: {$conAccesos}");
        $this->line("Total de accesos: {$totalAccesos}");
        
        // Top 5 más accedidos
        $topAccedidos = QrCode::with('usuario')
                             ->orderBy('veces_accedido', 'desc')
                             ->limit(5)
                             ->get();
        
        if ($topAccedidos->count() > 0) {
            $this->newLine();
            $this->info('🏆 Top 5 QRs más accedidos:');
            
            foreach ($topAccedidos as $index => $qr) {
                $this->line(($index + 1) . ". {$qr->usuario->name} - {$qr->veces_accedido} accesos");
            }
        }
    }

    /**
     * Desactivar QR
     */
    private function desactivarQR()
    {
        $usuarioId = $this->option('usuario');
        $codigo = $this->option('codigo');
        
        if ($usuarioId) {
            $qr = QrCode::where('usuario_id', $usuarioId)->first();
        } elseif ($codigo) {
            $qr = QrCode::where('codigo', $codigo)->first();
        } else {
            $this->error('Debe especificar --usuario=ID o --codigo=CODIGO');
            return;
        }
        
        if (!$qr) {
            $this->error('QR no encontrado');
            return;
        }
        
        $qr->desactivar();
        $this->info("✅ QR desactivado para: {$qr->usuario->name}");
    }

    /**
     * Reactivar QR
     */
    private function reactivarQR()
    {
        $usuarioId = $this->option('usuario');
        $codigo = $this->option('codigo');
        
        if ($usuarioId) {
            $qr = QrCode::where('usuario_id', $usuarioId)->first();
        } elseif ($codigo) {
            $qr = QrCode::where('codigo', $codigo)->first();
        } else {
            $this->error('Debe especificar --usuario=ID o --codigo=CODIGO');
            return;
        }
        
        if (!$qr) {
            $this->error('QR no encontrado');
            return;
        }
        
        $qr->update(['activo' => true]);
        $this->info("✅ QR reactivado para: {$qr->usuario->name}");
    }

    /**
     * Limpiar QRs inactivos antiguos
     */
    private function limpiarQRsInactivos()
    {
        $fechaLimite = now()->subMonths(6); // QRs inactivos de hace 6 meses
        
        $qrsEliminados = QrCode::where('activo', false)
                              ->where('updated_at', '<', $fechaLimite)
                              ->delete();
        
        $this->info("🧹 Se eliminaron {$qrsEliminados} QRs inactivos antiguos");
    }
}