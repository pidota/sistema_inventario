<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte — {{ $reporte['titulo'] ?? '' }}</title>
    <style>
        @page { margin: 12mm 10mm; }
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 7.5px; color: #1e293b; margin: 0; }
        h1 { font-size: 13px; color: #1e3a8a; margin: 0 0 2px; }
        .meta { font-size: 7px; color: #64748b; margin: 0 0 8px; }

        .summary { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin-bottom: 10px; }
        .summary td {
            width: 25%;
            text-align: center;
            padding: 7px 4px;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            background: #f8fafc;
            vertical-align: top;
        }
        .summary .label { font-size: 6.5px; font-weight: bold; text-transform: uppercase; color: #64748b; }
        .summary .num { font-size: 12px; font-weight: bold; color: #0f172a; margin-top: 2px; }
        .summary .depto-list { font-size: 6.5px; line-height: 1.35; text-align: left; color: #475569; margin-top: 3px; }

        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.data thead th {
            background: #1e3a8a;
            color: #fff;
            padding: 4px 3px;
            text-align: left;
            font-size: 6.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            vertical-align: bottom;
        }
        table.data tbody td {
            border: 1px solid #e2e8f0;
            padding: 3px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        table.data tbody tr.row-main td { background: #fff; }
        table.data tbody tr.row-desc td { background: #fff; }
        table.data tbody tr.row-desc td {
            border-top: none;
            padding-top: 0;
            padding-bottom: 4px;
        }
        table.data tbody tr.row-main.striped td,
        table.data tbody tr.row-main.striped + tr.row-desc td { background: #f8fafc; }

        .c-id { width: 4%; text-align: center; font-weight: bold; color: #4338ca; white-space: nowrap; }
        .c-producto { width: 13%; font-weight: bold; line-height: 1.25; }
        .c-serie { width: 9%; font-family: DejaVu Sans Mono, monospace; font-size: 6.5px; color: #475569; }
        .c-estado { width: 7%; }
        .c-fecha { width: 7%; white-space: nowrap; }
        .c-docs { width: 11%; }
        .c-ubicacion { width: 14%; }
        .c-money { width: 8%; text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }

        .sub { line-height: 1.3; }
        .sub + .sub { margin-top: 1px; }
        .muted { color: #64748b; font-size: 6.5px; }
        .empty { color: #94a3b8; }
        .money-val { font-weight: bold; color: #0f172a; }
        .money-dep { font-weight: bold; color: #b45309; }

        .desc-cell {
            font-size: 6.5px;
            line-height: 1.35;
            color: #475569;
            border-left: 3px solid #c7d2fe !important;
            padding-left: 6px !important;
        }
        .desc-label { font-weight: bold; color: #6366f1; margin-right: 3px; }

        thead th.th-right { text-align: right; }
    </style>
</head>
<body>
@php
    $res = $reporte['resumen'] ?? [];
    $filas = $reporte['filas'] ?? collect();
@endphp

<h1>{{ $reporte['titulo'] ?? 'Reporte de productos' }}</h1>
@if(filled($reporte['subtitulo_filtros'] ?? null))
    <p class="meta" style="color:#4338ca;font-weight:bold;">{{ $reporte['subtitulo_filtros'] }}</p>
@endif
<p class="meta">Generado el {{ $generadoEl }} · {{ $filas->count() }} unidad(es)</p>

<table class="summary">
    <tr>
        <td>
            <div class="label">Total unidades</div>
            <div class="num">{{ number_format($res['total'] ?? 0) }}</div>
        </td>
        <td>
            <div class="label">Valor referencial</div>
            <div class="num">${{ number_format($res['valor_total'] ?? 0, 0, ',', '.') }}</div>
        </td>
        <td>
            <div class="label">Depreciación acum.</div>
            <div class="num">${{ number_format($res['depreciacion_total'] ?? 0, 0, ',', '.') }}</div>
        </td>
        <td>
            <div class="label">Por departamento</div>
            <div class="depto-list">
                @forelse($res['por_departamento'] ?? [] as $d)
                    {{ $d['nombre'] }} ({{ $d['cantidad'] }})@if(!$loop->last)<br>@endif
                @empty
                    —
                @endforelse
            </div>
        </td>
    </tr>
</table>

<table class="data">
    <thead>
        <tr>
            <th class="c-id">ID</th>
            <th class="c-producto">Producto</th>
            <th class="c-serie">Serie</th>
            <th class="c-estado">Estado</th>
            <th class="c-fecha">Ingreso</th>
            <th class="c-docs">Folio / Factura</th>
            <th class="c-ubicacion">Depto. / Oficina</th>
            <th class="c-money th-right">Precio</th>
            <th class="c-money th-right">Deprec.</th>
        </tr>
    </thead>
    <tbody>
        @foreach($filas as $f)
            @php
                $tienePrecio = (float) ($f['precio_compra'] ?? 0) > 0;
                $tieneDeprec = isset($f['depreciacion_acumulada']);
                $tieneFactura = filled($f['numero_factura_oc'] ?? null) && ($f['numero_factura_oc'] ?? '—') !== '—';
                $folio = $f['folio'] ?? '—';
                $tieneFolio = filled($folio) && $folio !== '—';
                $descripcion = trim((string) ($f['descripcion'] ?? ''));
                $tieneDescripcion = filled($descripcion) && $descripcion !== '—';
            @endphp
            <tr class="row-main{{ $loop->iteration % 2 === 0 ? ' striped' : '' }}">
                <td class="c-id">#{{ $f['id'] }}</td>
                <td class="c-producto">{{ $f['nombre'] }}</td>
                <td class="c-serie">
                    @if(($f['numero_serie'] ?? '—') !== '—')
                        {{ $f['numero_serie'] }}
                    @else
                        <span class="empty">—</span>
                    @endif
                </td>
                <td class="c-estado">{{ \App\Support\ProductoEstado::label($f['estado']) }}</td>
                <td class="c-fecha">{{ $f['fecha_ingreso'] }}</td>
                <td class="c-docs">
                    @if($tieneFolio)
                        <div class="sub">{{ $folio }}</div>
                    @else
                        <div class="sub empty">Sin folio</div>
                    @endif
                    @if($tieneFactura)
                        <div class="sub muted">F: {{ $f['numero_factura_oc'] }}</div>
                    @endif
                </td>
                <td class="c-ubicacion">
                    <div class="sub">{{ $f['departamento'] }}</div>
                    <div class="sub muted">{{ $f['oficina'] }}</div>
                </td>
                <td class="c-money">
                    @if($tienePrecio)
                        <span class="money-val">${{ number_format((float) $f['precio_compra'], 0, ',', '.') }}</span>
                    @else
                        <span class="empty">—</span>
                    @endif
                </td>
                <td class="c-money">
                    @if($tieneDeprec)
                        <span class="money-dep">${{ number_format((float) $f['depreciacion_acumulada'], 0, ',', '.') }}</span>
                    @else
                        <span class="empty">—</span>
                    @endif
                </td>
            </tr>
            @if($tieneDescripcion)
                <tr class="row-desc">
                    <td colspan="9" class="desc-cell">
                        <span class="desc-label">Descripción:</span>{{ $descripcion }}
                    </td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>
</body>
</html>
