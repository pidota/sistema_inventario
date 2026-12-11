@php
    $q = request()->query();
    $resumen = $reporteProducto['resumen'] ?? [];
    $filas = $reporteProducto['filas'] ?? collect();
    $filtrosActivos = request()->hasAny(['identificador', 'buscar', 'categoria_id', 'departamento_id', 'oficina_id', 'folio_factura', 'fecha_ingreso_desde', 'fecha_ingreso_hasta']);
    $tieneDatos = $reporteProducto['tiene_datos'] ?? false;
@endphp

{{-- Filtros --}}
<div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4 sm:p-5">
    <div class="mb-4 flex items-start gap-3">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-slate-600 shadow-sm ring-1 ring-slate-200">
            <i class="fas fa-filter text-sm"></i>
        </span>
        <div>
            <h3 class="text-sm font-bold text-slate-900">Filtrar consulta</h3>
            <p class="mt-0.5 text-xs text-slate-600">
                Sin filtros se muestra <strong>todo el inventario activo</strong>. Acota por producto, ubicación o documentos.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('inventario.reportes') }}" class="space-y-4">
        <input type="hidden" name="tab" value="consulta">
        <input type="hidden" name="tipo" id="tipo" value="{{ $filtros['tipo'] ?? '' }}">
        <input type="hidden" name="identificador" id="identificador" value="{{ $filtros['identificador'] ?? '' }}">

        <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">
            <div class="md:col-span-2 xl:col-span-3">
                <p class="mb-2 text-[10px] font-bold uppercase tracking-wide text-slate-500">Qué producto</p>
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-xs font-semibold text-slate-700">Producto de catálogo</label>
                <select id="catalogo_producto" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    <option value="">— Todos los productos —</option>
                    @foreach($catalogoProductos as $item)
                        @php $val = $item->tipo.'|'.$item->identificador; $sel = ($filtros['tipo'] ?? '') === $item->tipo && ($filtros['identificador'] ?? '') === $item->identificador; @endphp
                        <option value="{{ $val }}" @selected($sel)>{{ $item->nombre }} ({{ $item->identificador }}) · {{ $item->unidades }} u.</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Buscar por nombre</label>
                <input type="search" name="buscar" value="{{ $filtros['buscar'] ?? '' }}" placeholder="Ej. PC, silla, teléfono…"
                       class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            </div>

            <div class="md:col-span-2 xl:col-span-3 mt-1">
                <p class="mb-2 text-[10px] font-bold uppercase tracking-wide text-slate-500">Dónde está</p>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Departamento</label>
                <select name="departamento_id" id="departamento_id" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    <option value="">Todo el municipio</option>
                    @foreach($departamentos as $d)
                        <option value="{{ $d->id }}" @selected((string)($filtros['departamento_id'] ?? '') === (string)$d->id)>{{ $d->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Oficina</label>
                <select name="oficina_id" id="oficina_id" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                    <option value="">Todas las oficinas</option>
                    @foreach($oficinas as $o)
                        <option value="{{ $o->id }}" @selected((string)($filtros['oficina_id'] ?? '') === (string)$o->id)>{{ $o->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700" for="folio_factura">Folio o factura OC</label>
                <select name="folio_factura" id="folio_factura" class="select2-folio-factura-reporte w-full">
                    <option value="">— Todas las facturas / folios —</option>
                    @if(filled($filtros['folio_factura'] ?? null))
                        <option value="{{ $filtros['folio_factura'] }}" selected>{{ $filtros['folio_factura'] }}</option>
                    @endif
                </select>
                <p class="mt-1 text-[10px] text-slate-500">Busca por número de factura o folio registrado en el ingreso.</p>
            </div>

            <div class="md:col-span-2 xl:col-span-3 mt-1">
                <p class="mb-2 text-[10px] font-bold uppercase tracking-wide text-slate-500">Cuándo ingresó</p>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Ingreso desde</label>
                <input type="date" name="fecha_ingreso_desde" value="{{ $filtros['fecha_ingreso_desde'] ?? '' }}"
                       class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Ingreso hasta</label>
                <input type="date" name="fecha_ingreso_hasta" value="{{ $filtros['fecha_ingreso_hasta'] ?? '' }}"
                       class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 border-t border-slate-200/80 pt-4">
            <button type="submit" class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-slate-900 px-4 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                <i class="fas fa-search text-xs"></i> Aplicar filtros
            </button>
            @if($filtrosActivos)
                <a href="{{ route('inventario.reportes', ['tab' => 'consulta']) }}"
                   class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-rotate-left text-xs"></i> Limpiar
                </a>
            @endif
            @if($tieneDatos)
                <span class="hidden h-6 w-px bg-slate-200 sm:inline-block"></span>
                <a href="{{ route('inventario.reportes.pdf', $q) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-red-600 px-4 text-sm font-semibold text-white hover:bg-red-700"
                   title="Abrir vista previa del PDF en una nueva pestaña">
                    <i class="fas fa-file-pdf text-xs"></i> PDF
                </a>
                <a href="{{ route('inventario.reportes.excel.vista', $q) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-emerald-600 px-4 text-sm font-semibold text-white hover:bg-emerald-700"
                   title="Abrir vista previa del Excel en una nueva pestaña">
                    <i class="fas fa-file-excel text-xs"></i> Excel
                </a>
            @endif
        </div>
    </form>
</div>

@if($filtrosActivos)
    <div class="mt-4 flex flex-wrap items-center gap-2">
        <span class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Filtros activos:</span>
        @if(filled($filtros['identificador'] ?? null))
            <span class="rounded-full bg-indigo-100 px-2.5 py-1 text-[11px] font-medium text-indigo-900">Catálogo: {{ $filtros['identificador'] }}</span>
        @endif
        @if(filled($filtros['buscar'] ?? null))
            <span class="rounded-full bg-indigo-100 px-2.5 py-1 text-[11px] font-medium text-indigo-900">Nombre: {{ $filtros['buscar'] }}</span>
        @endif
        @if(filled($filtros['departamento_id'] ?? null))
            <span class="rounded-full bg-blue-100 px-2.5 py-1 text-[11px] font-medium text-blue-900">Depto. seleccionado</span>
        @endif
        @if(filled($filtros['oficina_id'] ?? null))
            <span class="rounded-full bg-blue-100 px-2.5 py-1 text-[11px] font-medium text-blue-900">Oficina seleccionada</span>
        @endif
        @if(filled($filtros['folio_factura'] ?? null))
            <span class="rounded-full bg-slate-200 px-2.5 py-1 text-[11px] font-medium text-slate-800">Doc: {{ $filtros['folio_factura'] }}</span>
        @endif
        @if(filled($filtros['fecha_ingreso_desde'] ?? null) || filled($filtros['fecha_ingreso_hasta'] ?? null))
            <span class="rounded-full bg-slate-200 px-2.5 py-1 text-[11px] font-medium text-slate-800">
                Ingreso {{ $filtros['fecha_ingreso_desde'] ?? '…' }} — {{ $filtros['fecha_ingreso_hasta'] ?? '…' }}
            </span>
        @endif
    </div>
@endif

{{-- Resultados --}}
@if($filtrosActivos && ! $tieneDatos)
    <div class="mt-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-4">
        <i class="fas fa-circle-exclamation mt-0.5 text-amber-600"></i>
        <div>
            <p class="text-sm font-semibold text-amber-950">Sin resultados</p>
            <p class="mt-0.5 text-xs text-amber-800">No hay unidades activas que coincidan con esos filtros. Prueba ampliando la búsqueda o limpiando filtros.</p>
        </div>
    </div>
@elseif($tieneDatos)
    <div class="mt-6 space-y-5">
        {{-- Cabecera resultados --}}
        <div class="flex flex-col gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-indigo-600">Resultados</p>
                <h3 class="mt-0.5 text-lg font-bold text-slate-900">{{ $reporteProducto['titulo'] }}</h3>
                @if(filled($reporteProducto['subtitulo_filtros'] ?? null))
                    <p class="mt-1 text-xs text-indigo-700">{{ $reporteProducto['subtitulo_filtros'] }}</p>
                @elseif($filtrosActivos)
                    <p class="mt-1 text-xs text-slate-500">Consulta con filtros aplicados.</p>
                @else
                    <p class="mt-1 text-xs text-slate-500">Mostrando el inventario completo (unidades activas).</p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-center shadow-sm">
                    <p class="text-[10px] font-bold uppercase text-slate-500">Unidades</p>
                    <p class="text-xl font-bold tabular-nums text-slate-900">{{ number_format($resumen['total'] ?? 0) }}</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-center shadow-sm">
                    <p class="text-[10px] font-bold uppercase text-emerald-700">Valor ref.</p>
                    <p class="text-xl font-bold tabular-nums text-emerald-900">${{ number_format($resumen['valor_total'] ?? 0, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2 text-center shadow-sm">
                    <p class="text-[10px] font-bold uppercase text-amber-700">Depreciación</p>
                    <p class="text-xl font-bold tabular-nums text-amber-900">${{ number_format($resumen['depreciacion_total'] ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        {{-- Desglose --}}
        @if(($resumen['por_departamento'] ?? collect())->isNotEmpty() || ($resumen['por_oficina'] ?? collect())->isNotEmpty())
            @php $totalBarrasReporte = max(1, (int) ($resumen['total'] ?? 0)); @endphp
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                @if(($resumen['por_departamento'] ?? collect())->isNotEmpty())
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <h4 class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-600">
                            <i class="fas fa-sitemap text-slate-400"></i> Por departamento
                        </h4>
                        <div class="max-h-48 space-y-2 overflow-y-auto pr-1">
                            @foreach($resumen['por_departamento'] as $r)
                                @php $w = min(100, round(((int) $r['cantidad'] / $totalBarrasReporte) * 100)); @endphp
                                <div>
                                    <div class="mb-0.5 flex justify-between text-xs">
                                        <span class="truncate text-slate-700">{{ $r['nombre'] }}</span>
                                        <span class="ml-2 shrink-0 font-bold tabular-nums text-slate-900">{{ $r['cantidad'] }} <span class="font-medium text-slate-500">({{ $w }}%)</span></span>
                                    </div>
                                    <div class="h-1 rounded-full bg-slate-200"><div class="h-full rounded-full bg-indigo-500" style="width: {{ $w }}%"></div></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if(($resumen['por_oficina'] ?? collect())->isNotEmpty())
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4">
                        <h4 class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-600">
                            <i class="fas fa-building text-slate-400"></i> Por oficina / ubicación
                        </h4>
                        <div class="max-h-48 space-y-2 overflow-y-auto pr-1">
                            @foreach(collect($resumen['por_oficina'])->take(20) as $r)
                                @php $w = min(100, round(((int) $r['cantidad'] / $totalBarrasReporte) * 100)); @endphp
                                <div>
                                    <div class="mb-0.5 flex justify-between text-xs">
                                        <span class="truncate text-slate-700">{{ $r['nombre'] }}</span>
                                        <span class="ml-2 shrink-0 font-bold tabular-nums text-slate-900">{{ $r['cantidad'] }} <span class="font-medium text-slate-500">({{ $w }}%)</span></span>
                                    </div>
                                    <div class="h-1 rounded-full bg-slate-200"><div class="h-full rounded-full bg-blue-500" style="width: {{ $w }}%"></div></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Tabla --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-4 py-2.5">
                <span class="text-xs font-semibold text-slate-700">
                    <i class="fas fa-table-list mr-1 text-slate-400"></i> Detalle de unidades
                </span>
                <span class="text-[10px] text-slate-500">{{ $filas->count() }} filas · clic en ID para ver ficha</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-[1280px] w-full table-fixed text-xs">
                    <colgroup>
                        <col class="w-[52px]">
                        <col class="w-[11rem]">
                        <col class="w-[5.5rem]">
                        <col class="w-[5.5rem]">
                        <col class="w-[5rem]">
                        <col class="w-[6.5rem]">
                        <col class="w-[6.5rem]">
                        <col class="w-[7rem]">
                        <col class="w-[8rem]">
                        <col class="w-[5.5rem]">
                        <col class="w-[5.5rem]">
                    </colgroup>
                    <thead>
                        <tr class="bg-slate-800 text-[10px] font-semibold uppercase tracking-wide text-white">
                            <th class="px-3 py-2.5 text-left">ID</th>
                            <th class="px-3 py-2.5 text-left">Producto</th>
                            <th class="px-3 py-2.5 text-left">Serie</th>
                            <th class="px-3 py-2.5 text-left">Estado</th>
                            <th class="px-3 py-2.5 text-left">Ingreso</th>
                            <th class="px-3 py-2.5 text-left">Folio</th>
                            <th class="px-3 py-2.5 text-left">Factura OC</th>
                            <th class="px-3 py-2.5 text-left">Departamento</th>
                            <th class="px-3 py-2.5 text-left">Ubicación</th>
                            <th class="px-3 py-2.5 text-right">Precio</th>
                            <th class="px-3 py-2.5 text-right">Depreciación</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($filas as $f)
                            @php
                                $descripcion = trim((string) ($f['descripcion'] ?? ''));
                                $tieneDescripcion = filled($descripcion) && $descripcion !== '—';
                                $tieneFactura = filled($f['numero_factura_oc'] ?? null) && ($f['numero_factura_oc'] ?? '—') !== '—';
                            @endphp
                            <tr class="transition hover:bg-indigo-50/30">
                                <td class="whitespace-nowrap px-3 py-2 align-top">
                                    <a href="{{ route('inventario.productos.show-individual', $f['id']) }}"
                                       class="inline-flex items-center gap-1 font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                                        #{{ $f['id'] }}
                                        <i class="fas fa-arrow-up-right-from-square text-[9px] opacity-60"></i>
                                    </a>
                                </td>
                                <td class="px-3 py-2 align-top">
                                    <p class="truncate font-medium text-slate-900" title="{{ $f['nombre'] }}">{{ $f['nombre'] }}</p>
                                    <p class="truncate text-[10px] text-slate-500">{{ $f['categoria'] }}</p>
                                    @if($tieneDescripcion)
                                        <p class="mt-1 line-clamp-2 text-[10px] leading-snug text-slate-600" title="{{ $descripcion }}">{{ $descripcion }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-2 align-top font-mono text-[10px] text-slate-600">
                                    @if(($f['numero_serie'] ?? '—') !== '—')
                                        <span class="block truncate" title="{{ $f['numero_serie'] }}">{{ $f['numero_serie'] }}</span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-2 align-top">
                                    @include('inventario.reportes.partials.estado-badge', ['estado' => $f['estado']])
                                </td>
                                <td class="whitespace-nowrap px-3 py-2 align-top text-slate-700">{{ $f['fecha_ingreso'] }}</td>
                                <td class="px-3 py-2 align-top">
                                    @if(filled($f['folio'] ?? null) && ($f['folio'] ?? '—') !== '—')
                                        <span class="block truncate text-slate-600" title="{{ $f['folio'] }}">{{ $f['folio'] }}</span>
                                    @else
                                        <span class="text-slate-400">Sin folio</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2 align-top">
                                    @if($tieneFactura)
                                        <span class="block truncate font-mono text-[10px] text-slate-600" title="{{ $f['numero_factura_oc'] }}">{{ $f['numero_factura_oc'] }}</span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="truncate px-3 py-2 align-top text-slate-700" title="{{ $f['departamento'] }}">{{ $f['departamento'] }}</td>
                                <td class="px-3 py-2 align-top">
                                    @include('inventario.reportes.partials.ubicacion-badge', ['oficina' => $f['oficina']])
                                </td>
                                <td class="whitespace-nowrap px-3 py-2 text-right align-top tabular-nums text-slate-800">
                                    @if((float) ($f['precio_compra'] ?? 0) > 0)
                                        ${{ number_format((float) $f['precio_compra'], 0, ',', '.') }}
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-2 text-right align-top tabular-nums">
                                    @if(isset($f['depreciacion_acumulada']))
                                        <span class="font-medium text-amber-900">${{ number_format((float) $f['depreciacion_acumulada'], 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-slate-400" title="Requiere tangible, precio, vida útil y fecha de adquisición.">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
