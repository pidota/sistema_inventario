{{--
    $asignacionActiva: \App\Models\ProductoOficina|null (con oficina.departamento cargado)
    $variante: 'header_oscuro' | 'tarjeta_clara'
--}}
@php
    $variante = $variante ?? 'tarjeta_clara';
    $o = $asignacionActiva?->oficina;
@endphp

@if($variante === 'header_oscuro')
    <div class="mx-auto mt-4 w-full max-w-2xl rounded-xl border border-white/25 bg-white/10 px-4 py-3 text-left text-sm text-white shadow-inner backdrop-blur-sm lg:mx-0 lg:max-w-none">
        @if($asignacionActiva && ! $o)
            <div class="flex items-center gap-2 text-amber-100">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Hay una asignación activa pero no se pudo cargar la oficina (datos inconsistentes).</span>
            </div>
        @elseif($o)
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3">
                <span class="inline-flex items-center gap-1.5 font-semibold text-white">
                    <i class="fas fa-building text-amber-200"></i>
                    Oficina: {{ $o->nombre }}
                </span>
                <span class="hidden sm:inline text-white/40">|</span>
                <span class="text-blue-100">
                    <i class="fas fa-sitemap mr-1 opacity-80"></i>
                    {{ $o->departamento->nombre ?? 'Sin departamento' }}
                </span>
            </div>
            @if($asignacionActiva->cantidad_asignada > 1)
                <p class="mt-1 text-xs text-blue-200/90">Cantidad asignada en esta oficina: {{ $asignacionActiva->cantidad_asignada }}</p>
            @endif
        @else
            <div class="flex items-center gap-2 text-blue-100">
                <i class="fas fa-building text-amber-200"></i>
                <span><strong class="text-white">Sin oficina asignada</strong> — esta unidad no tiene una asignación activa en el módulo de inventario.</span>
            </div>
        @endif
    </div>
@else
    <div class="rounded-xl border p-3 {{ $o ? 'border-amber-200 bg-amber-50/80' : ($asignacionActiva ? 'border-amber-200 bg-amber-50/50' : 'border-slate-200 bg-slate-50') }}">
        <div class="mb-1 flex items-center gap-2 text-xs font-bold uppercase tracking-wide {{ $o || $asignacionActiva ? 'text-amber-900' : 'text-slate-600' }}">
            <i class="fas fa-building"></i>
            Asignación a oficina (solo lectura)
        </div>
        @if($asignacionActiva && ! $o)
            <p class="text-sm text-amber-900">Asignación activa sin oficina vinculada. Revisa el módulo de asignaciones.</p>
        @elseif($o)
            <p class="text-sm font-semibold text-slate-900">
                <i class="fas fa-building text-amber-600 mr-1"></i>{{ $o->nombre }}
            </p>
            <dl class="mt-2 grid grid-cols-1 gap-1 text-xs text-slate-700 sm:grid-cols-2">
                <div><span class="text-slate-500">Departamento:</span> {{ $o->departamento->nombre ?? '—' }}</div>
                @if($o->encargado)
                    <div><span class="text-slate-500">Encargado:</span> {{ $o->encargado->name }}</div>
                @endif
            </dl>
            @if($asignacionActiva && $asignacionActiva->cantidad_asignada > 1)
                <p class="mt-2 text-[11px] text-slate-500">Cantidad en esta asignación: {{ $asignacionActiva->cantidad_asignada }}</p>
            @endif
            <p class="mt-2 text-[11px] text-slate-500 leading-snug">Para cambiar de oficina usa el módulo de <strong>asignaciones</strong> del inventario; aquí solo se muestra el estado actual.</p>
        @else
            <p class="text-sm text-slate-700">
                <i class="fas fa-building text-slate-400 mr-1"></i>
                <strong>Sin oficina asignada</strong> — no hay asignación activa para esta unidad.
            </p>
        @endif
    </div>
@endif
