@php
    $k = $graficos['kpis'] ?? [];
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-wide text-indigo-600">Análisis visual</p>
            <h2 class="text-lg font-bold text-slate-900">Gráficos del inventario</h2>
            <p class="mt-1 text-xs text-slate-500">Patrimonio, depreciación y distribución de unidades activas en todo el municipio.</p>
        </div>
        <p class="text-[10px] text-slate-400">Actualizado al cargar la página</p>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
            <p class="text-[10px] font-bold uppercase text-emerald-700">Valor inventario</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-emerald-900">${{ number_format((float) ($k['valor_total'] ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
            <p class="text-[10px] font-bold uppercase text-amber-700">Depreciación acum.</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-amber-900">${{ number_format((float) ($k['depreciacion_total'] ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
            <p class="text-[10px] font-bold uppercase text-blue-700">Valor residual</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-blue-900">${{ number_format((float) ($k['valor_residual'] ?? 0), 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-[10px] font-bold uppercase text-slate-500">Unidades activas</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ number_format((int) ($k['unidades'] ?? 0)) }}</p>
            <p class="mt-1 text-[10px] text-slate-500">{{ number_format((int) ($k['en_oficinas'] ?? 0)) }} en oficinas · {{ number_format((int) ($k['en_bodega'] ?? 0)) }} en bodega</p>
        </div>
    </div>

    {{-- Fila 1: patrimonio + ubicación + tipo --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Composición patrimonial</h3>
            <p id="chart-patrimonio-subtitulo" class="mb-3 text-[11px] text-slate-500">{{ $graficos['patrimonio']['subtitulo'] ?? 'Residual, depreciado y valor sin depreciar calculado' }}</p>
            <div class="chart-box relative mx-auto h-56 max-w-xs"><canvas id="chart-patrimonio"></canvas></div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Ubicación física</h3>
            <p class="mb-3 text-[11px] text-slate-500">Unidades en oficinas vs bodega</p>
            <div class="chart-box relative mx-auto h-56 max-w-xs"><canvas id="chart-ubicacion"></canvas></div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Tangible vs intangible</h3>
            <p class="mb-3 text-[11px] text-slate-500">Distribución por tipo de bien</p>
            <div class="chart-box relative mx-auto h-56 max-w-xs"><canvas id="chart-tipo"></canvas></div>
        </div>
    </div>

    {{-- Fila 2: departamentos --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Unidades por departamento</h3>
            <p class="mb-3 text-[11px] text-slate-500">Bienes asignados según departamento de la oficina</p>
            <div class="chart-box relative h-72"><canvas id="chart-depto-unidades"></canvas></div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Valor por departamento</h3>
            <p class="mb-3 text-[11px] text-slate-500">Suma del precio de compra por departamento</p>
            <div class="chart-box relative h-72"><canvas id="chart-depto-valor"></canvas></div>
        </div>
    </div>

    {{-- Fila 3: oficinas y categorías --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Top oficinas (unidades)</h3>
            <p class="mb-3 text-[11px] text-slate-500">Las 12 oficinas con más bienes asignados</p>
            <div class="chart-box relative h-80"><canvas id="chart-oficinas"></canvas></div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Unidades por categoría</h3>
            <p class="mb-3 text-[11px] text-slate-500">Top 10 categorías del inventario</p>
            <div class="chart-box relative h-80"><canvas id="chart-categorias"></canvas></div>
        </div>
    </div>

    {{-- Fila 4: estado, productos, ingresos --}}
    <div class="grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-1">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Por estado operativo</h3>
            <p class="mb-3 text-[11px] text-slate-500">Disponible, asignado, en revisión, etc.</p>
            <div class="chart-box relative h-64"><canvas id="chart-estado"></canvas></div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-1">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Top productos (unidades)</h3>
            <p class="mb-3 text-[11px] text-slate-500">Nombres con más unidades registradas</p>
            <div class="chart-box relative h-64"><canvas id="chart-productos"></canvas></div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-1">
            <h3 class="mb-1 text-sm font-bold text-slate-900">Ingresos mensuales</h3>
            <p class="mb-3 text-[11px] text-slate-500">Altas de unidades en los últimos 12 meses</p>
            <div class="chart-box relative h-64"><canvas id="chart-ingresos"></canvas></div>
        </div>
    </div>
</div>
