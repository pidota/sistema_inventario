<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos de Oficina - {{ $oficina->nombre ?? ($datos['oficina']['nombre'] ?? 'Oficina') }}</title>

    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen overflow-x-hidden bg-gradient-to-br from-gray-50 to-gray-100 antialiased">
    <div class="w-full max-w-full min-w-0 px-3 py-4 sm:px-6 sm:py-8">
        <div class="w-full min-w-0">
            <!-- Header -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-xl border border-gray-200 overflow-hidden mb-6 sm:mb-8">
                <div class="bg-gradient-to-r from-gray-700 to-gray-800 text-white p-4 sm:p-6 lg:p-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 sm:gap-6">
                        <div class="text-center lg:text-left min-w-0">
                            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 sm:gap-4 mb-2 sm:mb-4">
                                <div class="w-14 h-14 sm:w-16 sm:h-16 shrink-0 bg-white bg-opacity-20 rounded-xl flex items-center justify-center sm:mr-0 lg:mr-4">
                                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white leading-tight">Productos de la Oficina</h1>
                                    <p class="text-gray-300 text-sm sm:text-base lg:text-lg mt-1">Información de inventario de la oficina</p>
                                </div>
                            </div>
                        </div>

                        <!-- Información de la Oficina y Encargado -->
                        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 w-full lg:w-auto min-w-0">
                            <!-- Información de la Oficina -->
                            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-3 sm:p-4 min-w-0 flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-30 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-white font-semibold text-base sm:text-lg truncate">{{ $oficina->nombre ?? ($datos['oficina']['nombre'] ?? '—') }}</div>
                                        <div class="text-gray-300 text-xs sm:text-sm truncate">{{ $oficina->departamento->nombre ?? ($datos['oficina']['departamento'] ?? '—') }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Información del Encargado -->
                            <div class="bg-white bg-opacity-20 backdrop-blur-sm rounded-xl p-3 sm:p-4 min-w-0 flex-1">
                                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white bg-opacity-30 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-white font-semibold text-xs sm:text-sm mb-0.5 sm:mb-1">Encargado Oficina</div>
                                        <div class="text-gray-300 text-xs sm:text-sm truncate">
                                        @if($oficina->encargado)
                                            {{ $oficina->encargado->name }}
                                        @else
                                            Sin encargado
                                        @endif
                                </div>
                                        <div class="text-gray-400 text-xs">
                                        @if($oficina->encargado?->cargo)
                                            {{ $oficina->encargado->cargo }}
                                        @else
                                            Encargado Oficina
                                        @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                <!-- Estadísticas: una sola grilla (misma lógica en móvil y escritorio) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-6 sm:mb-8 min-w-0">
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-4 sm:p-5 lg:p-6 sm:transition-shadow sm:hover:shadow-xl min-w-0">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs sm:text-sm font-semibold text-gray-600 uppercase tracking-wide">Total Productos</p>
                                <p class="text-2xl sm:text-3xl font-bold text-gray-800 mt-1 sm:mt-2 tabular-nums">
                                    @if(isset($totalesOficinaQr))
                                        {{ $totalesOficinaQr['activas'] }}
                                    @elseif(isset($datos['resumen']['total_productos']))
                                        {{ $datos['resumen']['total_productos'] }}
                                    @elseif(isset($datos['total_productos']))
                                        {{ $datos['total_productos'] }}
                                    @else
                                        {{ count($datos['productos'] ?? []) }}
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-1">En inventario</p>
                            </div>
                            <div class="w-11 h-11 sm:w-12 sm:h-12 lg:w-14 lg:h-14 shrink-0 bg-gradient-to-br from-gray-600 to-gray-700 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-4 sm:p-5 lg:p-6 sm:transition-shadow sm:hover:shadow-xl min-w-0">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="text-xs sm:text-sm font-semibold text-gray-600 uppercase tracking-wide">Fecha generación</p>
                                <p class="text-base sm:text-xl lg:text-2xl font-bold text-gray-800 mt-1 sm:mt-2 break-words leading-snug">
                                    @if(isset($datos['resumen']['fecha_generacion']))
                                        {{ $datos['resumen']['fecha_generacion'] }}
                                    @elseif(isset($datos['fecha_generacion']))
                                        {{ $datos['fecha_generacion'] }}
                                    @else
                                        {{ date('d/m/Y H:i:s') }}
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-1">Última actualización</p>
                            </div>
                            <div class="w-11 h-11 sm:w-12 sm:h-12 lg:w-14 lg:h-14 shrink-0 bg-gradient-to-br from-gray-600 to-gray-700 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Productos -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden mb-6 sm:mb-8 min-w-0">
                <div class="bg-gradient-to-r from-gray-100 to-gray-200 px-4 py-3 sm:px-6 sm:py-4 border-b border-gray-300">
                    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 bg-gray-600 rounded-lg sm:rounded-xl flex items-center justify-center">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base sm:text-lg font-semibold text-gray-900 leading-snug min-w-0">Productos asignados a la oficina</h3>
                    </div>
                </div>

                    @php
                        $diasCritico = max(0, (int) config('vida_util.dias_critico_vencimiento', 7));
                        $diasAviso = max($diasCritico, (int) config('vida_util.dias_aviso_vencimiento', 30));
                        $productosMostrar = [];
                        if (isset($asignacionesActivasOficina) && $asignacionesActivasOficina->isNotEmpty()) {
                            /** @var \App\Services\InventarioQrService $qrRevision */
                            $qrRevision = app(\App\Services\InventarioQrService::class);
                            foreach ($asignacionesActivasOficina as $asignacion) {
                                $p = $asignacion->producto;
                                if ($p === null) {
                                    continue;
                                }

                                $numeroSerie = $p->numeroSerieParaMostrar('S/N');
                                $numeroOrden = $p->ordenCompra?->numero_orden ?? '-';

                                $productosMostrar[] = [
                                    'cantidad' => (int) $asignacion->cantidad_asignada,
                                    'categoria' => $p->categoria?->nombre ?? 'Sin categoría',
                                    'codigo' => $numeroSerie,
                                    'producto' => $p->nombre ?? 'Sin nombre',
                                    'descripcion' => filled($p->descripcion) ? trim((string) $p->descripcion) : null,
                                    'numero_orden' => $numeroOrden,
                                    'orden_id' => $p->orden_compra_id,
                                    'estado' => $p->estado_fisico ?? 'bueno',
                                    'revision' => $qrRevision->calcularDiasRevision($p->fecha_vencimiento),
                                    'folio' => $p->folioCartolaOficina(),
                                    'identificador_unico' => $p->identificadorUnicoUnidad(),
                                    'fecha_asignacion' => $asignacion->fecha_asignacion?->format('d/m/Y') ?? 'No disponible',
                                    'imagen_url' => $p->imagenUrl(),
                                ];
                            }
                        } elseif (isset($datos['funcionarios']) && count($datos['funcionarios']) > 0) {
                            // Compatibilidad: datos congelados en el QR (sin regenerar)
                            foreach ($datos['funcionarios'] as $funcionario) {
                                if (isset($funcionario['productos']) && count($funcionario['productos']) > 0) {
                                    foreach ($funcionario['productos'] as $producto) {
                                        $productosMostrar[] = [
                                            'cantidad' => $producto['cantidad'] ?? 0,
                                            'categoria' => $producto['categoria'] ?? 'Sin categoría',
                                            'codigo' => \App\Models\Producto::numeroSerieTextoPublico($producto['numero_serie'] ?? null, 'S/N'),
                                            'producto' => $producto['nombre'] ?? 'Sin nombre',
                                            'descripcion' => filled($producto['descripcion'] ?? null) ? trim((string) $producto['descripcion']) : null,
                                            'numero_orden' => $producto['numero_orden'] ?? $producto['factura'] ?? '-',
                                            'orden_id' => $producto['orden_id'] ?? null,
                                            'estado' => $producto['estado'] ?? $producto['estado_fisico'] ?? 'bueno',
                                            'revision' => $producto['revision'] ?? 'Sin revisión',
                                            'folio' => \App\Models\Producto::folioCartolaDesdeSnapshot($producto),
                                            'identificador_unico' => (string) ($producto['identificador_unico'] ?? $producto['producto_id'] ?? $producto['id'] ?? '—'),
                                            'fecha_asignacion' => $producto['fecha_asignacion'] ?? 'No disponible',
                                            'imagen_url' => $producto['imagen_url'] ?? null,
                                        ];
                                    }
                                }
                            }
                        } elseif (isset($datos['productos']) && count($datos['productos']) > 0) {
                            foreach ($datos['productos'] as $producto) {
                                $productosMostrar[] = [
                                    'cantidad' => $producto['cantidad'] ?? 0,
                                    'categoria' => $producto['categoria'] ?? 'Sin categoría',
                                    'codigo' => \App\Models\Producto::numeroSerieTextoPublico($producto['numero_serie'] ?? null, 'S/N'),
                                    'producto' => $producto['nombre'] ?? 'Sin nombre',
                                    'descripcion' => filled($producto['descripcion'] ?? null) ? trim((string) $producto['descripcion']) : null,
                                    'numero_orden' => $producto['numero_orden'] ?? $producto['factura'] ?? '-',
                                    'orden_id' => $producto['orden_id'] ?? null,
                                    'estado' => $producto['estado'] ?? $producto['estado_fisico'] ?? 'bueno',
                                    'revision' => $producto['revision'] ?? 'Sin revisión',
                                    'folio' => \App\Models\Producto::folioCartolaDesdeSnapshot($producto),
                                    'identificador_unico' => (string) ($producto['identificador_unico'] ?? $producto['producto_id'] ?? $producto['id'] ?? '—'),
                                    'fecha_asignacion' => $producto['fecha_asignacion'] ?? 'No disponible',
                                    'imagen_url' => $producto['imagen_url'] ?? null,
                                ];
                            }
                        }

                        foreach ($productosMostrar as $k => $item) {
                            $ordenId = $item['orden_id'] ?? null;
                            $numeroOrden = $item['numero_orden'] ?? '-';

                            $revisionTexto = $item['revision'] ?? 'Sin revisión';
                            $esVencido = false;
                            $badgeClass = 'bg-gray-100 text-gray-800';
                            if ($revisionTexto !== 'Sin revisión') {
                                $esVencido = str_contains($revisionTexto, 'EN REVISIÓN');
                                $esCritico = str_contains($revisionTexto, 'CRÍTICO');
                                if ($esVencido) {
                                    $badgeClass = 'bg-gray-400 text-gray-800';
                                } elseif ($esCritico) {
                                    $badgeClass = 'bg-gray-400 text-gray-800';
                                } elseif (str_contains($revisionTexto, 'Próx.')) {
                                    $badgeClass = 'bg-gray-200 text-gray-800';
                                } elseif (str_contains($revisionTexto, 'días restantes')) {
                                    $badgeClass = 'bg-gray-200 text-gray-800';
                                } else {
                                    $badgeClass = 'bg-gray-100 text-gray-800';
                                }
                            }

                            $folioMostrar = $item['folio'] ?? 'Sin factura';
                            $idMostrar = filled($item['identificador_unico'] ?? null)
                                ? (string) $item['identificador_unico']
                                : '—';

                            $productosMostrar[$k]['_qr_orden_id'] = $ordenId;
                            $productosMostrar[$k]['_qr_numero_orden'] = $numeroOrden;
                            $productosMostrar[$k]['_qr_revision_texto'] = $revisionTexto;
                            $productosMostrar[$k]['_qr_revision_class'] = $badgeClass;
                            $productosMostrar[$k]['_qr_revision_vencido'] = $esVencido;
                            $productosMostrar[$k]['_qr_folio_mostrar'] = $folioMostrar;
                            $productosMostrar[$k]['_qr_folio_sin_factura'] = $folioMostrar === 'Sin factura';
                            $productosMostrar[$k]['_qr_id_mostrar'] = $idMostrar;
                        }
                    @endphp

                    @if (count($productosMostrar) > 0)
                <div id="qr-oficina-vista-toolbar" class="flex flex-col gap-2 border-b border-gray-200 border-l-4 border-l-slate-700 bg-slate-50 px-3 py-2.5 pl-2 transition-colors duration-200 sm:flex-row sm:items-center sm:justify-between sm:px-4 sm:pl-3">
                    <div class="flex min-w-0 flex-col gap-1.5 sm:flex-row sm:items-center sm:gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span id="qr-oficina-vista-badge" class="inline-flex shrink-0 items-center rounded-full border border-slate-300 bg-slate-800 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white shadow-sm transition-colors duration-200" aria-live="polite">Modo PC</span>
                            <p class="text-xs font-medium text-gray-800 sm:text-sm">Vista de la lista</p>
                        </div>
                        <p id="qr-oficina-vista-hint" class="text-[11px] leading-snug text-gray-600 sm:text-xs">
                            Tabla ancha con desplazamiento horizontal; ideal en pantalla grande.
                        </p>
                    </div>
                    <div id="qr-oficina-vista-toggle" class="inline-flex shrink-0 rounded-xl border border-slate-300 bg-slate-100/80 p-0.5 shadow-sm ring-1 ring-slate-200/80 transition-colors duration-200" role="group" aria-label="Modo de vista de la tabla">
                        <button type="button" data-qr-vista="pc" class="qr-oficina-vista-btn rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white shadow-md ring-2 ring-slate-600 ring-offset-2 ring-offset-white transition-all sm:px-4 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:ring-slate-500" aria-pressed="true">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 shrink-0 opacity-80 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                PC
                            </span>
                        </button>
                        <button type="button" data-qr-vista="movil" class="qr-oficina-vista-btn rounded-lg border border-transparent bg-white/80 px-3 py-1.5 text-xs font-semibold text-gray-500 transition-all hover:bg-white hover:text-gray-800 sm:px-4 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 focus-visible:ring-gray-400" aria-pressed="false">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 shrink-0 opacity-80 sm:h-4 sm:w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                Teléfono
                            </span>
                        </button>
                    </div>
                </div>

                <div id="qr-oficina-vista-pc" class="w-full min-w-0 overflow-x-auto overscroll-x-contain -mx-3 px-3 sm:mx-0 sm:px-0">
                    <table class="w-full min-w-[48rem] divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                            </svg>
                                        </div>
                                        # CANTIDAD
                                    </div>
                                </th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                            </svg>
                                        </div>
                                        CATEGORÍA
                                    </div>
                                </th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                                        </svg>
                                        </div>
                                        NRO SERIE
                                    </div>
                                </th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                        </div>
                                        PRODUCTO
                                    </div>
                                </th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-violet-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        IMAGEN
                                    </div>
                                </th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        </div>
                                        NÚMERO DE ORDEN
                                    </div>
                                </th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        </div>
                                        ESTADO
                                    </div>
                                </th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                        </div>
                                        REVISIÓN
                                    </div>
                                </th>
                                <th class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"></path>
                                        </svg>
                                        </div>
                                        N° FOLIO / ID
                                    </div>
                                </th>
                                    </tr>
                                </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($productosMostrar as $item)
                                @include('qr.partials.oficina-fila-unidad-pc', ['item' => $item])
                            @endforeach
                        </tbody>
                            </table>
                </div>

                <div id="qr-oficina-vista-movil" class="hidden w-full min-w-0 space-y-4 bg-gradient-to-b from-slate-50 to-slate-100/80 px-3 py-4 sm:space-y-5 sm:px-4 sm:py-5">
                    @foreach ($productosMostrar as $item)
                        @include('qr.partials.oficina-tarjeta-unidad-movil', ['item' => $item])
                    @endforeach
                </div>
                    @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No hay productos asignados</h3>
                    <p class="text-gray-600">No se encontraron bienes con asignación activa en esta oficina.</p>
                        </div>
                    @endif
                </div>

                <!-- Sección de Firmas -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden mb-6 sm:mb-8 min-w-0">
                <div class="bg-gradient-to-r from-gray-100 to-gray-200 px-4 py-3 sm:px-6 sm:py-4 border-b border-gray-300">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between min-w-0">
                        <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 bg-gray-600 rounded-lg sm:rounded-xl flex items-center justify-center">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </div>
                            <h3 class="text-base sm:text-lg font-semibold text-gray-900 leading-snug">Autorizaciones y Firmas</h3>
                        </div>
                        <div class="flex items-center gap-2 text-xs sm:text-sm text-gray-600 shrink-0">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span class="font-medium">Documento autorizado</span>
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 lg:gap-8">
                        <!-- Firma del Encargado de Inventario -->
                        <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200 min-w-0">
                            <div class="text-center">
                                <div class="w-full max-w-[12rem] h-24 sm:h-28 mx-auto bg-white rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center mb-3 sm:mb-4">
                                @if (isset($datos['encargado_inventario']['firma']) && $datos['encargado_inventario']['firma'])
                                    <img src="{{ $datos['encargado_inventario']['firma'] }}"
                                                alt="Firma Encargado Inventario" 
                                                class="max-w-full max-h-full object-contain"
                                                onerror="this.parentElement.innerHTML='<div class=\'text-gray-400 text-center\'><svg class=\'w-8 h-8 mx-auto mb-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z\'></path></svg><span class=\'text-sm\'>Error al cargar firma</span></div>'">
                                @else
                                        <div class="text-gray-400 text-center">
                                            <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                            </svg>
                                            <span class="text-sm">Sin firma</span>
                                    </div>
                                @endif
                            </div>
                                <div class="border-t-2 border-gray-300 pt-4">
                                    <div class="text-sm font-semibold text-gray-900 mb-1">Encargado de Inventario</div>
                                    <div class="text-gray-600 text-sm">
                                        {{ $datos['encargado_inventario']['nombre'] ?? 'Sistema Automático' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Firma del Encargado de Oficina -->
                        <div class="bg-gray-50 rounded-xl p-4 sm:p-6 border border-gray-200 min-w-0">
                            <div class="text-center">
                                <div class="w-full max-w-[12rem] h-24 sm:h-28 mx-auto bg-white rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center mb-3 sm:mb-4">
                                @if ($oficina->encargado && $oficina->encargado->firma)
                                        <img src="{{ asset('storage/firmas/'.$oficina->encargado->firma) }}"
                                            alt="Firma Encargado Oficina"
                                            class="max-w-full max-h-full object-contain"
                                            onerror="this.parentElement.innerHTML='<div class=\'text-gray-400 text-center\'><svg class=\'w-8 h-8 mx-auto mb-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z\'></path></svg><span class=\'text-sm\'>Error al cargar firma</span></div>'">
                                @else
                                        <div class="text-gray-400 text-center">
                                            <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                            </svg>
                                            <span class="text-sm">Sin firma</span>
                                    </div>
                                @endif
                            </div>
                                <div class="border-t-2 border-gray-300 pt-4">
                                    <div class="text-sm font-semibold text-gray-900 mb-1">Encargado de Oficina</div>
                                    <div class="text-gray-600 text-sm">
                                    @if($oficina->encargado)
                                        {{ $oficina->encargado->name }}
                                    @else
                                        Sin encargado
                                    @endif
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                <!-- Footer -->
            <div class="bg-gradient-to-r from-gray-100 to-gray-200 rounded-xl p-4 sm:p-6 border border-gray-200 text-center">
                <div class="flex flex-col sm:flex-row items-center justify-center gap-2 text-gray-600 px-1">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-xs sm:text-sm font-medium leading-snug max-w-prose">Esta información fue generada automáticamente por el Sistema de Inventario</span>
                </div>
            </div>
        </div>
    </div>

    @include('qr.partials.imagen-modal')

    <script>
        (function () {
            var STORAGE_KEY = 'inventario_qr_oficina_vista_tabla';
            var pcEl = document.getElementById('qr-oficina-vista-pc');
            var movilEl = document.getElementById('qr-oficina-vista-movil');
            var toggle = document.getElementById('qr-oficina-vista-toggle');
            var toolbar = document.getElementById('qr-oficina-vista-toolbar');
            var badge = document.getElementById('qr-oficina-vista-badge');
            var hint = document.getElementById('qr-oficina-vista-hint');
            if (!pcEl || !movilEl || !toggle) {
                return;
            }
            var btns = toggle.querySelectorAll('[data-qr-vista]');

            var toolbarBase = 'flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between border-b border-gray-200 px-3 py-2.5 sm:px-4 transition-colors duration-200';
            var toolbarPc = 'border-l-4 border-l-slate-700 bg-slate-50 pl-2 sm:pl-3';
            var toolbarMovil = 'border-l-4 border-l-sky-600 bg-sky-50 pl-2 sm:pl-3';
            var toggleBase = 'inline-flex shrink-0 rounded-xl border p-0.5 shadow-sm transition-colors duration-200';
            var togglePc = 'border-slate-300 bg-slate-100/80 ring-1 ring-slate-200/80';
            var toggleMovil = 'border-sky-200 bg-white ring-1 ring-sky-100';

            function readPreference() {
                try {
                    var v = localStorage.getItem(STORAGE_KEY);
                    if (v === 'pc' || v === 'movil') {
                        return v;
                    }
                } catch (e) {}
                return window.matchMedia('(max-width: 639px)').matches ? 'movil' : 'pc';
            }

            function apply(vista) {
                try {
                    localStorage.setItem(STORAGE_KEY, vista);
                } catch (e) {}
                pcEl.classList.toggle('hidden', vista !== 'pc');
                movilEl.classList.toggle('hidden', vista !== 'movil');

                if (toolbar) {
                    toolbar.className = toolbarBase + ' ' + (vista === 'pc' ? toolbarPc : toolbarMovil);
                }
                toggle.className = toggleBase + ' ' + (vista === 'pc' ? togglePc : toggleMovil);

                if (badge) {
                    if (vista === 'pc') {
                        badge.textContent = 'Modo PC';
                        badge.className =
                            'inline-flex shrink-0 items-center rounded-full border border-slate-300 bg-slate-800 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white shadow-sm transition-colors duration-200';
                    } else {
                        badge.textContent = 'Modo teléfono';
                        badge.className =
                            'inline-flex shrink-0 items-center rounded-full border border-sky-400 bg-sky-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-sky-950 shadow-sm transition-colors duration-200';
                    }
                }
                if (hint) {
                    hint.textContent =
                        vista === 'pc'
                            ? 'Tabla ancha con desplazamiento horizontal; ideal en pantalla grande.'
                            : 'Tarjetas apiladas, sin desplazar lateralmente; pensado para móvil.';
                    hint.className =
                        'text-[11px] leading-snug sm:text-xs transition-colors duration-200 ' +
                        (vista === 'pc' ? 'text-gray-600' : 'text-sky-950/90');
                }

                btns.forEach(function (btn) {
                    var mode = btn.getAttribute('data-qr-vista');
                    var active = mode === vista;
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                    btn.className =
                        'qr-oficina-vista-btn rounded-lg px-3 py-1.5 text-xs font-semibold transition-all sm:px-4 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 ';
                    if (active) {
                        if (mode === 'pc') {
                            btn.className +=
                                'bg-slate-800 text-white shadow-md ring-2 ring-slate-600 ring-offset-2 ring-offset-white focus-visible:ring-slate-500 [&_svg]:text-white';
                        } else {
                            btn.className +=
                                'border-2 border-sky-600 bg-sky-100 text-sky-950 shadow-md ring-2 ring-sky-400 ring-offset-2 ring-offset-white focus-visible:ring-sky-500 [&_svg]:text-sky-800';
                        }
                    } else {
                        btn.className +=
                            'border border-gray-200 bg-white text-gray-700 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 focus-visible:ring-gray-400 [&_svg]:text-gray-500';
                    }
                });
            }

            apply(readPreference());

            toggle.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-qr-vista]');
                if (!btn || !toggle.contains(btn)) {
                    return;
                }
                apply(btn.getAttribute('data-qr-vista'));
            });
        })();

        (function () {
            var modal = document.getElementById('qr-oficina-imagen-modal');
            var img = document.getElementById('qr-oficina-imagen-modal-img');
            var titulo = document.getElementById('qr-oficina-imagen-modal-titulo');
            var btnCerrar = document.getElementById('qr-oficina-imagen-modal-cerrar');

            function abrirModal(url, nombre) {
                if (!modal || !img || !url) return;
                img.src = url;
                img.alt = nombre || 'Imagen del producto';
                if (titulo) titulo.textContent = nombre || 'Imagen del producto';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function cerrarModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (img) img.src = '';
                document.body.style.overflow = '';
            }

            btnCerrar?.addEventListener('click', cerrarModal);
            modal?.addEventListener('click', function (e) {
                if (e.target.id === 'qr-oficina-imagen-modal') cerrarModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    cerrarModal();
                }
            });
            document.addEventListener('click', function (e) {
                var trigger = e.target.closest('.qr-imagen-modal-trigger');
                if (!trigger) return;
                abrirModal(
                    trigger.getAttribute('data-imagen-url') || '',
                    trigger.getAttribute('data-producto-nombre') || ''
                );
            });
        })();
    </script>
</body>

</html>