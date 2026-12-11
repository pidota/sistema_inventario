<?php

namespace App\Services;

use App\Models\Oficina;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\SolicitudBajaProducto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventarioBajaService
{
    public function __construct(
        private readonly LoteSyncService $loteSyncService
    ) {}

    /**
     * @return array{productosAsignados: Collection<int, ProductoOficina>, solicitudesHistorial: Collection<int, SolicitudBajaProducto>}
     */
    public function obtenerDatosSolicitudFuncionario(User $usuario): array
    {
        $oficinasEncargadasIds = Oficina::where('id_encargado', $usuario->id)->pluck('id');
        if ($oficinasEncargadasIds->isEmpty()) {
            throw new \RuntimeException('Solo el encargado de oficina puede solicitar bajas de los productos de su oficina.');
        }

        $productosAsignados = ProductoOficina::whereIn('oficina_id', $oficinasEncargadasIds)
            ->whereIn('estado', ['activa', 'para_revision', 'reingresado'])
            ->with(['producto.categoria', 'producto.proveedor', 'oficina.departamento', 'oficina.encargado', 'asignadoPor'])
            ->whereHas('producto', function ($query): void {
                $query->whereNotIn('estado', ['dado_de_baja', 'pendiente_decreto_baja', 'donado', 'rematado']);
            })
            ->whereDoesntHave('producto.solicitudesBaja', function ($query) use ($usuario): void {
                $query->where('usuario_solicitante_id', $usuario->id)
                    ->where('estado', 'pendiente');
            })
            ->get()
            ->filter(fn (ProductoOficina $asignacion): bool => $this->asignacionElegibleParaSolicitudBaja($asignacion))
            ->values();

        $solicitudesHistorial = $this->historialSolicitante($usuario);

        return compact('productosAsignados', 'solicitudesHistorial');
    }

    public function procesarSolicitudFuncionario(User $usuario, array $data): void
    {
        if (! $usuario->firma) {
            throw new \RuntimeException('No puedes solicitar bajas sin una firma digital registrada. Sube tu firma en Mi Perfil.');
        }

        $oficinasEncargadasIds = Oficina::where('id_encargado', $usuario->id)->pluck('id');
        if ($oficinasEncargadasIds->isEmpty()) {
            throw new \RuntimeException('No eres encargado de ninguna oficina.');
        }
        if (! $oficinasEncargadasIds->contains((int) $data['oficina_id'])) {
            throw new \RuntimeException('La oficina seleccionada no está bajo tu responsabilidad.');
        }

        $asignacion = ProductoOficina::where('oficina_id', (int) $data['oficina_id'])
            ->where('producto_id', $data['producto_id'])
            ->whereIn('estado', ['activa', 'para_revision', 'reingresado'])
            ->where('cantidad_asignada', '>', 0)
            ->first();

        if (! $asignacion || ! $this->asignacionElegibleParaSolicitudBaja($asignacion)) {
            $asignacionExistente = ProductoOficina::where('oficina_id', (int) $data['oficina_id'])
                ->where('producto_id', $data['producto_id'])
                ->first();

            if ($asignacionExistente) {
                $mensaje = 'El producto seleccionado no está disponible para solicitar baja.';
                if (! $this->asignacionElegibleParaSolicitudBaja($asignacionExistente)) {
                    $mensaje .= ' Estado actual: '.ucfirst(str_replace('_', ' ', $asignacionExistente->estado ?? 'desconocido'));
                }
                if ($asignacionExistente->cantidad_asignada <= 0) {
                    $mensaje .= ' Cantidad asignada: 0';
                }
                throw new \RuntimeException($mensaje);
            }

            throw new \RuntimeException('El producto no está bajo la responsabilidad de ninguna oficina que encargas.');
        }

        $solicitudExistente = SolicitudBajaProducto::where('usuario_solicitante_id', $usuario->id)
            ->where('producto_id', $data['producto_id'])
            ->where('oficina_id', (int) $data['oficina_id'])
            ->where('estado', 'pendiente')
            ->first();
        if ($solicitudExistente) {
            throw new \RuntimeException('Ya existe una solicitud de baja pendiente para este producto.');
        }

        SolicitudBajaProducto::create([
            'usuario_solicitante_id' => $usuario->id,
            'producto_id' => $data['producto_id'],
            'oficina_id' => (int) $data['oficina_id'],
            'motivo_solicitud' => $data['motivo'],
            'fecha_solicitud' => $data['fecha_baja'],
            'firma_solicitante' => $usuario->firma,
            'estado' => 'pendiente',
            'etapa_actual' => 'finanzas',
        ]);
    }

    /**
     * @return array{productosAsignados: Collection<int, ProductoOficina>, solicitudesHistorial: Collection<int, SolicitudBajaProducto>}
     */
    public function obtenerDatosSolicitudDirector(User $usuario): array
    {
        $oficinasEncargadasIds = Oficina::where('id_encargado', $usuario->id)->pluck('id');
        if ($oficinasEncargadasIds->isEmpty()) {
            throw new \RuntimeException('Solo el encargado de oficina puede solicitar bajas de productos patrimoniales.');
        }

        $productosAsignados = ProductoOficina::whereIn('oficina_id', $oficinasEncargadasIds)
            ->whereIn('estado', ['activa', 'para_revision', 'reingresado'])
            ->with(['producto.categoria', 'oficina.departamento'])
            ->whereHas('producto', function ($query): void {
                $query->whereNotIn('estado', ['dado_de_baja', 'pendiente_decreto_baja', 'donado', 'rematado']);
            })
            ->whereDoesntHave('producto.solicitudesBaja', function ($query) use ($usuario): void {
                $query->where('usuario_solicitante_id', $usuario->id)
                    ->where('estado', 'pendiente');
            })
            ->get()
            ->filter(fn (ProductoOficina $asignacion): bool => $this->asignacionElegibleParaSolicitudBaja($asignacion))
            ->values();

        $solicitudesHistorial = $this->historialSolicitante($usuario);

        return compact('productosAsignados', 'solicitudesHistorial');
    }

    public function procesarSolicitudDirector(User $usuario, array $data): string
    {
        if (! $usuario->firma) {
            throw new \RuntimeException('No puedes solicitar bajas sin tener una firma digital registrada. Sube tu firma en Mi Perfil.');
        }

        $oficinasEncargadasIds = Oficina::where('id_encargado', $usuario->id)->pluck('id');
        if ($oficinasEncargadasIds->isEmpty()) {
            throw new \RuntimeException('No eres encargado de ninguna oficina.');
        }
        if (! $oficinasEncargadasIds->contains((int) $data['oficina_id'])) {
            throw new \RuntimeException('La oficina seleccionada no está bajo tu responsabilidad.');
        }

        $asignacion = ProductoOficina::where('oficina_id', (int) $data['oficina_id'])
            ->where('producto_id', $data['producto_id'])
            ->whereIn('estado', ['activa', 'para_revision', 'reingresado'])
            ->first();
        if (! $asignacion || ! $this->asignacionElegibleParaSolicitudBaja($asignacion)) {
            throw new \RuntimeException('El producto no está asignado a una oficina bajo tu responsabilidad o no cumple las condiciones para solicitar baja.');
        }

        $solicitudExistente = SolicitudBajaProducto::query()
            ->where('usuario_solicitante_id', $usuario->id)
            ->where('producto_id', $data['producto_id'])
            ->where('oficina_id', (int) $data['oficina_id'])
            ->where('estado', 'pendiente')
            ->first();
        if ($solicitudExistente) {
            throw new \RuntimeException('Ya existe una solicitud de baja pendiente para este producto en la oficina seleccionada.');
        }

        $adjuntoNombre = null;
        if (isset($data['adjunto_informe']) && $data['adjunto_informe'] instanceof UploadedFile) {
            /** @var UploadedFile $adjunto */
            $adjunto = $data['adjunto_informe'];

            $extension = strtolower($adjunto->getClientOriginalExtension() ?: 'bin');
            $adjuntoNombre = 'adjunto_informe_'.
                (string) $usuario->id.'_'.now()->format('Ymd_His').'_'.
                Str::uuid().'.'.$extension;

            // Se guarda en storage/app/public/adjuntos_baja y se referencia como /storage/adjuntos_baja/{archivo}
            $adjunto->storeAs('adjuntos_baja', $adjuntoNombre, 'public');
        }

        DB::transaction(function () use ($usuario, $data, $adjuntoNombre): void {
            SolicitudBajaProducto::create([
                'usuario_solicitante_id' => $usuario->id,
                'producto_id' => $data['producto_id'],
                'oficina_id' => (int) $data['oficina_id'],
                'motivo_solicitud' => $data['motivo_solicitud'],
                'fecha_solicitud' => $data['fecha_solicitud'],
                'adjunto_informe' => $adjuntoNombre,
                'firma_solicitante' => $usuario->firma,
                'estado' => 'pendiente',
                'etapa_actual' => 'finanzas',
            ]);
        });

        return 'Solicitud de baja registrada. Queda pendiente de revisión por Dirección de Finanzas, luego Control interno.';
    }

    /**
     * Contexto para el botón «Dar de baja» en vida útil (encargado de inventario).
     *
     * @return array{
     *     puede: bool,
     *     bloqueo: ?string,
     *     oficina_id: ?int,
     *     oficina_nombre: ?string,
     *     producto_nombre: string,
     *     categoria_nombre: string
     * }
     */
    public function contextoSolicitudBajaInventario(Producto $producto): array
    {
        $producto->loadMissing(['categoria', 'asignaciones.oficina']);

        $bloqueo = $this->motivoBloqueoBajaInventario($producto);
        $asignacion = $this->resolverAsignacionParaBajaInventario($producto);

        return [
            'puede' => $bloqueo === null,
            'bloqueo' => $bloqueo,
            'oficina_id' => $asignacion?->oficina_id,
            'oficina_nombre' => $asignacion?->oficina?->nombre,
            'producto_nombre' => (string) $producto->nombre,
            'categoria_nombre' => (string) ($producto->categoria->nombre ?? 'Sin categoría'),
        ];
    }

    public function procesarSolicitudInventario(User $usuario, array $data): string
    {
        if (! $usuario->firma) {
            throw new \RuntimeException('No puedes solicitar bajas sin una firma digital registrada. Sube tu firma en Mi Perfil.');
        }

        if (! $usuario->hasRole('encargado_inventario')) {
            throw new \RuntimeException('Solo el encargado de inventario puede registrar solicitudes desde esta pantalla.');
        }

        $producto = Producto::query()
            ->with(['categoria', 'asignaciones.oficina'])
            ->findOrFail((int) $data['producto_id']);

        $bloqueo = $this->motivoBloqueoBajaInventario($producto);
        if ($bloqueo !== null) {
            throw new \RuntimeException($bloqueo);
        }

        $asignacion = $this->resolverAsignacionParaBajaInventario($producto);
        $oficinaId = $asignacion?->oficina_id;

        if ($oficinaId !== null && isset($data['oficina_id']) && (int) $data['oficina_id'] !== (int) $oficinaId) {
            throw new \RuntimeException('La oficina indicada no coincide con la custodia actual del producto.');
        }

        if ($oficinaId === null && ! empty($data['oficina_id'])) {
            throw new \RuntimeException('Este producto no tiene oficina asignada; no debe indicar oficina en la solicitud.');
        }

        $solicitudExistente = SolicitudBajaProducto::query()
            ->where('producto_id', $producto->id)
            ->where('estado', 'pendiente')
            ->first();
        if ($solicitudExistente) {
            throw new \RuntimeException('Ya existe una solicitud de baja pendiente para este producto.');
        }

        $adjuntoNombre = null;
        if (isset($data['adjunto_informe']) && $data['adjunto_informe'] instanceof UploadedFile) {
            /** @var UploadedFile $adjunto */
            $adjunto = $data['adjunto_informe'];

            $extension = strtolower($adjunto->getClientOriginalExtension() ?: 'bin');
            $adjuntoNombre = 'adjunto_informe_'.
                (string) $usuario->id.'_'.now()->format('Ymd_His').'_'.
                Str::uuid().'.'.$extension;

            $adjunto->storeAs('adjuntos_baja', $adjuntoNombre, 'public');
        }

        DB::transaction(function () use ($usuario, $producto, $oficinaId, $data, $adjuntoNombre): void {
            SolicitudBajaProducto::create([
                'usuario_solicitante_id' => $usuario->id,
                'producto_id' => $producto->id,
                'oficina_id' => $oficinaId,
                'motivo_solicitud' => $data['motivo_solicitud'],
                'fecha_solicitud' => $data['fecha_solicitud'],
                'adjunto_informe' => $adjuntoNombre,
                'firma_solicitante' => $usuario->firma,
                'estado' => 'pendiente',
                'etapa_actual' => 'finanzas',
            ]);
        });

        return 'Solicitud de baja registrada. Queda pendiente de revisión por Dirección de Finanzas y Control interno.';
    }

    /** @return Collection<int, SolicitudBajaProducto> */
    public function pendientesFinanzas(): Collection
    {
        return SolicitudBajaProducto::with([
            'producto.categoria',
            'oficina.departamento',
            'usuarioSolicitante',
        ])->pendientesFinanzas()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function aprobarFinanzas(User $revisor, int $id, ?string $observaciones): void
    {
        if (! $revisor->firma) {
            throw new \RuntimeException('No puedes aprobar sin firma digital registrada.');
        }
        $solicitud = SolicitudBajaProducto::findOrFail($id);
        if ($solicitud->estado !== 'pendiente' || $solicitud->etapa_actual !== 'finanzas') {
            throw new \RuntimeException('La solicitud no está pendiente de revisión en Finanzas.');
        }
        if ((int) $solicitud->usuario_solicitante_id === (int) $revisor->id) {
            throw new \RuntimeException('No puedes aprobar una solicitud donde tú eres el solicitante.');
        }

        $solicitud->update([
            'etapa_actual' => 'control_interno',
            'finanzas_revisor_id' => $revisor->id,
            'observaciones_finanzas' => $observaciones,
            'firma_finanzas' => $revisor->firma,
            'fecha_revision_finanzas' => now()->toDateString(),
        ]);
    }

    public function rechazarFinanzas(User $revisor, int $id, string $observaciones): void
    {
        if (! $revisor->firma) {
            throw new \RuntimeException('No puedes rechazar sin firma digital registrada.');
        }
        $solicitud = SolicitudBajaProducto::findOrFail($id);
        if ($solicitud->estado !== 'pendiente' || $solicitud->etapa_actual !== 'finanzas') {
            throw new \RuntimeException('La solicitud no está pendiente de revisión en Finanzas.');
        }

        $solicitud->update([
            'estado' => 'rechazada',
            'finanzas_revisor_id' => $revisor->id,
            'observaciones_finanzas' => $observaciones,
            'firma_finanzas' => $revisor->firma,
            'fecha_revision_finanzas' => now()->toDateString(),
        ]);
    }

    /** @return Collection<int, SolicitudBajaProducto> */
    public function pendientesControlInterno(): Collection
    {
        return SolicitudBajaProducto::with([
            'producto.categoria',
            'oficina.departamento',
            'usuarioSolicitante',
            'finanzasRevisor',
        ])->pendientesControlInterno()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function aprobarControlInterno(User $revisor, int $id, ?string $observaciones): void
    {
        if (! $revisor->firma) {
            throw new \RuntimeException('No puedes aprobar sin firma digital registrada.');
        }

        DB::transaction(function () use ($revisor, $id, $observaciones): void {
            $solicitud = SolicitudBajaProducto::lockForUpdate()->findOrFail($id);
            if ($solicitud->estado !== 'pendiente' || $solicitud->etapa_actual !== 'control_interno') {
                throw new \RuntimeException('La solicitud no está pendiente de Control interno.');
            }
            if ((int) $solicitud->usuario_solicitante_id === (int) $revisor->id) {
                throw new \RuntimeException('No puedes aprobar una solicitud donde tú eres el solicitante.');
            }

            $solicitud->update([
                'etapa_actual' => 'inventario',
                'control_interno_revisor_id' => $revisor->id,
                'observaciones_control_interno' => $observaciones,
                'firma_control_interno' => $revisor->firma,
                'fecha_revision_control_interno' => now()->toDateString(),
            ]);

            $solicitud->refresh();
            $this->aplicarPatrimonioBajaDesdeSolicitud($solicitud, 'CONTROL INTERNO');

            $solicitud->update([
                'estado' => 'hecho',
            ]);
        });
    }

    public function rechazarControlInterno(User $revisor, int $id, string $observaciones): void
    {
        if (! $revisor->firma) {
            throw new \RuntimeException('No puedes rechazar sin firma digital registrada.');
        }
        $solicitud = SolicitudBajaProducto::findOrFail($id);
        if ($solicitud->estado !== 'pendiente' || $solicitud->etapa_actual !== 'control_interno') {
            throw new \RuntimeException('La solicitud no está pendiente de Control interno.');
        }

        $solicitud->update([
            'estado' => 'rechazada',
            'control_interno_revisor_id' => $revisor->id,
            'observaciones_control_interno' => $observaciones,
            'firma_control_interno' => $revisor->firma,
            'fecha_revision_control_interno' => now()->toDateString(),
        ]);
    }

    /**
     * Listado completo de solicitudes de baja para la vista de trazabilidad del encargado de inventario.
     *
     * @return LengthAwarePaginator<int, SolicitudBajaProducto>
     */
    public function listadoTrazabilidadInventario(int $perPage = 25): LengthAwarePaginator
    {
        $paginator = SolicitudBajaProducto::query()
            ->with([
                'producto.categoria',
                'oficina.departamento',
                'usuarioSolicitante',
                'directorRevisor',
                'finanzasRevisor',
                'controlInternoRevisor',
                'encargadoRevisor',
            ])
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        $paginator->getCollection()->transform(fn ($s) => $this->agregarTiempoPendiente($s));

        return $paginator;
    }

    /**
     * Registro operativo en inventario (flujo residual): solo aplica si quedó una solicitud pendiente
     * de antes de que Control interno dejara el patrimonio en pendiente decreto de baja al autorizar.
     */
    public function ejecutarRegistroBajaInventario(User $encargado, int $id, ?string $observaciones): void
    {
        if (! $encargado->firma) {
            throw new \RuntimeException('Registra tu firma en Mi Perfil para poder documentar esta acción en inventario.');
        }

        DB::transaction(function () use ($encargado, $id, $observaciones): void {
            $solicitud = SolicitudBajaProducto::query()->with('producto')->lockForUpdate()->findOrFail($id);
            if ($solicitud->estado !== 'pendiente') {
                throw new \RuntimeException('Esta solicitud ya fue procesada.');
            }
            if (($solicitud->etapa_actual ?? '') !== 'inventario') {
                throw new \RuntimeException('La solicitud no está en etapa de inventario.');
            }
            if (
                $solicitud->control_interno_revisor_id === null
                && $solicitud->director_revisor_id === null
            ) {
                throw new \RuntimeException('Esta solicitud aún no tiene autorización correspondiente antes de registrar la baja en inventario.');
            }
            if ((int) $solicitud->usuario_solicitante_id === (int) $encargado->id) {
                throw new \RuntimeException('No puedes registrar la baja sobre una solicitud creada por ti mismo desde este perfil.');
            }

            if ($solicitud->producto->estado !== 'pendiente_decreto_baja') {
                $this->aplicarPatrimonioBajaDesdeSolicitud($solicitud, 'REGISTRO INVENTARIO');
            }

            $solicitud->update([
                'estado' => 'hecho',
                'etapa_actual' => 'inventario',
                'encargado_revisor_id' => $encargado->id,
                'observaciones_encargado' => $observaciones,
                'firma_encargado' => $encargado->firma,
                'fecha_revision' => now()->toDateString(),
            ]);
        });
    }

    /**
     * Actualiza el bien a pendiente decreto de baja y la asignación activa (si existe), y sincroniza el lote.
     *
     * @param  string  $marcadorLog  Texto breve para el historial en la asignación (ej. CONTROL INTERNO, REGISTRO INVENTARIO).
     */
    private function aplicarPatrimonioBajaDesdeSolicitud(SolicitudBajaProducto $solicitud, string $marcadorLog): void
    {
        $producto = Producto::query()->whereKey($solicitud->producto_id)->lockForUpdate()->firstOrFail();
        if ($producto->estado === 'pendiente_decreto_baja') {
            return;
        }

        $producto->update([
            'estado' => 'pendiente_decreto_baja',
            'fecha_baja' => $solicitud->fecha_solicitud,
            'motivo_baja' => $solicitud->motivo_solicitud,
            'usuario_baja_id' => $solicitud->usuario_solicitante_id,
        ]);
        $this->loteSyncService->sincronizarDesdeProducto($producto->fresh());

        $asignacion = ProductoOficina::query()
            ->where('producto_id', $solicitud->producto_id)
            ->whereIn('estado', ['activa', 'para_revision', 'reingresado'])
            ->lockForUpdate()
            ->first();
        if ($asignacion) {
            $asignacion->update([
                'estado' => 'dado_de_baja',
                'fecha_baja' => $solicitud->fecha_solicitud,
                'motivo_baja' => $solicitud->motivo_solicitud,
                'fecha_devolucion' => $solicitud->fecha_solicitud,
                'observaciones' => ($asignacion->observaciones ? $asignacion->observaciones.' | ' : '').'[BAJA AUTORIZADA — '.$marcadorLog.'] '.$solicitud->motivo_solicitud,
            ]);
        }
    }

    public function aprobarInventario(User $encargado, int $id, ?string $observaciones): void
    {
        $this->ejecutarRegistroBajaInventario($encargado, $id, $observaciones);
    }

    /**
     * @deprecated El rechazo ya no corresponde a inventario; use Finanzas o Control interno.
     */
    public function rechazarInventario(User $encargado, int $id, string $observaciones): void
    {
        throw new \RuntimeException('El rechazo de solicitudes de baja solo puede hacerlo Dirección de Finanzas o Control interno antes de llegar a inventario.');
    }

    /** @return Collection<int, SolicitudBajaProducto> */
    public function historialSolicitante(User $usuario): Collection
    {
        return SolicitudBajaProducto::where('usuario_solicitante_id', $usuario->id)
            ->with(['producto.categoria', 'directorRevisor', 'finanzasRevisor', 'controlInternoRevisor', 'encargadoRevisor', 'usuarioSolicitante'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn ($s) => $this->agregarTiempoPendiente($s));
    }

    private function motivoBloqueoBajaInventario(Producto $producto): ?string
    {
        if (in_array($producto->estado, ['dado_de_baja', 'pendiente_decreto_baja', 'donado', 'rematado'], true)) {
            return 'El producto ya no está disponible para una nueva solicitud de baja (estado: '.$producto->estado.').';
        }

        $pendiente = SolicitudBajaProducto::query()
            ->where('producto_id', $producto->id)
            ->where('estado', 'pendiente')
            ->exists();

        if ($pendiente) {
            return 'Ya existe una solicitud de baja pendiente para este producto.';
        }

        return null;
    }

    private function resolverAsignacionParaBajaInventario(Producto $producto): ?ProductoOficina
    {
        return ProductoOficina::query()
            ->where('producto_id', $producto->id)
            ->whereIn('estado', ['activa', 'para_revision', 'reingresado'])
            ->with('oficina:id,nombre')
            ->orderByRaw("FIELD(estado, 'para_revision', 'reingresado', 'activa')")
            ->first();
    }

    /**
     * Custodia activa normal, en revisión tras vencer, o reingresada con segunda vida útil cumplida.
     */
    private function asignacionElegibleParaSolicitudBaja(ProductoOficina $asignacion): bool
    {
        $estado = (string) $asignacion->estado;

        if (in_array($estado, ['activa', 'para_revision'], true)) {
            return true;
        }

        if ($estado !== 'reingresado') {
            return false;
        }

        $producto = $asignacion->relationLoaded('producto')
            ? $asignacion->producto
            : $asignacion->producto()->first();

        return $producto !== null && $producto->bandaVidaUtilReporte() === 'vencido';
    }

    private function agregarTiempoPendiente(SolicitudBajaProducto $solicitud): SolicitudBajaProducto
    {
        if ($solicitud->estado === 'pendiente') {
            $diasPendientes = floor($solicitud->created_at->diffInDays(now()));
            $horasPendientes = $solicitud->created_at->diffInHours(now()) % 24;
            if ($diasPendientes > 0) {
                $solicitud->tiempo_pendiente = $diasPendientes.' día'.($diasPendientes > 1 ? 's' : '');
                if ($horasPendientes > 0) {
                    $solicitud->tiempo_pendiente .= ' '.$horasPendientes.' hora'.($horasPendientes > 1 ? 's' : '');
                }
            } else {
                $solicitud->tiempo_pendiente = $horasPendientes.' hora'.($horasPendientes > 1 ? 's' : '');
            }
        }

        return $solicitud;
    }

}
