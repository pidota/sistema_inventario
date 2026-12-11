@extends('layouts.inventario')

@section('title', 'Toma '.$toma->codigo_periodo.' · '.$tomaOficina->oficina->nombre)
@section('page-title', 'Revisión por oficina')
@section('page-description', 'Marca el resultado por producto_oficina y cierra cuando no queden pendientes.')

@section('content')
@php
    $total = (int) collect($resumen)->sum();
    $pendientes = (int) ($resumen['pendiente'] ?? 0);
    $esCerrada = $tomaOficina->estado === 'cerrada';
    $esBloqueada = $esCerrada || $toma->estado === 'cerrada';
@endphp
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ $tomaOficina->oficina->nombre }}</h2>
            <p class="mt-1 text-sm text-slate-600">
                {{ $tomaOficina->oficina->departamento->nombre ?? 'Sin departamento' }} · Toma {{ $toma->codigo_periodo }}
            </p>
        </div>
        <a href="{{ route('inventario.tomas.show', $toma) }}"
           class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            <i class="fas fa-arrow-left text-xs"></i>
            Volver al periodo
        </a>
    </div>

    <div class="grid grid-cols-1 gap-3 md:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Estado</p>
            <p class="mt-1 text-sm font-bold text-slate-900">{{ str_replace('_', ' ', $tomaOficina->estado) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Items snapshot</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $total }}</p>
        </div>
        <div class="rounded-xl border border-amber-100 bg-amber-50/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Pendientes</p>
            <p class="mt-1 text-2xl font-bold text-amber-900">{{ $pendientes }}</p>
        </div>
        <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Revisados</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ max(0, $total - $pendientes) }}</p>
        </div>
    </div>

    @php
        $qrOficina = $tomaOficina->oficina->qrActivo;
    @endphp
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h3 class="text-sm font-semibold text-slate-900">QR oficial de oficina</h3>
                <p class="mt-1 text-xs text-slate-500">
                    Este QR debe estar físicamente instalado en la oficina para escaneo de mural y trazabilidad.
                </p>
                @if($qrOficina)
                    <div class="mt-3 space-y-1 text-xs text-slate-600">
                        <p><span class="font-semibold">Código:</span> {{ $qrOficina->codigo }}</p>
                        <p><span class="font-semibold">Generado:</span> {{ optional($qrOficina->fecha_generacion)->format('d/m/Y H:i') ?? '—' }}</p>
                        <p><span class="font-semibold">Último acceso:</span> {{ optional($qrOficina->ultimo_acceso)->format('d/m/Y H:i') ?? 'Sin escaneos aún' }}</p>
                    </div>
                    <a href="{{ route('qr.oficina.publico', $qrOficina->codigo) }}"
                       target="_blank"
                       class="mt-3 inline-flex items-center gap-2 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-800 hover:bg-indigo-100">
                        <i class="fas fa-up-right-from-square text-[10px]"></i>
                        Abrir QR público
                    </a>
                @else
                    <div class="mt-3 inline-flex items-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800">
                        <i class="fas fa-triangle-exclamation"></i>
                        Esta oficina aún no tiene QR activo generado.
                    </div>
                @endif
            </div>
            @if($qrOficina && $qrOficina->imagen_qr_url)
                <div class="rounded-xl border border-slate-200 bg-white p-2">
                    <img src="{{ $qrOficina->imagen_qr_url }}"
                         alt="QR oficina {{ $tomaOficina->oficina->nombre }}"
                         class="h-32 w-32 object-contain">
                </div>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('inventario.tomas.oficinas.update', [$toma, $tomaOficina]) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Bien</th>
                            <th class="px-4 py-3 text-left">Identificador</th>
                            <th class="px-4 py-3 text-left">Cantidad</th>
                            <th class="px-4 py-3 text-left">Placa</th>
                            <th class="px-4 py-3 text-left">Resultado</th>
                            <th class="px-4 py-3 text-left">Observación</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($tomaOficina->detalles as $idx => $detalle)
                            @php
                                $asignacion = $detalle->productoOficina;
                                $producto = $asignacion?->producto;
                                $resultadoActual = old("detalles.$idx.resultado", $detalle->resultado);
                                $estadoPlacaActual = old("detalles.$idx.estado_placa", $asignacion->estado_placa ?? 'no_verificada');
                            @endphp
                            <tr>
                                <td class="px-4 py-3 align-top">
                                    <div class="font-semibold text-slate-900">{{ $producto->nombre ?? 'Producto no disponible' }}</div>
                                    <div class="text-xs text-slate-500">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</div>
                                </td>
                                <td class="px-4 py-3 align-top text-xs font-mono text-slate-700">
                                    {{ $producto ? $producto->codigoSerieEtiquetaCartola() : '—' }}
                                </td>
                                <td class="px-4 py-3 align-top text-slate-700">{{ $asignacion->cantidad_asignada ?? 0 }}</td>
                                <td class="px-4 py-3 align-top min-w-[230px]">
                                    <select name="detalles[{{ $idx }}][estado_placa]"
                                            @disabled($esBloqueada)
                                            class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                                        <option value="no_verificada" @selected($estadoPlacaActual === 'no_verificada')>No verificada</option>
                                        <option value="instalada" @selected($estadoPlacaActual === 'instalada')>Instalada</option>
                                        <option value="no_instalada" @selected($estadoPlacaActual === 'no_instalada')>No instalada</option>
                                        <option value="deteriorada" @selected($estadoPlacaActual === 'deteriorada')>Deteriorada</option>
                                        <option value="reemplazada" @selected($estadoPlacaActual === 'reemplazada')>Reemplazada</option>
                                    </select>
                                    <textarea name="detalles[{{ $idx }}][observacion_placa]" rows="1"
                                              @disabled($esBloqueada)
                                              class="mt-2 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-xs focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                                              placeholder="Observación de placa (opcional)">{{ old("detalles.$idx.observacion_placa", $asignacion->observacion_placa) }}</textarea>
                                </td>
                                <td class="px-4 py-3 align-top min-w-[190px]">
                                    <input type="hidden" name="detalles[{{ $idx }}][id]" value="{{ $detalle->id }}">
                                    <select name="detalles[{{ $idx }}][resultado]"
                                            @disabled($esBloqueada)
                                            class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                                        <option value="pendiente" @selected($resultadoActual === 'pendiente')>Pendiente</option>
                                        <option value="ok" @selected($resultadoActual === 'ok')>OK</option>
                                        <option value="requiere_ajuste" @selected($resultadoActual === 'requiere_ajuste')>Requiere ajuste</option>
                                        <option value="mal_estado" @selected($resultadoActual === 'mal_estado')>Mal estado</option>
                                        <option value="no_encontrado" @selected($resultadoActual === 'no_encontrado')>No encontrado</option>
                                        <option value="sobrante_no_registrado" @selected($resultadoActual === 'sobrante_no_registrado')>Sobrante no registrado</option>
                                    </select>
                                </td>
                                <td class="px-4 py-3 align-top min-w-[260px]">
                                    <textarea name="detalles[{{ $idx }}][observacion]" rows="2"
                                              @disabled($esBloqueada)
                                              class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                                              placeholder="Opcional">{{ old("detalles.$idx.observacion", $detalle->observacion) }}</textarea>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-4 py-3">
                @if(!$esBloqueada)
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        <i class="fas fa-save"></i>
                        Guardar revisión
                    </button>
                @else
                    <span class="inline-flex items-center gap-2 rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-600">
                        <i class="fas fa-lock"></i>
                        Oficina cerrada: edición bloqueada
                    </span>
                @endif
            </div>
        </div>
    </form>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-900">Cerrar revisión de oficina</h3>
        <p class="mt-1 text-xs text-slate-500">Solo se puede cerrar si todos los items tienen resultado distinto de pendiente.</p>
        <form method="POST" action="{{ route('inventario.tomas.oficinas.close', [$toma, $tomaOficina]) }}" class="mt-3 space-y-3">
            @csrf
            <div>
                <label for="observaciones_cierre" class="mb-1 block text-xs font-semibold text-slate-700">Observaciones de cierre</label>
                <textarea id="observaciones_cierre" name="observaciones_cierre" rows="3"
                          @disabled($esBloqueada)
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                          placeholder="Opcional">{{ old('observaciones_cierre') }}</textarea>
            </div>
            @if(!$esBloqueada)
                @if($pendientes > 0)
                    <button type="button"
                            disabled
                            class="inline-flex items-center gap-2 rounded-lg bg-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 cursor-not-allowed"
                            title="No se puede cerrar: hay items pendientes">
                        <i class="fas fa-lock"></i>
                        Cerrar oficina (bloqueado)
                    </button>
                    <p class="text-xs font-semibold text-amber-700">
                        Debes resolver los {{ $pendientes }} item(s) pendientes antes de cerrar la oficina.
                    </p>
                @else
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                        <i class="fas fa-check-circle"></i>
                        Cerrar oficina
                    </button>
                @endif
            @else
                <span class="inline-flex items-center gap-2 rounded-lg bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-800">
                    <i class="fas fa-check-circle"></i>
                    Oficina cerrada correctamente
                </span>
            @endif
        </form>
    </div>
</div>
@endsection
