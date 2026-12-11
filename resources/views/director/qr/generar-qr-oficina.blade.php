@extends('layouts.director')

@section('title', 'Generar QR de oficina')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-qrcode mr-1.5 text-slate-500 text-[10px]"></i>
                    Códigos QR
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">QR de oficinas</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-2xl leading-snug">
                    Genera y administra códigos QR para las oficinas donde eres encargado.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('director.productos.productos-oficina') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-building text-[10px]"></i>
                    Productos oficina
                </a>
            </div>
        </div>
    </div>

    @if($oficinasEncargadas->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-10 text-center text-slate-600">
            <i class="fas fa-building text-3xl text-slate-400 mb-3"></i>
            <p class="font-medium text-slate-800">Sin oficinas a tu cargo</p>
            <p class="mt-1 text-sm">No hay oficinas vinculadas como encargado para generar códigos QR.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            @foreach($oficinasEncargadas as $oficina)
                @php
                    $qrActivo = $oficina->qrActivo;
                @endphp
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                    <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                                    <i class="fas fa-building text-sm"></i>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="text-sm sm:text-base font-semibold text-slate-900 truncate">{{ $oficina->nombre }}</h2>
                                    <p class="text-xs text-slate-500 truncate">{{ $oficina->departamento->nombre ?? 'Sin departamento' }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200 tabular-nums shrink-0">
                                {{ $oficina->users->count() }} funcionarios
                            </span>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        @if($qrActivo)
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 mb-4">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                        <i class="fas fa-check-circle text-sm"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-emerald-900">QR generado</p>
                                        <p class="text-[10px] text-emerald-700">Código activo para esta oficina</p>
                                    </div>
                                </div>

                                <div class="flex justify-center mb-3">
                                    <div class="rounded-xl border border-slate-200 bg-white p-2 shadow-sm">
                                        <img src="{{ $qrActivo->imagen_qr_url }}"
                                             alt="QR {{ $oficina->nombre }}"
                                             class="h-auto w-32 sm:w-36 rounded-lg border border-slate-100">
                                    </div>
                                </div>

                                <div class="rounded-lg border border-slate-200 bg-white p-2.5 mb-3">
                                    <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500 text-center mb-1">
                                        <i class="fas fa-link text-[9px] mr-1"></i>URL pública
                                    </p>
                                    <code class="block rounded-md bg-slate-50 px-2 py-1.5 text-[11px] text-slate-800 break-all text-center leading-snug">{{ $qrActivo->url_publica }}</code>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <div class="rounded-lg border border-slate-200 bg-white px-2 py-2 text-center">
                                        <p class="text-[10px] text-slate-500">Generado</p>
                                        <p class="text-xs font-semibold text-slate-900 tabular-nums">{{ $qrActivo->fecha_generacion->format('d/m/Y H:i') }}</p>
                                    </div>
                                    <div class="rounded-lg border border-slate-200 bg-white px-2 py-2 text-center">
                                        <p class="text-[10px] text-slate-500">Accesos</p>
                                        <p class="text-xs font-semibold text-slate-900 tabular-nums">{{ $qrActivo->veces_accedido }} veces</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-2">
                                <form action="{{ route('director.qr.procesar-generar-qr-oficina') }}" method="POST" class="flex-1 min-w-0">
                                    @csrf
                                    <input type="hidden" name="oficina_id" value="{{ $oficina->id }}">
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 group">
                                        <i class="fas fa-sync-alt text-[10px] group-hover:rotate-180 transition-transform duration-300"></i>
                                        Regenerar QR
                                    </button>
                                </form>
                                <a href="{{ route('director.qr.imprimir-oficina', $oficina->id) }}"
                                   class="flex-1 min-w-0 inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 no-underline"
                                   style="background-color:#0f172a;color:#ffffff;">
                                    <i class="fas fa-print text-[10px]"></i>
                                    Imprimir
                                </a>
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/80 p-6 sm:p-8 text-center">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 mb-3">
                                    <i class="fas fa-qrcode text-xl"></i>
                                </span>
                                <p class="text-sm font-semibold text-slate-800">Sin QR</p>
                                <p class="mt-1 text-xs text-slate-500">Aún no hay código QR para esta oficina.</p>
                                <form action="{{ route('director.qr.procesar-generar-qr-oficina') }}" method="POST" class="mt-4">
                                    @csrf
                                    <input type="hidden" name="oficina_id" value="{{ $oficina->id }}">
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800"
                                            style="background-color:#0f172a;color:#ffffff;">
                                        <i class="fas fa-qrcode text-[10px]"></i>
                                        Generar QR
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
