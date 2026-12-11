<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Informe Toma {{ $toma->codigo_periodo }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #1f2937; }
        .header { border-bottom: 2px solid #334155; margin-bottom: 14px; padding-bottom: 8px; }
        .header h1 { margin: 0; font-size: 20px; color: #0f172a; }
        .muted { color: #475569; font-size: 10px; margin-top: 3px; }
        .section-title { margin: 16px 0 8px; font-size: 13px; font-weight: bold; color: #0f172a; }
        .grid { width: 100%; border-collapse: separate; border-spacing: 6px; }
        .card { border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px; text-align: center; background: #f8fafc; }
        .card .label { font-size: 10px; color: #475569; text-transform: uppercase; }
        .card .value { font-size: 16px; font-weight: bold; color: #0f172a; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; vertical-align: top; }
        th { background: #e2e8f0; text-align: left; font-size: 10px; text-transform: uppercase; color: #334155; }
        td { font-size: 10px; }
        .subtle { font-size: 9px; color: #64748b; }
        .page-break { page-break-before: always; }
        .footer { margin-top: 14px; border-top: 1px solid #cbd5e1; padding-top: 6px; text-align: right; font-size: 9px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Informe de Toma de Inventario · {{ $toma->codigo_periodo }}</h1>
        <div class="muted">
            Estado: {{ str_replace('_', ' ', $toma->estado) }} ·
            Inicio: {{ $toma->fecha_inicio?->format('d/m/Y') }} ·
            Cierre programado: {{ $toma->fecha_cierre_programada?->format('d/m/Y') }} ·
            Cierre real: {{ $toma->fecha_cierre_real?->format('d/m/Y') ?? '—' }}
        </div>
        <div class="muted">
            Elaborado por: {{ $toma->creador->name ?? '—' }} · Generado: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="section-title">Resumen consolidado</div>
    <table class="grid">
        <tr>
            <td class="card"><div class="label">Total</div><div class="value">{{ $totalesGlobales['total'] }}</div></td>
            <td class="card"><div class="label">Pendientes</div><div class="value">{{ $totalesGlobales['pendiente'] }}</div></td>
            <td class="card"><div class="label">OK</div><div class="value">{{ $totalesGlobales['ok'] }}</div></td>
            <td class="card"><div class="label">Requiere ajuste</div><div class="value">{{ $totalesGlobales['requiere_ajuste'] }}</div></td>
            <td class="card"><div class="label">Mal estado</div><div class="value">{{ $totalesGlobales['mal_estado'] }}</div></td>
            <td class="card"><div class="label">No encontrado</div><div class="value">{{ $totalesGlobales['no_encontrado'] }}</div></td>
            <td class="card"><div class="label">Sobrante</div><div class="value">{{ $totalesGlobales['sobrante_no_registrado'] }}</div></td>
        </tr>
    </table>

    @foreach($toma->oficinas as $idx => $fila)
        @php
            $resumen = $fila->detalles
                ->groupBy('resultado')
                ->map(fn ($items) => $items->count());
            $pendientes = (int) ($resumen['pendiente'] ?? 0);
            $totalOficina = (int) $fila->detalles->count();
        @endphp

        <div class="{{ $idx > 0 ? 'page-break' : '' }}"></div>
        <div class="section-title">
            Oficina: {{ $fila->oficina->nombre ?? '—' }} ({{ $fila->oficina->departamento->nombre ?? 'Sin departamento' }})
        </div>
        <div class="muted">
            Estado oficina: {{ str_replace('_', ' ', $fila->estado) }} ·
            Encargado oficina: {{ $fila->oficina->encargado->name ?? '—' }} ·
            Total items: {{ $totalOficina }} · Pendientes: {{ $pendientes }}
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 28%;">Bien</th>
                    <th style="width: 12%;">Código/Serie</th>
                    <th style="width: 8%;">Cant.</th>
                    <th style="width: 14%;">Resultado</th>
                    <th style="width: 20%;">Observación</th>
                    <th style="width: 18%;">Revisión</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fila->detalles as $detalle)
                    @php
                        $asig = $detalle->productoOficina;
                        $p = $asig?->producto;
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $p->nombre ?? 'Producto no disponible' }}</strong><br>
                            <span class="subtle">{{ $p->categoria->nombre ?? 'Sin categoría' }}</span>
                        </td>
                        <td>{{ $p ? $p->codigoSerieEtiquetaCartola() : '—' }}</td>
                        <td>{{ $asig->cantidad_asignada ?? 0 }}</td>
                        <td>{{ str_replace('_', ' ', $detalle->resultado) }}</td>
                        <td>{{ $detalle->observacion ?: '—' }}</td>
                        <td>
                            {{ $detalle->revisor->name ?? '—' }}<br>
                            <span class="subtle">{{ $detalle->revisado_en?->format('d/m/Y H:i') ?? '—' }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="footer">
        Informe generado por Sistema de Inventario Municipal
    </div>
</body>
</html>
