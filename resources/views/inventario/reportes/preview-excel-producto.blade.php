<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista previa Excel — {{ $reporte['titulo'] ?? 'Reporte' }}</title>
    @vite(['resources/css/app.css'])
    <style>
        body { background: #f1f5f9; }
        .preview-table { font-size: 11px; }
        .preview-table th {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #1e3a8a;
            color: #fff;
            white-space: nowrap;
        }
        .preview-table td, .preview-table th {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
        }
        .preview-table .col-desc { max-width: 14rem; }
        .preview-table .col-money { white-space: nowrap; text-align: right; }
        .preview-table .col-doc { max-width: 7rem; }
        .preview-table tbody tr:nth-child(even) { background: #f8fafc; }
        .preview-table tbody tr:hover { background: #eff6ff; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .preview-table th { position: static; }
        }
    </style>
</head>
<body class="antialiased text-slate-800">
@php
    $res = $reporte['resumen'] ?? [];
    $filas = $reporte['filas'] ?? collect();
    $urlDescarga = route('inventario.reportes.excel', request()->query());
@endphp

<div class="no-print sticky top-0 z-20 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">
    <div class="mx-auto flex max-w-[100%] flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
        <div class="min-w-0">
            <p class="text-[10px] font-bold uppercase tracking-wide text-emerald-700">Vista previa Excel</p>
            <h1 class="truncate text-sm font-bold text-slate-900 sm:text-base">{{ $reporte['titulo'] ?? 'Reporte de productos' }}</h1>
            @if(filled($reporte['subtitulo_filtros'] ?? null))
                <p class="truncate text-xs text-indigo-700">{{ $reporte['subtitulo_filtros'] }}</p>
            @endif
            <p class="text-xs text-slate-500">Generado el {{ $generadoEl }} · {{ $filas->count() }} fila(s)</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('inventario.reportes', request()->query()) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <i class="fas fa-arrow-left"></i> Volver a reportes
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <i class="fas fa-print"></i> Imprimir
            </button>
            <a href="{{ $urlDescarga }}"
               class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                <i class="fas fa-download"></i> Descargar Excel
            </a>
        </div>
    </div>
</div>

<div class="mx-auto max-w-[100%] p-4 sm:p-6">
    <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-500">Total unidades</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($res['total'] ?? 0) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-500">Valor referencial</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-emerald-800">${{ number_format($res['valor_total'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-500">Depreciación acumulada</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-amber-800">${{ number_format($res['depreciacion_total'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 shadow-sm sm:col-span-2">
            <p class="text-[10px] font-bold uppercase text-slate-500">Nota</p>
            <p class="mt-1 text-xs leading-relaxed text-slate-600">
                Esta vista muestra el mismo contenido que el archivo Excel. Usa <strong>Descargar Excel</strong> para obtener el .xlsx.
            </p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="preview-table min-w-full border-collapse text-left">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Identificador</th>
                    <th>Serie</th>
                    <th>Categoría</th>
                    <th>Marca</th>
                    <th>Estado</th>
                    <th>F. ingreso</th>
                    <th>F. adquisición</th>
                    <th>Folio</th>
                    <th>Factura OC</th>
                    <th>N° Orden</th>
                    <th>Departamento</th>
                    <th>Oficina</th>
                    <th>Precio</th>
                    <th>Depreciación</th>
                </tr>
            </thead>
            <tbody>
                @forelse($filas as $f)
                    @php
                        $descripcion = trim((string) ($f['descripcion'] ?? ''));
                        $tieneDescripcion = filled($descripcion) && $descripcion !== '—';
                    @endphp
                    <tr>
                        <td class="font-mono tabular-nums">{{ $f['id'] }}</td>
                        <td class="min-w-[10rem] font-medium text-slate-900">{{ $f['nombre'] }}</td>
                        <td class="col-desc text-slate-600">
                            @if($tieneDescripcion)
                                <span class="line-clamp-2" title="{{ $descripcion }}">{{ $descripcion }}</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="font-mono text-[10px]">{{ $f['identificador'] }}</td>
                        <td class="font-mono text-[10px]">{{ ($f['numero_serie'] ?? '—') !== '—' ? $f['numero_serie'] : '—' }}</td>
                        <td>{{ $f['categoria'] }}</td>
                        <td>{{ $f['marca'] }}</td>
                        <td>{{ \App\Support\ProductoEstado::label($f['estado']) }}</td>
                        <td class="whitespace-nowrap">{{ $f['fecha_ingreso'] }}</td>
                        <td class="whitespace-nowrap">{{ $f['fecha_adquisicion'] }}</td>
                        <td class="col-doc truncate" title="{{ $f['folio'] }}">{{ filled($f['folio'] ?? null) && ($f['folio'] ?? '—') !== '—' ? $f['folio'] : '—' }}</td>
                        <td class="col-doc truncate font-mono text-[10px]" title="{{ $f['numero_factura_oc'] }}">{{ filled($f['numero_factura_oc'] ?? null) && ($f['numero_factura_oc'] ?? '—') !== '—' ? $f['numero_factura_oc'] : '—' }}</td>
                        <td class="font-mono text-[10px]">{{ $f['numero_orden'] }}</td>
                        <td>{{ $f['departamento'] }}</td>
                        <td>{{ $f['oficina'] }}</td>
                        <td class="col-money tabular-nums">
                            @if((float) ($f['precio_compra'] ?? 0) > 0)
                                ${{ number_format((float) $f['precio_compra'], 0, ',', '.') }}
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="col-money tabular-nums text-amber-900">
                            @if(isset($f['depreciacion_acumulada']))
                                ${{ number_format((float) $f['depreciacion_acumulada'], 0, ',', '.') }}
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="17" class="px-4 py-8 text-center text-sm text-slate-500">Sin datos para mostrar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</body>
</html>
