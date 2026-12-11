<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $producto->nombre }} — Consulta pública</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $cantidad = (int) ($producto->cantidad_agregada ?? 1);
    $categoriaNombre = $producto->categoria->nombre ?? 'Sin categoría';
    $codigoSerie = $producto->codigoSerieEtiquetaCartola();
    $numeroOrden = $producto->ordenCompra->numero_orden ?? null;
    $ordenId = $producto->orden_compra_id;
    $estadoFisico = $producto->estado_fisico ?? '—';
    $rev = $producto->badgeRevisionCartola();
    $est = strtolower((string) $estadoFisico);
    $ubicacionFisica = trim((string) ($producto->ubicacion_fisica ?? ''));
    $fechaActualizacion = optional($producto->updated_at)->format('d/m/Y H:i');
    $fechaAsignacion = optional($asignacionActiva?->fecha_asignacion)->format('d/m/Y H:i');
    $estadoMovilClass = match (true) {
        str_contains($est, 'bueno') => 'border-emerald-200 bg-emerald-50 text-emerald-900',
        str_contains($est, 'malo') || str_contains($est, 'dañ') => 'border-rose-200 bg-rose-50 text-rose-900',
        str_contains($est, 'regular') || str_contains($est, 'medi') => 'border-amber-200 bg-amber-50 text-amber-950',
        default => 'border-slate-200 bg-white text-slate-800',
    };

    $oficinaNombre = $asignacionActiva?->oficina?->nombre
        ?? $producto->oficina?->nombre;
    $departamentoNombre = $asignacionActiva?->oficina?->departamento?->nombre
        ?? $producto->oficina?->departamento?->nombre
        ?? $producto->departamento?->nombre;

    // productos.estado puede seguir en "disponible" aunque haya fila en productos_oficina; priorizamos custodia.
    $estadoPatrimonial = strtolower((string) ($producto->estado ?? ''));
    $estadoAsignacion = $asignacionActiva ? strtolower((string) $asignacionActiva->estado) : null;
    $enCustodia = $asignacionActiva !== null
        && in_array($estadoAsignacion, ['activa', 'para_revision'], true);

    if (in_array($estadoPatrimonial, ['dado_de_baja', 'donado'], true)) {
        $estadoInvClass = $estadoPatrimonial === 'donado'
            ? 'border-purple-200 bg-purple-50 text-purple-900'
            : 'border-red-200 bg-red-50 text-red-900';
        $estadoInvTexto = $estadoPatrimonial === 'donado' ? 'Donado' : 'Dado de baja';
    } elseif ($enCustodia) {
        $estadoInvClass = $estadoAsignacion === 'para_revision'
            ? 'border-amber-200 bg-amber-50 text-amber-950'
            : 'border-blue-200 bg-blue-50 text-blue-900';
        $estadoInvTexto = $estadoAsignacion === 'para_revision'
            ? 'En custodia — pendiente de revisión'
            : 'Asignado en custodia de oficina';
    } elseif ($estadoPatrimonial === 'asignado') {
        $estadoInvClass = 'border-blue-200 bg-blue-50 text-blue-900';
        $estadoInvTexto = 'Asignado a custodia';
    } elseif ($estadoPatrimonial === 'disponible') {
        $estadoInvClass = 'border-slate-300 bg-slate-100 text-slate-800';
        $estadoInvTexto = 'Disponible en inventario';
    } else {
        $estadoInvClass = 'border-slate-200 bg-white text-slate-700';
        $estadoInvTexto = $producto->estado
            ? ucfirst(str_replace('_', ' ', (string) $producto->estado))
            : '—';
    }
