<?php

namespace App\Console\Commands;

use App\Models\ProductoOficina;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Console\Command;

class GenerarQRsMasivos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'qr:generar-masivos {--usuario= : ID específico del usuario} {--todos : Generar para todos los usuarios}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar códigos QR para usuarios del sistema';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Iniciando generación masiva de códigos QR...');
        
        if ($this->option('usuario')) {
            $this->generarQRUsuario($this->option('usuario'));
        } elseif ($this->option('todos')) {
            $this->generarQRTodos();
        } else {
            $this->error('Debe especificar --usuario=ID o --todos');
            return 1;
        }
        
        $this->info('✅ Proceso completado');
        return 0;
    }

    /**
     * Generar QR para un usuario específico
     */
    private function generarQRUsuario(int|string $usuarioId): void
    {
        $usuario = User::find($usuarioId);
        
        if (! $usuario) {
            $this->error("Usuario con ID {$usuarioId} no encontrado");
            return;
        }
        
        $this->info("Generando QR para: {$usuario->name}");
        
        $datosQR = $this->obtenerDatosQR($usuario);
        $qrCode = QrCode::crearOActualizarQR($usuario->id, $datosQR);
        
        $this->info("✅ QR generado: {$qrCode->url_publica}");
    }

    /**
     * Generar QR para todos los usuarios
     */
    private function generarQRTodos(): void
    {
        $usuarios = User::whereHas('roles', function ($query): void {
            $query->where('name', 'funcionario');
        })->get();
        
        $this->info("Encontrados {$usuarios->count()} funcionarios");
        
        $bar = $this->output->createProgressBar($usuarios->count());
        $bar->start();
        
        $exitosos = 0;
        $errores = 0;
        
        foreach ($usuarios as $usuario) {
            try {
                $datosQR = $this->obtenerDatosQR($usuario);
                QrCode::crearOActualizarQR($usuario->id, $datosQR);
                $exitosos++;
            } catch (\Exception $e) {
                $errores++;
                $this->error("\nError con usuario {$usuario->name}: " . $e->getMessage());
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        
        $this->newLine();
        $this->info("✅ Exitosos: {$exitosos}");
        $this->error("❌ Errores: {$errores}");
    }

    /**
     * Obtener datos del QR para un usuario
     */
    private function obtenerDatosQR(User $usuario): array
    {
        // Obtener productos asignados al funcionario
        $productosAsignados = $usuario->oficina_id
            ? ProductoOficina::with(['producto.categoria'])
                ->where('oficina_id', $usuario->oficina_id)
                ->where('estado', 'activa')
                ->where('cantidad_asignada', '>', 0)
                ->get()
            : collect();

        // Crear datos para el QR
        return [
            'funcionario' => [
                'nombre' => $usuario->name,
                'rut' => $usuario->rut,
                'departamento' => $usuario->departamento->nombre ?? 'Sin departamento',
                'oficina' => $usuario->oficina->nombre ?? 'Sin oficina'
            ],
            'productos' => $productosAsignados->map(function (ProductoOficina $asignacion): array {
                return [
                    'nombre' => $asignacion->producto->nombre,
                    'codigo_barras' => $asignacion->producto->codigo_barras,
                    'numero_serie' => $asignacion->producto->numero_serie,
                    'cantidad' => $asignacion->cantidad_asignada,
                    'categoria' => $asignacion->producto->categoria->nombre ?? 'Sin categoría',
                    'fecha_asignacion' => $asignacion->fecha_asignacion->format('d/m/Y')
                ];
            }),
            'fecha_generacion' => now()->format('d/m/Y H:i:s'),
            'total_productos' => $productosAsignados->sum('cantidad_asignada')
        ];
    }
}