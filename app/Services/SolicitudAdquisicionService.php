<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\SolicitudAdquisicion;
use App\Models\User;
use App\Support\DestinoCompraSolicitud;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class SolicitudAdquisicionService
{
    /**
     * @param  array{descripcion_producto: string, cantidad: int, unidad_medida?: string|null, justificacion: string, destino_compra: string, observaciones_director?: string|null}  $data
     */
    public function crear(
        User $solicitante,
        array $data,
        ?UploadedFile $foto = null,
        ?UploadedFile $memo = null,
    ): SolicitudAdquisicion {
        if (! $solicitante->departamento_id) {
            throw new \RuntimeException('Debes tener un departamento asignado para solicitar productos.');
        }

        return DB::transaction(function () use ($solicitante, $data, $foto, $memo): SolicitudAdquisicion {
            $numero = $this->generarNumero();
            $fotoNombre = null;

            if ($foto instanceof UploadedFile) {
                $extension = strtolower($foto->getClientOriginalExtension() ?: 'jpg');
                $fotoNombre = 'foto_'.$numero.'_'.now()->format('Ymd_His').'_'.Str::uuid().'.'.$extension;
                $foto->storeAs('fotos_solicitud_adquisicion', $fotoNombre, 'public');
            }

            $esDirector = $solicitante->hasRole('director');
            $memoNombre = ($esDirector && $memo instanceof UploadedFile)
                ? $this->guardarArchivoMemo($numero, $memo)
                : null;

            return SolicitudAdquisicion::create([
                'numero' => $numero,
                'usuario_solicitante_id' => $solicitante->id,
                'departamento_id' => (int) $solicitante->departamento_id,
                'oficina_id' => $solicitante->oficina_id,
                'destino_compra' => DestinoCompraSolicitud::esValido($data['destino_compra'] ?? null)
                    ? $data['destino_compra']
                    : DestinoCompraSolicitud::ADQUISICIONES,
                'descripcion_producto' => $data['descripcion_producto'],
                'cantidad' => (int) $data['cantidad'],
                'unidad_medida' => $data['unidad_medida'] ?? 'unidad',
                'justificacion' => $data['justificacion'],
                'foto_producto' => $fotoNombre,
                'estado' => $esDirector ? 'en_adquisiciones' : 'pendiente',
                'director_revisor_id' => $memoNombre !== null ? $solicitante->id : null,
                'observaciones_director' => $memoNombre !== null ? ($data['observaciones_director'] ?? null) : null,
                'archivo_memo' => $memoNombre,
                'fecha_revision_director' => $memoNombre !== null ? now() : null,
                'fecha_envio_adquisiciones' => $esDirector ? now() : null,
            ]);
        });
    }

    public function aprobarDirector(User $director, int $id, UploadedFile $memo, ?string $observaciones): void
    {
        if (! $director->departamento_id) {
            throw new \RuntimeException('No tienes un departamento asignado como director.');
        }

        DB::transaction(function () use ($director, $id, $memo, $observaciones): void {
            $solicitud = SolicitudAdquisicion::lockForUpdate()->findOrFail($id);

            if ($solicitud->estado !== 'pendiente') {
                throw new \RuntimeException('La solicitud ya fue revisada.');
            }

            if ((int) $solicitud->departamento_id !== (int) $director->departamento_id) {
                throw new \RuntimeException('No puedes revisar solicitudes de otro departamento.');
            }

            if ((int) $solicitud->usuario_solicitante_id === (int) $director->id) {
                throw new \RuntimeException('No puedes aprobar una solicitud que tú mismo enviaste.');
            }

            $filename = $this->guardarArchivoMemo($solicitud->numero, $memo);

            $solicitud->update([
                'estado' => 'en_adquisiciones',
                'director_revisor_id' => $director->id,
                'observaciones_director' => $observaciones,
                'archivo_memo' => $filename,
                'fecha_revision_director' => now(),
                'fecha_envio_adquisiciones' => now(),
            ]);
        });
    }

    public function rechazarDirector(User $director, int $id, string $observaciones): void
    {
        if (! $director->departamento_id) {
            throw new \RuntimeException('No tienes un departamento asignado como director.');
        }

        $solicitud = SolicitudAdquisicion::findOrFail($id);

        if ($solicitud->estado !== 'pendiente') {
            throw new \RuntimeException('La solicitud ya fue revisada.');
        }

        if ((int) $solicitud->departamento_id !== (int) $director->departamento_id) {
            throw new \RuntimeException('No puedes revisar solicitudes de otro departamento.');
        }

        $solicitud->update([
            'estado' => 'rechazada',
            'director_revisor_id' => $director->id,
            'observaciones_director' => $observaciones,
            'fecha_revision_director' => now(),
        ]);
    }

    public function marcarRecibido(User $usuario, int $id): void
    {
        DB::transaction(function () use ($usuario, $id): void {
            $solicitud = SolicitudAdquisicion::lockForUpdate()->findOrFail($id);

            if (! $solicitud->puedeMarcarRecibidoPor($usuario)) {
                throw new \RuntimeException('Solo puedes marcar como recibido una solicitud tuya que esté en Adquisiciones.');
            }

            $solicitud->update([
                'estado' => 'recibida',
                'fecha_recepcion_usuario' => now(),
                'recibido_por_id' => $usuario->id,
                // Vuelve a notificar a inventario: ahora sí hay acción pendiente de ingreso.
                'vista_inventario_at' => null,
            ]);
        });
    }

    public function marcarIngresada(User $encargado, int $id, ?string $observaciones = null): void
    {
        DB::transaction(function () use ($encargado, $id, $observaciones): void {
            $solicitud = SolicitudAdquisicion::lockForUpdate()->findOrFail($id);

            if ($solicitud->estado !== 'recibida') {
                throw new \RuntimeException('Solo puedes marcar como ingresadas las solicitudes que el usuario ya recibió.');
            }

            $solicitud->update([
                'estado' => 'ingresada',
                'fecha_ingreso_inventario' => now(),
                'ingresado_por_id' => $encargado->id,
                'observaciones_inventario' => $observaciones,
            ]);
        });
    }

    private function guardarArchivoMemo(string $numero, UploadedFile $memo): string
    {
        $extension = strtolower($memo->getClientOriginalExtension() ?: 'bin');
        $filename = 'memo_'.$numero.'_'.now()->format('Ymd_His').'_'.Str::uuid().'.'.$extension;
        $memo->storeAs('memos_adquisicion', $filename, 'public');

        return $filename;
    }

    private function generarNumero(): string
    {
        $year = now()->format('Y');
        $prefix = "SA-{$year}-";

        $ultimo = SolicitudAdquisicion::query()
            ->where('numero', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('numero');

        $secuencia = 1;
        if (is_string($ultimo) && preg_match('/SA-\d{4}-(\d+)$/', $ultimo, $matches)) {
            $secuencia = (int) $matches[1] + 1;
        }

        return $prefix.str_pad((string) $secuencia, 5, '0', STR_PAD_LEFT);
    }
}