@endphp
<body class="min-h-screen overflow-x-hidden bg-gradient-to-br from-gray-50 to-gray-100 antialiased">
    <div class="w-full max-w-full min-w-0 px-3 py-4 sm:px-6 sm:py-8">
        <div class="mx-auto w-full max-w-lg min-w-0">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg ring-1 ring-slate-200">
                <header class="bg-slate-800 px-4 py-3.5 sm:px-5 sm:py-4">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Producto</p>
                    <div class="mt-1.5 flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <h2 class="text-lg font-bold leading-snug text-white sm:text-xl">{{ $producto->nombre }}</h2>
                            <p class="mt-1.5 font-mono text-xs text-slate-300 sm:text-sm">
                                ID interno <span class="font-semibold tabular-nums text-white">{{ $producto->id }}</span>
                            </p>
                        </div>
                        <span class="inline-flex shrink-0 items-center rounded-lg border border-white/25 bg-white/10 px-2.5 py-1 text-sm font-bold tabular-nums text-white backdrop-blur-sm" title="Cantidad">
                            ×{{ $cantidad }}
                        </span>
                    </div>
                </header>

                {{-- Ubicación: misma idea que la franja "funcionario" en qr-oficina móvil --}}
                <div class="border-b border-slate-200 bg-slate-50">
                    <div class="flex items-start gap-3 border-b border-slate-100 px-4 py-3 sm:px-5">
                        <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-200 text-slate-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Oficina</p>
                            <p class="mt-0.5 text-sm font-semibold leading-snug text-slate-900 sm:text-base">
                                {{ filled($oficinaNombre) ? $oficinaNombre : 'Sin oficina registrada' }}
                            </p>
                            @if($asignacionActiva)
                                <p class="mt-1 text-[11px] text-slate-500">
                                    @if(strtolower((string) $asignacionActiva->estado) === 'para_revision')
                                        Custodia en esta oficina (pendiente de revisión)
                                    @else
                                        Custodia activa en esta oficina
                                    @endif
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-start gap-3 px-4 py-3 sm:px-5">
                        <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-200 text-slate-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                            </svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Departamento</p>
                            <p class="mt-0.5 text-sm font-semibold leading-snug text-slate-900 sm:text-base">
                                {{ filled($departamentoNombre) ? $departamentoNombre : 'Sin departamento registrado' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2 bg-gradient-to-b from-slate-50 to-slate-100 p-3 sm:gap-3 sm:p-4">
                    <div class="col-span-2 rounded-xl border border-slate-200 bg-white p-2.5 sm:p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Estado en inventario</p>
                        <p class="mt-1.5">
                            <span class="inline-flex rounded-lg border px-2.5 py-1 text-xs font-semibold {{ $estadoInvClass }}">{{ $estadoInvTexto }}</span>
                        </p>
                    </div>
                    @if($fechaAsignacion || $fechaActualizacion || $ubicacionFisica !== '')
                        <div class="col-span-2 rounded-xl border border-slate-200 bg-white p-2.5 sm:p-3">
                            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Datos clave</p>
                            <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                @if($fechaAsignacion)
                                    <div class="rounded-lg border border-slate-100 bg-slate-50 px-2.5 py-2">
                                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Fecha asignación</p>
                                        <p class="mt-1 text-xs font-semibold text-slate-800">{{ $fechaAsignacion }}</p>
                                    </div>
                                @endif
                                @if($fechaActualizacion)
                                    <div class="rounded-lg border border-slate-100 bg-slate-50 px-2.5 py-2">
                                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Última actualización</p>
                                        <p class="mt-1 text-xs font-semibold text-slate-800">{{ $fechaActualizacion }}</p>
                                    </div>
                                @endif
                                @if($ubicacionFisica !== '')
                                    <div class="rounded-lg border border-slate-100 bg-slate-50 px-2.5 py-2 sm:col-span-2">
                                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Ubicación física</p>
                                        <p class="mt-1 text-xs font-semibold leading-relaxed text-slate-800">{{ $ubicacionFisica }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                    <div class="col-span-2 rounded-xl border border-slate-100 bg-slate-50 p-2.5 sm:p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Categoría</p>
                        <p class="mt-1.5">
                            <span class="inline-flex max-w-full rounded-lg border border-violet-200 bg-violet-50 px-2 py-1 text-xs font-semibold text-violet-950">{{ $categoriaNombre }}</span>
                        </p>
                    </div>
                    <div class="col-span-2 rounded-xl border border-slate-100 bg-stone-50 p-2.5 sm:p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-stone-500">Código / serie</p>
                        <p class="mt-1.5 break-all font-mono text-xs font-medium leading-relaxed text-stone-900 sm:text-sm">{{ $codigoSerie }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-2.5 sm:p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">N.º orden</p>
                        <p class="mt-1.5">
                            @if($numeroOrden && $ordenId)
                                <a href="{{ route('orden-compra-id.ver-documento', $ordenId) }}"
                                   class="inline-flex max-w-full items-center gap-1 rounded-lg border border-sky-300 bg-sky-50 px-2 py-1 text-xs font-mono font-semibold text-sky-950 underline-offset-2 hover:border-sky-400 hover:bg-sky-100"
                                   target="_blank" rel="noopener noreferrer">
                                    <span class="truncate">{{ $numeroOrden }}</span>
                                    <svg class="h-3 w-3 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            @else
                                <span class="text-xs font-medium italic text-slate-400">No asignada</span>
                            @endif
                        </p>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-2.5 sm:p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Estado físico</p>
                        <p class="mt-1.5">
                            <span class="inline-flex rounded-lg border px-2 py-1 text-xs font-semibold {{ $estadoMovilClass }}">{{ $estadoFisico }}</span>
                        </p>
                    </div>
                    <div class="col-span-2 rounded-xl border border-slate-200 bg-white p-2.5 sm:p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Revisión</p>
                        <p class="mt-1.5">
                            <span class="inline-flex max-w-full flex-wrap items-center gap-1.5 rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold leading-snug {{ $rev['clase'] }}">
                                @if($rev['vencido'])
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                @endif
                                <span class="break-words">{{ $rev['texto'] }}</span>
                            </span>
                        </p>
                    </div>
                </div>

                <footer class="border-t border-gray-200 bg-gray-50 px-4 py-3.5 text-center text-xs leading-relaxed text-gray-600 sm:px-5">
                    Información de solo lectura. Para gestión del inventario se requiere acceso autorizado al sistema.
                </footer>
            </article>
        </div>
    </div>
</body>
</html>
