@extends('layouts.inventario')

@php
    $esBodega = (bool) ($es_bodega ?? false);
@endphp

@section('title', $esBodega ? 'Bodega' : 'Oficina: '.$oficina->nombre)
@section('page-title', $esBodega ? 'Bienes en bodega' : 'Bienes en oficina')
@section('page-description')
    @if ($esBodega)
        Unidades sin custodia en oficina · impresión masiva de etiquetas QR
    @else
        {{ $oficina->nombre }} · {{ $oficina->departamento->nombre ?? 'Sin departamento' }}
    @endif
@endsection

@section('content')
    @php
        /** @var \App\Models\Oficina $oficina */
        /** @var \Illuminate\Support\Collection $asignaciones */
        /** @var array $totales */
        /** @var \App\Actions\Inventario\ObtenerProductosPorOficinasParaVistaAction $vistaAction */
    @endphp

    <nav class="mb-6">
        <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-500">
            <li>
                <a href="{{ route('inventario.productos.en-oficinas') }}" class="font-medium text-violet-700 hover:text-violet-900 hover:underline">
                    <i class="fas fa-building mr-1"></i>Todas las oficinas
                </a>
            </li>
            <li class="flex items-center gap-2">
                <span class="text-slate-300">/</span>
                <span class="font-semibold text-slate-900">{{ $oficina->nombre }}</span>
            </li>
        </ol>
    </nav>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $esBodega ? 'bg-amber-800' : 'bg-slate-900' }} text-white">
                    <i class="fas {{ $esBodega ? 'fa-warehouse' : 'fa-door-open' }}"></i>
                </span>
                {{ $oficina->nombre }}
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                @if ($esBodega)
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 font-medium text-amber-900 ring-1 ring-amber-200">
                        <i class="fas fa-info-circle text-[10px]"></i>
                        Sin asignación activa a oficina municipal
                    </span>
                @elseif ($oficina->departamento)
                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 font-medium text-slate-800">
                        <i class="fas fa-sitemap text-[10px]"></i>
                        {{ $oficina->departamento->nombre }}
                    </span>
                @endif
            </p>
            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                <span class="inline-flex items-center gap-1 rounded-full bg-white px-2.5 py-1 font-semibold text-slate-700 ring-1 ring-slate-200">
                    <i class="fas fa-box text-slate-500"></i>
                    {{ $totales['activas'] }} {{ $totales['activas'] === 1 ? 'bien' : 'bienes' }} {{ $esBodega ? 'en bodega' : 'asignados' }}
                </span>
                @if ($totales['vencidos'] > 0)
                    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2.5 py-1 font-semibold text-red-800 ring-1 ring-red-200">
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ $totales['vencidos'] }} vencido(s)
                    </span>
                @endif
                @if ($totales['proximos_30'] > 0)
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 font-semibold text-amber-900 ring-1 ring-amber-200">
                        <i class="fas fa-clock"></i>
                        {{ $totales['proximos_30'] }} próximo(s) 30 días
                    </span>
                @endif
                @if (($totales['vigentes'] ?? 0) > 0)
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-1 font-semibold text-emerald-900 ring-1 ring-emerald-200">
                        <i class="fas fa-check-circle"></i>
                        {{ $totales['vigentes'] }} vigente(s)
                    </span>
                @endif
            </div>
        </div>
        <div class="flex shrink-0 flex-col gap-2 sm:items-end">
            <a href="{{ route('inventario.productos.en-oficinas') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                <i class="fas fa-arrow-left text-xs"></i>
                Volver al listado
            </a>
            <a href="{{ route('inventario.productos.index') }}"
               class="text-center text-xs font-medium text-slate-500 hover:text-slate-800">
                Ir a gestión de productos
            </a>
        </div>
    </div>

    @if (! $esBodega)
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Encargado de la oficina</p>
        @if ($oficina->encargado)
            <p class="mt-1 text-lg font-semibold text-slate-900">{{ $oficina->encargado->name }}</p>
            @if ($oficina->encargado->cargo)
                <p class="text-sm text-slate-600">{{ $oficina->encargado->cargo }}</p>
            @endif
            @if ($oficina->encargado->email)
                <p class="mt-1 text-sm text-slate-500">
                    <i class="fas fa-envelope mr-1 text-slate-400"></i>{{ $oficina->encargado->email }}
                </p>
            @endif
        @else
            <p class="mt-1 text-sm italic text-slate-500">Sin encargado designado en el sistema.</p>
        @endif
    </div>

    @php
        $qrOficina = $oficina->qrActivo;
    @endphp
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wide text-slate-500">QR de oficina</p>
                <p class="mt-1 text-sm text-slate-700">
                    Este código debe estar instalado físicamente en la oficina para su escaneo.
                </p>
                @if ($qrOficina)
                    <p class="mt-2 text-xs text-slate-600"><strong>Código:</strong> {{ $qrOficina->codigo }}</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <a href="{{ route('qr.oficina.publico', $qrOficina->codigo) }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-800 hover:bg-indigo-100">
                            <i class="fas fa-up-right-from-square text-[10px]"></i>
                            Abrir QR público
                        </a>
                        <a href="{{ route('inventario.productos.oficina.imprimir-qr', $oficina) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 shadow-sm hover:bg-slate-50">
                            <i class="fas fa-print text-[10px]"></i>
                            Imprimir QR
                        </a>
                    </div>
                @else
                    <div class="mt-2 inline-flex items-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                        <i class="fas fa-triangle-exclamation"></i>
                        Sin QR activo para esta oficina.
                    </div>
                @endif
            </div>
            @if ($qrOficina && $qrOficina->imagen_qr_url)
                <div class="rounded-xl border border-slate-200 bg-white p-2">
                    <img src="{{ $qrOficina->imagen_qr_url }}"
                         alt="QR oficina {{ $oficina->nombre }}"
                         class="h-28 w-28 object-contain">
                </div>
            @endif
        </div>
    </div>
    @else
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50/60 p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wide text-amber-800">Etiquetas QR de bienes</p>
            <p class="mt-1 text-sm text-amber-950">
                Seleccione las unidades en la tabla y use <strong>Imprimir seleccionados</strong> para generar etiquetas QR por unidad (igual que en una oficina).
            </p>
        </div>
    @endif

    @if ($asignaciones->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-10 text-center text-slate-600">
            <i class="fas fa-inbox text-3xl text-slate-400 mb-3"></i>
            <p class="font-medium text-slate-800">{{ $esBodega ? 'Sin bienes en bodega' : 'Sin bienes con asignación activa' }}</p>
            <p class="mt-1 text-sm">{{ $esBodega ? 'Todas las unidades operativas tienen custodia en una oficina o no hay stock disponible.' : 'Esta oficina no tiene unidades en custodia según el inventario actual.' }}</p>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <x-etiqueta-qr-bulk-toolbar
                :imprimir-route="route('inventario.productos.etiquetas-qr.imprimir')"
                target-table-id="tabla-productos-oficina"
            />
            <div class="overflow-x-auto">
                <table id="tabla-productos-oficina" class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        <tr>
                            <th class="w-10 px-3 py-3"></th>
                            <th class="px-4 py-3">Bien</th>
                            <th class="px-4 py-3 hidden lg:table-cell">Tipo</th>
                            <th class="px-4 py-3 hidden md:table-cell">Identificador</th>
                            <th class="px-4 py-3 hidden xl:table-cell">Serie</th>
                            <th class="px-4 py-3 min-w-[160px]">
                                <span class="block">{{ $esBodega ? 'Ubicación' : 'Asignación' }}</span>
                                <span class="mt-0.5 block text-[10px] font-normal normal-case tracking-normal text-slate-500">{{ $esBodega ? 'Custodia municipal' : 'Fecha, cantidad y responsables' }}</span>
                            </th>
                            <th class="px-4 py-3 min-w-[200px]">
                                <span class="block">Vigencias</span>
                                <span class="mt-0.5 block text-[10px] font-normal normal-case tracking-normal text-slate-500">Según datos del bien (garantía / licencia)</span>
                            </th>
                            <th class="px-4 py-3 min-w-[120px]">Etiqueta QR</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($asignaciones as $grupoIdx => $grupo)
                            @if ($grupo->unidades_grupo <= 1)
                                @include('inventario.productos.partials.fila-asignacion-oficina-detalle', [
                                    'asignacion' => $grupo->representante_asignacion,
                                    'vistaAction' => $vistaAction,
                                    'esBodega' => $esBodega,
                                ])
                            @else
                                @php
                                    $p = $grupo->producto;
                                    $esIntangible = ($p->tipo ?? 'tangible') === 'intangible';
                                    $identificador = $grupo->identificador;
                                    $tieneVencido = $grupo->asignaciones->contains(
                                        fn ($a) => $vistaAction->asignacionEstaVencida($a)
                                    );
                                    $seriesUnicas = $grupo->asignaciones
                                        ->map(function ($a) {
                                            $producto = $a->producto;
                                            if ($producto === null || ! $producto->tieneNumeroSerieRealVisible()) {
                                                return null;
                                            }

                                            return $producto->numeroSerieParaMostrar('');
                                        })
                                        ->filter()
                                        ->unique()
                                        ->values();
                                @endphp
                                <tr class="grupo-oficina-principal bg-violet-50/40 hover:bg-violet-50/70 {{ $tieneVencido ? 'ring-1 ring-inset ring-red-100' : '' }}"
                                    data-grupo-principal="{{ $grupoIdx }}">
                                    <td class="px-3 py-3 align-top">
                                        <span class="inline-flex h-4 w-4 items-center justify-center rounded border border-dashed border-slate-300 text-[9px] text-slate-400" title="Seleccione unidades al expandir el grupo">—</span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="flex flex-wrap items-start gap-2">
                                            <button type="button"
                                                    class="grupo-oficina-toggle inline-flex items-center gap-1.5 rounded-lg border border-violet-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-violet-900 shadow-sm hover:bg-violet-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400"
                                                    data-grupo-id="{{ $grupoIdx }}"
                                                    aria-expanded="false"
                                                    aria-controls="grupo-oficina-detalle-{{ $grupoIdx }}">
                                                <i class="grupo-oficina-toggle-icon fas fa-chevron-down text-[10px] transition-transform duration-200" aria-hidden="true"></i>
                                                <span>{{ $grupo->unidades_grupo }} bienes</span>
                                            </button>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900">{{ $p->nombre }}</p>
                                                @if ($p->categoria)
                                                    <p class="mt-0.5 text-xs text-slate-500">{{ $p->categoria->nombre }}</p>
                                                @endif
                                                <p class="mt-1 text-[11px] text-violet-800">
                                                    Mismo identificador · clic para ver cada unidad
                                                </p>
                                            </div>
                                        </div>
                                        <div class="mt-1 lg:hidden text-xs text-slate-600">
                                            {{ $esIntangible ? 'Intangible' : 'Tangible' }}
                                            ·
                                            <span class="font-mono">{{ $identificador ?: '—' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top hidden lg:table-cell">
                                        <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-800">
                                            {{ $esIntangible ? 'Intangible' : 'Tangible' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top hidden md:table-cell">
                                        <span class="font-mono text-xs font-semibold text-violet-900">{{ $identificador ?: '—' }}</span>
                                    </td>
                                    <td class="px-4 py-3 align-top font-mono text-xs text-slate-600 hidden xl:table-cell">
                                        @if ($seriesUnicas->count() === 1)
                                            {{ $seriesUnicas->first() }}
                                        @elseif ($seriesUnicas->isEmpty())
                                            —
                                        @else
                                            Varias ({{ $seriesUnicas->count() }})
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 align-top text-xs text-slate-700">
                                        @if ($esBodega)
                                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-2 py-1 font-semibold text-amber-900 ring-1 ring-amber-200">
                                                <i class="fas fa-warehouse text-[10px]"></i>
                                                En bodega
                                            </span>
                                            <div class="mt-1 text-slate-500">{{ $grupo->unidades_grupo }} unidades</div>
                                        @else
                                            @if ($grupo->fecha_asignacion)
                                                <div>
                                                    {{ $grupo->fecha_asignacion->format('d/m/Y') }}
                                                    @if ($grupo->fecha_asignacion_hasta)
                                                        — {{ $grupo->fecha_asignacion_hasta->format('d/m/Y') }}
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                            <div class="text-slate-500">Cant. total: {{ $grupo->cantidad_total }}</div>
                                            <div class="mt-2">
                                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Placa patrimonial</p>
                                                <span class="mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 {{ $grupo->estado_placa_badge }}">
                                                    {{ $grupo->estado_placa_texto }}
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 align-top text-xs text-slate-600">
                                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Vigencias</p>
                                        <p class="mt-1">Varían por unidad — expanda el grupo</p>
                                    </td>
                                    <td class="px-4 py-3 align-top text-xs text-slate-500">
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2 py-1 font-medium text-slate-600">
                                            <i class="fas fa-layer-group text-[10px]"></i>
                                            Por unidad
                                        </span>
                                    </td>
                                </tr>
                                @foreach ($grupo->asignaciones as $asignacion)
                                    @include('inventario.productos.partials.fila-asignacion-oficina-detalle', [
                                        'asignacion' => $asignacion,
                                        'vistaAction' => $vistaAction,
                                        'esSubfila' => true,
                                        'grupoDetalleId' => $grupoIdx,
                                        'esBodega' => $esBodega,
                                    ])
                                @endforeach
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 bg-slate-50/90 px-4 py-3 text-xs leading-relaxed text-slate-600">
                @if ($esBodega)
                    Unidades en <strong>bodega</strong> (sin custodia activa en oficina). Los mismos identificadores se agrupan; use <strong>«N bienes»</strong> para elegir unidades e imprimir etiquetas QR.
                @else
                    Bienes con asignación <strong>activa</strong> en esta oficina. Los que comparten el mismo identificador (código o licencia) se agrupan; use el botón <strong>«N bienes»</strong> para desplegar cada unidad.
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    @include('components.etiqueta-qr-producto-script')
    <script>
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.grupo-oficina-toggle');
            if (!btn) return;

            var grupoId = btn.getAttribute('data-grupo-id');
            if (grupoId === null || grupoId === '') return;

            var expanded = btn.getAttribute('aria-expanded') === 'true';
            var filas = document.querySelectorAll('tr[data-grupo-detalle="' + grupoId + '"]');
            var icon = btn.querySelector('.grupo-oficina-toggle-icon');

            filas.forEach(function (fila) {
                fila.classList.toggle('hidden', expanded);
            });

            btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            if (icon) {
                icon.classList.toggle('rotate-180', !expanded);
            }
        });
    </script>
@endpush
