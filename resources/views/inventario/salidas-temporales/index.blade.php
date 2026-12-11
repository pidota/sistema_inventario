@extends('layouts.inventario')

@section('title', 'Salidas temporales')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-truck-fast mr-1.5 text-slate-500 text-[10px]"></i>
                    Control de inventario
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Salidas temporales</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-2xl leading-snug">
                    Control de bienes fuera de dependencias (Art. 13). Autoriza, rechaza o registra el retorno de bienes.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('inventario.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5">
            <h2 class="text-sm font-semibold text-slate-900">Filtros</h2>
            <p class="text-xs text-slate-500 mt-0.5">Filtra solicitudes por estado del trámite</p>
        </div>
        <form method="GET" class="p-4 sm:p-5 flex flex-wrap items-end gap-3">
            <div class="min-w-[10rem]">
                <label for="estado" class="mb-1 block text-[11px] font-medium text-slate-600">Estado</label>
                <select id="estado" name="estado" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    @foreach(['pendiente','autorizada','vencida','rechazada','retornada','todas'] as $estado)
                        <option value="{{ $estado }}" @selected($filtro === $estado)>{{ str_replace('_', ' ', $estado) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 h-10"
                    style="background-color:#0f172a;color:#ffffff;">
                <i class="fas fa-filter text-[10px]"></i>
                Filtrar
            </button>
        </form>
    </div>

    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex min-w-0 items-center gap-3">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                    <i class="fas fa-table text-sm"></i>
                </span>
                <div>
                    <h2 class="text-sm sm:text-base font-semibold text-slate-900">Solicitudes</h2>
                    <p class="text-xs text-slate-500">Gestión de autorizaciones y retornos</p>
                </div>
            </div>
            @if($solicitudes->total() > 0)
                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200 tabular-nums">
                    {{ $solicitudes->total() }} en total
                </span>
            @endif
        </div>

        @if($solicitudes->count() > 0)
            <div class="p-4 sm:p-5">
                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-[960px] w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th class="px-3 py-2.5 text-left min-w-[9rem]">Bien</th>
                                    <th class="px-3 py-2.5 text-left min-w-[6rem]">Solicitó</th>
                                    <th class="px-3 py-2.5 text-left min-w-[7rem]">Destino</th>
                                    <th class="px-3 py-2.5 text-left min-w-[8rem]">Periodo</th>
                                    <th class="px-3 py-2.5 text-center min-w-[5rem]">Estado</th>
                                    <th class="px-3 py-2.5 text-right min-w-[14rem]">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($solicitudes as $s)
                                    <tr class="hover:bg-slate-50/80 transition-colors align-top">
                                        <td class="px-3 py-2.5">
                                            <p class="font-semibold text-slate-900 text-xs">{{ $s->producto->nombre ?? 'Bien' }}</p>
                                            <p class="text-[10px] text-slate-500 mt-0.5">{{ $s->oficinaOrigen->nombre ?? 'Oficina' }}</p>
                                        </td>
                                        <td class="px-3 py-2.5 text-xs text-slate-800">{{ $s->solicitadoPor->name ?? '—' }}</td>
                                        <td class="px-3 py-2.5 text-xs text-slate-800">{{ $s->lugar_destino }}</td>
                                        <td class="px-3 py-2.5 text-xs text-slate-700 tabular-nums whitespace-nowrap">
                                            {{ $s->fecha_salida_desde?->format('d/m/Y') }} — {{ $s->fecha_salida_hasta?->format('d/m/Y') }}
                                        </td>
                                        <td class="px-3 py-2.5 text-center">
                                            @include('salidas-temporales._estado-badge', ['estado' => $s->estado])
                                        </td>
                                        <td class="px-3 py-2.5 text-right">
                                            @if($s->estado === 'pendiente')
                                                <div class="flex flex-col items-end gap-2">
                                                    <form method="POST" action="{{ route('inventario.salidas-temporales.aprobar', $s) }}" class="flex flex-wrap items-center justify-end gap-1.5">
                                                        @csrf
                                                        <input type="text" name="comentario_encargado"
                                                               class="min-w-[8rem] max-w-[12rem] rounded-lg border border-slate-200 px-2 py-1.5 text-[11px] shadow-sm focus:border-slate-400 focus:outline-none focus:ring-1 focus:ring-slate-200"
                                                               placeholder="Comentario (opc.)">
                                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-emerald-700 bg-emerald-700 px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-emerald-800">
                                                            <i class="fas fa-check text-[9px]"></i> Aprobar
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('inventario.salidas-temporales.rechazar', $s) }}" class="flex flex-wrap items-center justify-end gap-1.5">
                                                        @csrf
                                                        <input type="text" name="observacion_rechazo" required
                                                               class="min-w-[8rem] max-w-[12rem] rounded-lg border border-slate-200 px-2 py-1.5 text-[11px] shadow-sm focus:border-slate-400 focus:outline-none focus:ring-1 focus:ring-slate-200"
                                                               placeholder="Motivo rechazo">
                                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-[11px] font-semibold text-red-800 hover:bg-red-100">
                                                            <i class="fas fa-times text-[9px]"></i> Rechazar
                                                        </button>
                                                    </form>
                                                </div>
                                            @elseif(in_array($s->estado, ['autorizada', 'vencida'], true))
                                                <form method="POST" action="{{ route('inventario.salidas-temporales.retornar', $s) }}" class="flex flex-wrap items-center justify-end gap-1.5">
                                                    @csrf
                                                    <input type="text" name="observacion_retorno"
                                                           class="min-w-[8rem] max-w-[12rem] rounded-lg border border-slate-200 px-2 py-1.5 text-[11px] shadow-sm focus:border-slate-400 focus:outline-none focus:ring-1 focus:ring-slate-200"
                                                           placeholder="Obs. retorno (opc.)">
                                                    <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-slate-900 bg-slate-900 px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-slate-800"
                                                            style="background-color:#0f172a;color:#ffffff;">
                                                        <i class="fas fa-rotate-left text-[9px]"></i> Retorno
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-[11px] text-slate-400">Sin acciones</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-200 bg-slate-50/50 px-4 py-3 sm:px-5">{{ $solicitudes->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 m-4 sm:m-5 p-10 text-center text-slate-600">
                <i class="fas fa-truck-fast text-3xl text-slate-400 mb-3"></i>
                <p class="font-medium text-slate-800">Sin solicitudes</p>
                <p class="mt-1 text-sm">No hay registros con el filtro seleccionado.</p>
            </div>
        @endif
    </article>
</div>
@endsection
