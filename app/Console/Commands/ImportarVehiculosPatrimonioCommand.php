<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Inventario\AsignarProductosTrasIngresoAction;
use App\Models\Oficina;
use App\Models\Producto;
use App\Models\User;
use App\Support\ModalidadIngresoProducto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportarVehiculosPatrimonioCommand extends Command
{
    protected $signature = 'inventario:importar-vehiculos-patrimonio
                            {--dry-run : Simular sin crear ni asignar}
                            {--force : Sin confirmación}';

    protected $description = 'Importa vehículos municipales de patrimonio histórico y los asigna a la oficina del director del departamento';

    public function handle(AsignarProductosTrasIngresoAction $asignarAction): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $categoriaId = 14; // Automóviles

        $oficinas = $this->mapaOficinasDirectores();
        foreach ($oficinas as $depto => $nombreOficina) {
            if ($nombreOficina === null) {
                $this->error("No hay oficina mapeada para departamento: {$depto}");

                return self::FAILURE;
            }
        }

        $usuario = User::query()
            ->whereHas('roles', fn ($q) => $q->where('nombre', 'encargado_inventario')->where('user_roles.estado', 'activo'))
            ->orderBy('id')
            ->first()
            ?? User::query()->orderBy('id')->first();

        if ($usuario === null) {
            $this->error('No hay usuario para registrar asignaciones.');

            return self::FAILURE;
        }

        $filas = $this->vehiculosPlanilla();
        $this->info('Vehículos a procesar: '.count($filas));
        $this->info('Usuario: '.$usuario->name.' (#'.$usuario->id.')');
        if ($dryRun) {
            $this->warn('Modo simulación (--dry-run).');
        } elseif (! $this->option('force') && ! $this->confirm('¿Crear y asignar vehículos?')) {
            $this->warn('Cancelado.');

            return self::SUCCESS;
        }

        $creados = 0;
        $omitidos = 0;
        $errores = 0;

        foreach ($filas as $fila) {
            $patente = $this->normalizarPatente((string) $fila['placa']);
            $oficinaNombre = $oficinas[$fila['departamento']] ?? null;
            $oficina = Oficina::query()->where('nombre', $oficinaNombre)->first();

            if ($oficina === null) {
                $this->error("Oficina no encontrada: {$oficinaNombre} ({$fila['departamento']})");
                $errores++;

                continue;
            }

            $existente = Producto::query()->where('patente', $patente)->first();
            if ($existente !== null) {
                $this->line("Omitido {$patente}: ya existe #{$existente->id}");
                $omitidos++;

                continue;
            }

            $tipo = $this->mapearTipoVehiculo((string) $fila['vehiculo']);
            $combustible = $this->mapearCombustible($tipo);
            $marca = $this->limpiarMarca((string) $fila['marca']);
            $modelo = trim((string) $fila['modelo']);
            $nombre = trim($fila['vehiculo'].' '.$marca.($modelo !== '' ? ' '.$modelo : ''));
            $estadoFisico = ! empty($fila['no_operativo']) ? 'malo' : 'bueno';
            $obs = ['Patrimonio histórico municipal (planilla pólizas 2026).'];
            if (! empty($fila['no_operativo'])) {
                $obs[] = 'Máquina no operativa (sin permiso circulación / revisión técnica); sin seguro en planilla.';
            }
            $obs[] = 'Año, motor y chasis no informados en planilla (marcados S/I).';

            if ($dryRun) {
                $this->line("[sim] {$patente} → {$oficina->nombre} · {$nombre}");
                $creados++;

                continue;
            }

            try {
                DB::transaction(function () use (
                    $asignarAction,
                    $usuario,
                    $oficina,
                    $categoriaId,
                    $patente,
                    $tipo,
                    $combustible,
                    $marca,
                    $modelo,
                    $nombre,
                    $estadoFisico,
                    $obs,
                ): void {
                    $detalle = collect([
                        $modelo !== '' ? 'Modelo: '.$modelo : null,
                        'Tipo vehículo: '.$tipo,
                        'Año fabricación: S/I',
                        'Patente: '.$patente,
                        'Motor: S/I',
                        'Chasis: S/I',
                        'Combustible: '.ucfirst($combustible),
                    ])->filter()->implode(' | ');

                    $producto = Producto::create([
                        'tipo' => 'tangible',
                        'es_vehiculo' => true,
                        'es_fungible' => false,
                        'es_hechizo' => false,
                        'tipo_vehiculo' => $tipo,
                        'anio_fabricacion' => 2000,
                        'patente' => $patente,
                        'numero_motor' => 'S/I-'.$patente,
                        'numero_chasis' => 'S/I-'.$patente,
                        'tipo_combustible' => $combustible,
                        'codigo_barras' => 'VEH-'.$patente,
                        'numero_serie' => 'S/I-'.$patente,
                        'nombre' => Str::limit($nombre, 150, ''),
                        'descripcion' => $detalle,
                        'categoria_id' => $categoriaId,
                        'proveedor_id' => null,
                        'departamento_id' => null,
                        'oficina_id' => null,
                        'cantidad_agregada' => 1,
                        'stock_minimo' => 0,
                        'unidad_medida' => 'unidad',
                        'precio_compra' => null,
                        'precio_unitario' => null,
                        'precio_total_lote' => null,
                        'estado' => 'disponible',
                        'estado_fisico' => $estadoFisico,
                        'fecha_adquisicion' => null,
                        'vida_util' => ModalidadIngresoProducto::mesesVidaUtilPatrimonioHistorico(),
                        'fecha_vencimiento' => now()->addDays(ModalidadIngresoProducto::diasVidaUtilPatrimonioHistorico())->toDateString(),
                        'marca' => Str::limit($marca, 50, ''),
                        'ubicacion_fisica' => 'oficina',
                        'origen_ingreso' => ModalidadIngresoProducto::PATRIMONIO_HISTORICO,
                        'observaciones_individual' => implode(' ', $obs),
                    ]);

                    $asignarAction->execute(
                        $usuario,
                        (int) $oficina->id,
                        [$producto],
                        'Asignación patrimonial de vehículo municipal al director del departamento',
                    );

                    $producto->update(['estado' => 'asignado']);
                });

                $this->info("OK {$patente} → {$oficina->nombre}");
                $creados++;
            } catch (\Throwable $e) {
                $this->error("Error {$patente}: ".$e->getMessage());
                $errores++;
            }
        }

        $this->newLine();
        $this->info("Creados: {$creados} · Omitidos: {$omitidos} · Errores: {$errores}");

        return $errores > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @return array<string, string>
     */
    private function mapaOficinasDirectores(): array
    {
        return [
            'OBRAS' => 'Director/a Obras',
            'TRANSITO' => 'Director/a Transito',
            'DIDECO' => 'Directora de Dideco',
            'RENTAS' => 'Directora Finanzas',
            'SEGURIDAD' => 'Direccion de seguridad y SENDA',
        ];
    }

    /**
     * @return list<array{placa: string, vehiculo: string, marca: string, modelo: string, departamento: string, no_operativo?: bool}>
     */
    private function vehiculosPlanilla(): array
    {
        return [
            ['placa' => 'DS-XV13-7', 'vehiculo' => 'CAMION', 'marca' => 'VOLKSWAGEN', 'modelo' => 'CONSTELLATION 17280', 'departamento' => 'OBRAS'],
            ['placa' => 'BP-DP32-9', 'vehiculo' => 'CAMION', 'marca' => 'FORD CARGO', 'modelo' => 'CARGO 1717 E', 'departamento' => 'OBRAS'],
            ['placa' => 'BD-YD22-1', 'vehiculo' => 'BUS ESCOLAR', 'marca' => 'MERCEDES BENZ', 'modelo' => 'OF 1722 59', 'departamento' => 'TRANSITO'],
            ['placa' => 'DR-ZX10-1', 'vehiculo' => 'BUS', 'marca' => 'MERCEDES BENZ', 'modelo' => 'OF 1722 59', 'departamento' => 'DIDECO'],
            ['placa' => 'KL-VD52-K', 'vehiculo' => 'CAMION', 'marca' => 'HINO', 'modelo' => 'FC 1119 FULL ES', 'departamento' => 'OBRAS'],
            ['placa' => 'KP-YC82-0', 'vehiculo' => 'CAMIONETA', 'marca' => 'KIA', 'modelo' => 'FRONTIER 2.5', 'departamento' => 'OBRAS'],
            ['placa' => 'KB-DG13-4', 'vehiculo' => 'CAMIONETA', 'marca' => 'KIA', 'modelo' => 'FRONTIER 2.5', 'departamento' => 'OBRAS'],
            ['placa' => 'SL-YB52-5', 'vehiculo' => 'CAMION', 'marca' => 'MITSUBISHI', 'modelo' => 'CANTER 715 DC EU-5', 'departamento' => 'OBRAS'],
            ['placa' => 'TB-RP10-8', 'vehiculo' => 'CAMION', 'marca' => 'VOLKSWAGEN', 'modelo' => 'CONSTELLATION 26280', 'departamento' => 'OBRAS'],
            ['placa' => 'SU-9187-6', 'vehiculo' => 'CAMION', 'marca' => 'FORD', 'modelo' => 'F 14000', 'departamento' => 'OBRAS'],
            ['placa' => 'PL-4939-6', 'vehiculo' => 'CAMION', 'marca' => 'NISSAN', 'modelo' => 'UD 1400', 'departamento' => 'OBRAS'],
            ['placa' => 'GK-FY10-5', 'vehiculo' => 'CAMIONETA', 'marca' => 'NISSAN', 'modelo' => 'NAVARA 2.5', 'departamento' => 'OBRAS'],
            ['placa' => 'FZ-RT68-1', 'vehiculo' => 'CAMIONETA', 'marca' => 'NISSAN', 'modelo' => 'NAVARA 2.5', 'departamento' => 'TRANSITO'],
            ['placa' => 'GR-VC25-3', 'vehiculo' => 'AUTOMOVIL', 'marca' => 'SUZUKI', 'modelo' => 'ALTO GL 800 CC', 'departamento' => 'RENTAS'],
            ['placa' => 'KL-YF17-4', 'vehiculo' => 'CAMIONETA', 'marca' => 'MITSUBISHI', 'modelo' => 'L200 WORK CR 2.4', 'departamento' => 'DIDECO'],
            ['placa' => 'KL-YF18-2', 'vehiculo' => 'CAMIONETA', 'marca' => 'MITSUBISHI', 'modelo' => 'L200 KATANA CRM 2.4', 'departamento' => 'DIDECO'],
            ['placa' => 'RW-CX71-K', 'vehiculo' => 'ST. WAGON', 'marca' => 'HYUNDAI', 'modelo' => 'VENUE QX 1.6 MT PLUS', 'departamento' => 'OBRAS'],
            ['placa' => 'RW-CX72-8', 'vehiculo' => 'ST. WAGON', 'marca' => 'HYUNDAI', 'modelo' => 'VENUE QX 1.6 MT PLUS', 'departamento' => 'DIDECO'],
            ['placa' => 'TG-CL79-0', 'vehiculo' => 'ST. WAGON', 'marca' => 'HYUNDAI', 'modelo' => 'CRETA SU2ID MPI EXT 1.5', 'departamento' => 'SEGURIDAD'],
            ['placa' => 'SIN PLACA', 'vehiculo' => 'ALZA HOMBRE', 'marca' => 'ALO', 'modelo' => '13AJ E', 'departamento' => 'OBRAS'],
            ['placa' => 'SS-BV66-5', 'vehiculo' => 'MAQUINA IND.', 'marca' => 'CATERPILLAR', 'modelo' => '242D3', 'departamento' => 'OBRAS'],
            ['placa' => 'SL-YB51-7', 'vehiculo' => 'BACHEADORA', 'marca' => 'COLUMBIA', 'modelo' => 'AP 15', 'departamento' => 'OBRAS'],
            ['placa' => 'BH-1548-4', 'vehiculo' => 'TRACTOR', 'marca' => 'FORDSON', 'modelo' => 'SUPER DEXTA', 'departamento' => 'TRANSITO', 'no_operativo' => true],
            ['placa' => 'TP-LD53-4', 'vehiculo' => 'CAMIONETA', 'marca' => 'MAXUS', 'modelo' => 'T90 4WD 2.0 AUT.', 'departamento' => 'SEGURIDAD'],
            ['placa' => 'TP-RK38-4', 'vehiculo' => 'BUS', 'marca' => 'VOLVO', 'modelo' => 'B420R 4X2 EURO V', 'departamento' => 'TRANSITO'],
            ['placa' => 'TV-KK32-0', 'vehiculo' => 'MINI BUS', 'marca' => 'MAXUS', 'modelo' => 'DELIVER 9', 'departamento' => 'DIDECO'],
        ];
    }

    private function normalizarPatente(string $placa): string
    {
        $placa = strtoupper(trim($placa));
        if ($placa === '' || $placa === 'SIN PLACA') {
            return 'SINPLACA-ALO13AJE';
        }

        return $placa;
    }

    private function mapearTipoVehiculo(string $vehiculo): string
    {
        $clave = Str::upper(Str::ascii($vehiculo));

        return match (true) {
            str_contains($clave, 'CAMIONETA') => 'camioneta',
            str_contains($clave, 'CAMION') => 'camion',
            str_contains($clave, 'AUTOMOVIL'), str_contains($clave, 'ST. WAGON'), str_contains($clave, 'ST WAGON') => 'automovil',
            str_contains($clave, 'MOTO') => 'moto',
            str_contains($clave, 'MAQUINA'), str_contains($clave, 'TRACTOR'), str_contains($clave, 'ALZA'), str_contains($clave, 'BACHEADORA') => 'maquinaria',
            default => 'otro',
        };
    }

    private function mapearCombustible(string $tipoVehiculo): string
    {
        return match ($tipoVehiculo) {
            'camion', 'maquinaria', 'otro' => 'diesel',
            'automovil', 'camioneta', 'moto' => 'bencina',
            default => 'otro',
        };
    }

    private function limpiarMarca(string $marca): string
    {
        $marca = trim($marca);
        $reemplazos = [
            'MERCEDEZ BENZ' => 'Mercedes-Benz',
            'MERCEDES BENZ' => 'Mercedes-Benz',
            'CARTERPILLAR' => 'Caterpillar',
            'FORD CARGO' => 'Ford',
            'FORD ROJO' => 'Ford',
            'KIA OBRAS' => 'KIA',
            'KIA JARDINES' => 'KIA',
        ];

        $clave = strtoupper($marca);

        return $reemplazos[$clave] ?? $marca;
    }
}
