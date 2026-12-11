<?php

namespace App\Services;

use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\QrCode;
use App\Models\QrOficina;
use App\Models\User;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventarioQrService
{
    /**
     * @return array{datosQR: array<string,mixed>, productosAsignados: Collection<int, ProductoOficina>, qrCodeBase64: ?string, publicUrl: ?string}
     */
    public function generarQrPersonal(User $usuario, bool $soloConCantidadMayorACero = false): array
    {
        // Un director puede estar a cargo de múltiples oficinas.
        // Para QR personal, consideramos todas las oficinas donde `oficinas.id_encargado = usuario.id`.
        // Si no existen (datos antiguos), usamos `users.oficina_id` como fallback.
        $oficinasEncargadasIds = Oficina::where('id_encargado', $usuario->id)->pluck('id');
        $oficinasIds = $oficinasEncargadasIds->isNotEmpty()
            ? $oficinasEncargadasIds
            : ($usuario->oficina_id ? collect([$usuario->oficina_id]) : collect());

        $query = ProductoOficina::whereIn('oficina_id', $oficinasIds)
            ->where('estado', 'activa')
            ->with(['producto.categoria', 'oficina']);

        if ($soloConCantidadMayorACero) {
            $query->where('cantidad_asignada', '>', 0);
        }

        $productosAsignados = $oficinasIds->isNotEmpty() ? $query->get() : collect();

        $oficinasInfo = $oficinasIds->isNotEmpty()
            ? Oficina::whereIn('id', $oficinasIds)->with('departamento')->get()
            : collect();

        $departamentoNombre = $oficinasInfo->pluck('departamento.nombre')->unique()->filter()->first()
            ?? $usuario->departamento->nombre
            ?? 'Sin departamento';

        $oficinaNombre = $oficinasInfo->count() > 1
            ? 'Varias oficinas'
            : ($oficinasInfo->first()->nombre ?? 'Sin oficina');

        $datosQR = [
            'funcionario' => [
                'nombre' => $usuario->name,
                'rut' => $usuario->rut,
                'departamento' => $departamentoNombre,
                'oficina' => $oficinaNombre,
            ],
            'productos' => $productosAsignados->map(function ($asignacion) {
                $producto = $asignacion->producto;

                return [
                    'producto_id' => $producto->id,
                    'identificador_unico' => (string) $producto->id,
                    'nombre' => $producto->nombre,
                    'categoria' => $producto->categoria->nombre ?? 'Sin categoría',
                    'cantidad' => $asignacion->cantidad_asignada,
                    'codigo_barras' => $producto->codigo_barras,
                    'numero_serie' => $producto->numeroSerieParaMostrar('S/N'),
                    'estado_fisico' => $producto->estado_fisico ?? 'bueno',
                    'factura' => $producto->ordenCompra->numero_orden ?? '-',
                    'folio' => $producto->folio,
                    'folio_cartola' => $producto->folioCartolaOficina(),
                    'origen_ingreso' => $producto->origen_ingreso,
                    'orden_id' => $producto->orden_compra_id ?? null,
                    'fecha_asignacion' => $asignacion->fecha_asignacion->format('d/m/Y'),
                ];
            })->toArray(),
            'total_productos' => $productosAsignados->sum('cantidad_asignada'),
            'fecha_generacion' => now()->format('d/m/Y H:i:s'),
        ];

        $qrCodeBase64 = null;
        $publicUrl = null;

        try {
            $qrCode = QrCode::crearOActualizarQR($usuario->id, $datosQR);
            $publicUrl = $qrCode->url_publica;
            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data='.urlencode($publicUrl);
            $qrImageData = file_get_contents($qrUrl);

            if ($qrImageData !== false) {
                $qrCodeBase64 = base64_encode($qrImageData);
            } else {
                Log::error('Error obteniendo QR desde QR Server API');
            }
        } catch (Exception $e) {
            Log::error('Error generando QR: '.$e->getMessage());
        }

        return [
            'datosQR' => $datosQR,
            'productosAsignados' => $productosAsignados,
            'qrCodeBase64' => $qrCodeBase64,
            'publicUrl' => $publicUrl,
        ];
    }

    /**
     * @return Collection<int, Oficina>
     */
    public function obtenerOficinasEncargadas(User $usuario): Collection
    {
        return Oficina::where('id_encargado', $usuario->id)
            ->with(['departamento', 'users', 'qrActivo'])
            ->get();
    }

    public function generarQrOficinaFuncionario(User $usuario, int $oficinaId): QrOficina
    {
        $oficina = Oficina::with(['departamento', 'encargado'])->findOrFail($oficinaId);
        if ((int) $oficina->id_encargado !== (int) $usuario->id) {
            throw new \RuntimeException('No tienes permisos para generar el QR de esta oficina.');
        }

        return DB::transaction(function () use ($oficina, $usuario) {
            $productosOficina = $this->productosActivosDeOficina((int) $oficina->id);

            return QrOficina::crearOActualizarQR(
                (int) $oficina->id,
                (int) $usuario->id,
                $this->construirDatosQrOficina($oficina, $productosOficina),
            );
        });
    }

    /**
     * @return array{
     *   oficina: Oficina,
     *   qrOficina: QrOficina,
     *   datosQR: array<string, mixed>,
     *   publicUrl: string,
     *   qrImagenUrl: string|null,
     *   productosLista: Collection<int, array<string, mixed>>,
     *   totalProductos: int
     * }
     */
    public function vistaQrOficinaDelUsuario(User $usuario, bool $regenerar = false): array
    {
        if (! $usuario->oficina_id) {
            throw new \RuntimeException('No tienes una oficina asignada. Contacta al administrador.');
        }

        $oficinaId = (int) $usuario->oficina_id;
        $oficina = Oficina::with(['departamento', 'encargado'])->findOrFail($oficinaId);

        if ($this->productosActivosDeOficina($oficinaId)->isEmpty()) {
            $this->desactivarQrDeOficina($oficinaId);

            if ($regenerar) {
                throw new \RuntimeException('No hay productos activos en tu oficina para generar el código QR.');
            }

            return $this->construirVistaQrVacia($oficina);
        }

        if ($regenerar || ! QrOficina::where('oficina_id', $oficinaId)->where('activo', true)->exists()) {
            $generado = $this->generarQrOficinaDelUsuario($usuario);

            return $this->construirVistaQrDesdeModelo($generado['oficina'], $generado['qrOficina']);
        }

        $qrOficina = $this->sincronizarEstadoQrOficina($oficinaId, (int) $usuario->id);

        if (! $qrOficina) {
            return $this->construirVistaQrVacia($oficina);
        }

        return $this->construirVistaQrDesdeModelo($oficina, $qrOficina);
    }

    /**
     * Alinea el QR con el inventario real de la oficina.
     * Sin productos → desactiva QR. Con productos → crea el QR si no existe o actualiza el snapshot activo.
     */
    public function sincronizarEstadoQrOficina(int $oficinaId, ?int $usuarioId = null): ?QrOficina
    {
        $productosOficina = $this->productosActivosDeOficina($oficinaId);

        if ($productosOficina->isEmpty()) {
            $this->desactivarQrDeOficina($oficinaId);

            return null;
        }

        $oficina = Oficina::with(['departamento', 'encargado'])->findOrFail($oficinaId);
        $datosQr = $this->construirDatosQrOficina($oficina, $productosOficina);
        $generadorId = $this->resolverUsuarioGeneradorQr($oficina, $usuarioId);

        $qrOficina = QrOficina::query()
            ->where('oficina_id', $oficinaId)
            ->where('activo', true)
            ->latest()
            ->first();

        if (! $qrOficina) {
            return QrOficina::crearOActualizarQR($oficinaId, $generadorId, $datosQr);
        }

        $actualizacion = [
            'datos_qr' => $datosQr,
            'fecha_generacion' => now(),
            'generado_por' => $generadorId,
        ];
        $qrOficina->update($actualizacion);

        return $qrOficina->fresh();
    }

    private function resolverUsuarioGeneradorQr(Oficina $oficina, ?int $usuarioId): int
    {
        if ($usuarioId !== null && $usuarioId > 0) {
            return $usuarioId;
        }

        if ($oficina->id_encargado) {
            return (int) $oficina->id_encargado;
        }

        $encargadoInventario = User::whereHas('roles', function ($query): void {
            $query->where('roles.nombre', 'encargado_inventario')
                ->where('user_roles.estado', 'activo');
        })->first();

        if ($encargadoInventario) {
            return (int) $encargadoInventario->id;
        }

        $fallbackUserId = User::query()->orderBy('id')->value('id');

        if ($fallbackUserId === null) {
            throw new \RuntimeException('No se pudo determinar el usuario generador del QR de oficina.');
        }

        return (int) $fallbackUserId;
    }

    private function desactivarQrDeOficina(int $oficinaId): void
    {
        QrOficina::query()
            ->where('oficina_id', $oficinaId)
            ->where('activo', true)
            ->each(fn (QrOficina $qr) => $qr->desactivar());
    }

    /**
     * @return array{
     *   oficina: Oficina,
     *   qrOficina: null,
     *   datosQR: array<string, mixed>,
     *   publicUrl: string,
     *   qrImagenUrl: null,
     *   productosLista: Collection<int, never>,
     *   totalProductos: int
     * }
     */
    private function construirVistaQrVacia(Oficina $oficina): array
    {
        return [
            'oficina' => $oficina,
            'qrOficina' => null,
            'datosQR' => [],
            'publicUrl' => '',
            'qrImagenUrl' => null,
            'productosLista' => collect(),
            'totalProductos' => 0,
        ];
    }

    /**
     * @return array{
     *   oficina: Oficina,
     *   qrOficina: QrOficina,
     *   datosQR: array<string, mixed>,
     *   publicUrl: string,
     *   qrImagenUrl: string|null,
     *   productosLista: Collection<int, array<string, mixed>>,
     *   totalProductos: int
     * }
     */
    private function construirVistaQrDesdeModelo(Oficina $oficina, QrOficina $qrOficina): array
    {
        $datosQR = is_array($qrOficina->datos_qr) ? $qrOficina->datos_qr : [];
        $productosLista = collect($datosQR['productos'] ?? []);

        return [
            'oficina' => $oficina,
            'qrOficina' => $qrOficina,
            'datosQR' => $datosQR,
            'publicUrl' => $qrOficina->url_publica,
            'qrImagenUrl' => $qrOficina->imagen_qr_url,
            'productosLista' => $productosLista,
            'totalProductos' => (int) ($datosQR['total_productos'] ?? $productosLista->sum(fn (array $p) => (int) ($p['cantidad'] ?? 0))),
        ];
    }

    /**
     * @return array{oficina: Oficina, qrOficina: QrOficina}
     */
    public function generarQrOficinaDelUsuario(User $usuario): array
    {
        if (! $usuario->oficina_id) {
            throw new \RuntimeException('No tienes una oficina asignada. Contacta al administrador.');
        }

        $oficina = Oficina::with(['departamento', 'encargado'])->findOrFail($usuario->oficina_id);
        $productosOficina = $this->productosActivosDeOficina((int) $oficina->id);

        if ($productosOficina->isEmpty()) {
            throw new \RuntimeException('No hay productos activos en tu oficina para generar el código QR.');
        }

        $qrOficina = QrOficina::crearOActualizarQR(
            (int) $oficina->id,
            (int) $usuario->id,
            $this->construirDatosQrOficina($oficina, $productosOficina),
        );

        return [
            'oficina' => $oficina,
            'qrOficina' => $qrOficina,
        ];
    }

    public function generarQrOficinaDirector(User $usuario, int $oficinaId): QrOficina
    {
        $oficina = Oficina::with(['departamento', 'encargado'])->findOrFail($oficinaId);
        if ((int) $oficina->id_encargado !== (int) $usuario->id) {
            throw new \RuntimeException('No eres encargado de esta oficina');
        }

        $productosOficina = $this->productosActivosDeOficina((int) $oficina->id);

        if ($productosOficina->isEmpty()) {
            throw new \RuntimeException('No hay productos asignados en esta oficina para generar un código QR.');
        }

        return QrOficina::crearOActualizarQR(
            (int) $oficina->id,
            (int) $usuario->id,
            $this->construirDatosQrOficina($oficina, $productosOficina),
        );
    }

    /**
     * @return Collection<int, ProductoOficina>
     */
    private function productosActivosDeOficina(int $oficinaId): Collection
    {
        return ProductoOficina::where('oficina_id', $oficinaId)
            ->where('cantidad_asignada', '>', 0)
            ->whereIn('estado', ['activa', 'para_revision'])
            ->with(['producto.categoria', 'producto.ordenCompra', 'oficina'])
            ->get();
    }

    /**
     * @param  Collection<int, ProductoOficina>  $productosOficina
     * @return array<string, mixed>
     */
    private function construirDatosQrOficina(Oficina $oficina, Collection $productosOficina): array
    {
        $encargadoInventario = User::whereHas('roles', function ($query): void {
            $query->where('roles.nombre', 'encargado_inventario')
                ->where('user_roles.estado', 'activo');
        })->first();

        $encargadoOficina = $oficina->encargado;

        return [
            'oficina' => [
                'id' => $oficina->id,
                'nombre' => $oficina->nombre,
                'departamento' => $oficina->departamento->nombre ?? 'Sin departamento',
            ],
            'encargado' => [
                'nombre' => $encargadoOficina?->name ?? 'Sin encargado',
                'cargo' => $encargadoOficina?->cargo ?? 'Encargado de oficina',
                'firma' => $encargadoOficina?->firma ? asset('storage/firmas/'.$encargadoOficina->firma) : null,
            ],
            'encargado_inventario' => [
                'nombre' => $encargadoInventario ? $encargadoInventario->name : 'Sistema Automático',
                'cargo' => 'Encargado de Inventario',
                'firma' => $encargadoInventario && $encargadoInventario->firma
                    ? asset('storage/firmas/'.$encargadoInventario->firma)
                    : null,
            ],
            'productos' => $productosOficina->map(function ($asignacion) {
                $producto = $asignacion->producto;

                return [
                    'producto_id' => $producto->id,
                    'identificador_unico' => (string) $producto->id,
                    'nombre' => $producto->nombre,
                    'descripcion' => filled($producto->descripcion)
                        ? trim((string) $producto->descripcion)
                        : null,
                    'categoria' => $producto->categoria->nombre ?? 'Sin categoría',
                    'cantidad' => $asignacion->cantidad_asignada,
                    'codigo_barras' => $producto->codigo_barras,
                    'numero_serie' => $producto->numeroSerieParaMostrar('S/N'),
                    'oficina' => $asignacion->oficina->nombre ?? 'Oficina',
                    'fecha_asignacion' => $asignacion->fecha_asignacion?->format('d/m/Y') ?? '-',
                    'numero_orden' => $producto->ordenCompra?->numero_orden ?? '-',
                    'folio' => $producto->folio,
                    'folio_cartola' => $producto->folioCartolaOficina(),
                    'origen_ingreso' => $producto->origen_ingreso,
                    'orden_id' => $producto->orden_compra_id,
                    'estado' => $producto->estado_fisico ?? 'bueno',
                    'revision' => $this->calcularDiasRevision($producto->fecha_vencimiento),
                    'imagen_url' => $producto->imagenUrl(),
                ];
            })->values()->all(),
            'total_productos' => $productosOficina->sum('cantidad_asignada'),
            'fecha_generacion' => now()->format('d/m/Y H:i:s'),
        ];
    }

    /**
     * @return array{oficina: Oficina, qrOficina: QrOficina}
     */
    public function obtenerQrOficinaImprimible(
        User $usuario,
        int $oficinaId,
        bool $abortarSiNoHayQr = false,
        bool $permiteEncargadoInventario = false
    ): array {
        $oficina = Oficina::with(['departamento', 'encargado'])->findOrFail($oficinaId);

        $esEncargadoOficina = (int) $oficina->id_encargado === (int) $usuario->id;
        $perteneceOficina = (int) $usuario->oficina_id === (int) $oficinaId;
        $esEncargadoInventario = $permiteEncargadoInventario && $usuario->hasRole('encargado_inventario');

        if (! $esEncargadoOficina && ! $perteneceOficina && ! $esEncargadoInventario) {
            throw new \RuntimeException('No tienes permisos para descargar el QR de esta oficina.');
        }

        $qrOficina = $this->sincronizarEstadoQrOficina($oficinaId, (int) $usuario->id);

        if (! $qrOficina) {
            $mensaje = $abortarSiNoHayQr
                ? 'No se encontró un código QR activo para esta oficina'
                : 'Esta oficina no tiene inventario activo para generar un código QR.';
            throw new \RuntimeException($mensaje);
        }

        return [
            'oficina' => $oficina,
            'qrOficina' => $qrOficina,
        ];
    }

    public function calcularDiasRevision(mixed $fechaVencimiento): string
    {
        if (! $fechaVencimiento) {
            return 'Sin revisión';
        }

        try {
            $diasCritico = max(0, (int) config('vida_util.dias_critico_vencimiento', 7));
            $diasAviso = max($diasCritico, (int) config('vida_util.dias_aviso_vencimiento', 30));
            $fechaVencimiento = \Carbon\Carbon::parse($fechaVencimiento);
            $diasRestantes = now()->diffInDays($fechaVencimiento, false);

            if ($diasRestantes < 0) {
                return 'EN REVISIÓN - '.abs(round($diasRestantes)).' días';
            }
            if ($diasRestantes <= $diasCritico) {
                return 'CRÍTICO - '.round($diasRestantes).' días';
            }
            if ($diasRestantes <= $diasAviso) {
                return 'Próx. revisión - '.round($diasRestantes).' días';
            }

            return round($diasRestantes).' días restantes';
        } catch (Exception $e) {
            return 'Error en fecha';
        }
    }
}
