@php
    $tabActiva = $tab ?? 'consulta';
    $qConsulta = array_merge(request()->except(['tab', 'page']), ['tab' => 'consulta']);
    $qGraficos = ['tab' => 'graficos'];
@endphp

<nav class="mb-6 flex flex-wrap gap-2 rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm" aria-label="Secciones de reportes">
    <a href="{{ route('inventario.reportes', $qConsulta) }}"
       class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition sm:flex-none {{ $tabActiva === 'consulta' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50' }}">
        <i class="fas fa-table-list text-xs"></i>
        Consulta
    </a>
    <a href="{{ route('inventario.reportes', $qGraficos) }}"
       class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition sm:flex-none {{ $tabActiva === 'graficos' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50' }}">
        <i class="fas fa-chart-pie text-xs"></i>
        Gráficos
    </a>
</nav>
