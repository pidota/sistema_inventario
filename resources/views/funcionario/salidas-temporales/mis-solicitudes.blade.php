@extends('layouts.funcionario')

@section('title', 'Mis salidas temporales')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-sky-50 text-[10px] font-semibold text-sky-800 uppercase tracking-wide ring-1 ring-sky-200">
                    <i class="fas fa-truck-fast mr-1.5 text-[10px]"></i>
                    Salida temporal
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Mis salidas temporales</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">Seguimiento de solicitudes de bienes fuera de dependencias.</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('funcionario.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('funcionario.salidas-temporales.solicitar') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800"
                   style="background-color:#0f172a;color:#ffffff;">
                    <i class="fas fa-plus text-[10px]"></i>
                    Nueva solicitud
                </a>
            </div>
        </div>
    </div>

    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex min-w-0 items-center gap-3">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                    <i class="fas fa-list text-sm"></i>
                </span>
                <div>
                    <h2 class="text-sm sm:text-base font-semibold text-slate-900">Historial de solicitudes</h2>
                    <p class="text-xs text-slate-500">Estado y periodo de cada salida registrada</p>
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
                        <table class="min-w-[720px] w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th class="px-3 py-2.5 text-left min-w-[9rem]">Bien</th>
                                    <th class="px-3 py-2.5 text-left min-w-[6rem]">Oficina</th>
                                    <th class="px-3 py-2.5 text-left min-w-[7rem]">Lugar</th>
                                    <th class="px-3 py-2.5 text-left min-w-[8rem]">Periodo</th>
                                    <th class="px-3 py-2.5 text-center min-w-[5rem]">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($solicitudes as $s)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="px-3 py-2.5 align-top">
                                            <p class="font-semibold text-slate-900 text-xs">{{ $s->producto->nombre ?? 'Bien' }}</p>
                                        </td>
                                        <td class="px-3 py-2.5 align-top">
                                            <span class="inline-flex rounded-md bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-800">
                                                {{ $s->oficinaOrigen->nombre ?? '—' }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2.5 align-top text-xs text-slate-800">{{ $s->lugar_destino }}</td>
                                        <td class="px-3 py-2.5 align-top text-xs text-slate-700 tabular-nums whitespace-nowrap">
                                            {{ $s->fecha_salida_desde?->format('d/m/Y') }} — {{ $s->fecha_salida_hasta?->format('d/m/Y') }}
                                        </td>
                                        <td class="px-3 py-2.5 text-center align-top">
                                            @include('salidas-temporales._estado-badge', ['estado' => $s->estado])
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
                <p class="font-medium text-slate-800">Sin solicitudes registradas</p>
                <p class="mt-1 text-sm">Aún no has solicitado salidas temporales de bienes.</p>
                <a href="{{ route('funcionario.salidas-temporales.solicitar') }}"
                   class="mt-4 inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800"
                   style="background-color:#0f172a;color:#ffffff;">
                    <i class="fas fa-plus text-[10px]"></i>
                    Crear solicitud
                </a>
            </div>
        @endif
    </article>
</div>
@endsection
