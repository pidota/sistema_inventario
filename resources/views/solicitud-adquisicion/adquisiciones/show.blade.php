@extends('layouts.revisor-bajas')

@section('title', 'Solicitud '.$solicitud->numero)
@section('revisor-brand-title', $portalConfig['titulo'])
@section('revisor-brand-subtitle', 'Detalle de solicitud de producto')
@section('page-heading', $solicitud->numero)

@section('revisor-sidebar-nav')
    @include('ordenes-compra-portal.partials.sidebar-nav', ['portalConfig' => $portalConfig])
@endsection

@section('content')
@php
    $rp = $portalConfig['routePrefix'];
@endphp
<div class="min-w-0 space-y-4 pb-4">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        {{-- Cabecera --}}
        <div class="border-b border-slate-100 bg-slate-900 px-4 py-4 text-white sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <div class="inline-flex items-center rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-emerald-200 ring-1 ring-emerald-400/30">
                        {{ $solicitud->etiquetaEstado() }}
                    </div>
                    <h2 class="mt-2 text-xl font-semibold leading-tight sm:text-2xl">{{ $solicitud->descripcion_producto }}</h2>
                    <p class="mt-1 font-mono text-sm text-slate-300">{{ $solicitud->numero }}</p>
                </div>
                <a href="{{ route($rp.'.solicitud-adquisicion.index') }}"
                   class="inline-flex shrink-0 items-center gap-2 self-start rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    Volver al listado
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 lg:divide-x lg:divide-slate-100">
            {{-- Columna izquierda: foto + MEMO --}}
            <div class="lg:col-span-4 xl:col-span-3">
                @if($solicitud->urlFotoProducto())
                    <section class="border-b border-slate-100 p-4 sm:p-5 lg:border-b-0">
                        <h3 class="mb-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">Foto del producto</h3>
                        <a href="{{ $solicitud->urlFotoProducto() }}" target="_blank" rel="noopener"
                           class="flex justify-center rounded-xl border border-slate-200 bg-slate-50 p-3 transition hover:border-slate-300 hover:bg-slate-100/80"
                           title="Abrir imagen en tamaño completo">
                            <img src="{{ $solicitud->urlFotoProducto() }}" alt="Foto del producto solicitado"
                                 class="h-40 w-full max-w-[12rem] rounded-lg border border-slate-200 bg-white object-contain sm:h-48">
                        </a>
                    </section>
                @else
                    <section class="border-b border-slate-100 p-4 sm:p-5 lg:border-b-0">
                        <div class="flex h-40 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-center text-xs text-slate-500">
                            <div>
                                <i class="fas fa-image mb-2 text-2xl text-slate-300" aria-hidden="true"></i>
                                <p>Sin foto adjunta</p>
                            </div>
                        </div>
                    </section>
                @endif

                @if(! $solicitud->archivo_memo)
                    <section class="border-t border-slate-100 p-4 sm:p-5 lg:border-t-0">
                        <h3 class="mb-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">Archivo MEMO</h3>
                        <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">Sin MEMO adjunto.</p>
                    </section>
                @endif
            </div>

            {{-- Columna derecha: datos --}}
            <div class="lg:col-span-8 xl:col-span-9">
                <section class="border-b border-slate-100 p-4 sm:p-6">
                    <h3 class="mb-4 text-[10px] font-bold uppercase tracking-wider text-slate-500">Datos de la solicitud</h3>
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Cantidad</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->cantidadEtiqueta() }}</dd>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Destino de compra</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->etiquetaDestinoCompra() }}</dd>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Departamento</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->departamento->nombre ?? '—' }}</dd>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Oficina</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->oficina?->etiqueta() ?? '—' }}</dd>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Solicitante</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</dd>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Director que aprobó</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->directorRevisor->name ?? '—' }}</dd>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Orden de compra</dt>
                            <dd class="mt-1 text-sm font-semibold {{ $solicitud->tieneOrdenCompra() ? 'text-emerald-700' : 'text-slate-900' }}">
                                {{ $solicitud->ordenCompra?->numero_orden ?? 'Sin orden aún' }}
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="p-4 sm:p-6 space-y-4">
                    <div>
                        <h3 class="mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Justificación del funcionario</h3>
                        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-relaxed text-slate-800 shadow-sm">
                            {{ $solicitud->justificacion ?: '—' }}
                        </div>
                    </div>

                    @if($solicitud->observaciones_director)
                        <div>
                            <h3 class="mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Observaciones del director</h3>
                            <div class="rounded-xl border border-blue-200 bg-blue-50/50 px-4 py-3 text-sm leading-relaxed text-slate-800">
                                {{ $solicitud->observaciones_director }}
                            </div>
                        </div>
                    @endif
                </section>
            </div>
        </div>

        @if($solicitud->archivo_memo)
            <section class="border-t border-slate-100 p-4 sm:p-6">
                <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <h3 class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Vista previa MEMO</h3>
                    <a href="{{ route($rp.'.solicitud-adquisicion.memo', $solicitud) }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-file-download" aria-hidden="true"></i>
                        Descargar MEMO
                    </a>
                </div>

                @if($solicitud->memoEsPrevisualizable())
                    @if($solicitud->memoEsPdf())
                        @if($solicitud->memoPdfProtegidoConContrasena())
                            <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950">
                                <p class="font-semibold">Este MEMO está protegido con contraseña</p>
                                <p class="mt-1 text-amber-900/90">
                                    El director subió un PDF cifrado. Si conoces la contraseña, ingrésala en el visor de abajo.
                                    Si no la tienes, pídele al director que vuelva a subir el MEMO <strong>sin contraseña</strong> o descárgalo y ábrelo con un lector PDF.
                                </p>
                            </div>
                        @endif
                        <iframe src="{{ route($rp.'.solicitud-adquisicion.memo.ver', $solicitud) }}"
                                title="Vista previa del MEMO"
                                class="h-[32rem] w-full rounded-xl border border-slate-200 bg-slate-50 sm:h-[40rem]"></iframe>
                    @else
                        <div class="flex justify-center rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <img src="{{ route($rp.'.solicitud-adquisicion.memo.ver', $solicitud) }}"
                                 alt="Vista previa del MEMO"
                                 class="max-h-[32rem] w-full rounded-lg object-contain sm:max-h-[40rem]">
                        </div>
                    @endif
                @else
                    <div class="flex flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-6 py-10 text-center">
                        <i class="fas fa-file-word text-4xl text-slate-300" aria-hidden="true"></i>
                        <p class="max-w-md text-sm text-slate-600">
                            Este MEMO es un documento Word y no puede mostrarse en el navegador. Descárgalo para revisarlo.
                        </p>
                        <a href="{{ route($rp.'.solicitud-adquisicion.memo', $solicitud) }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                            <i class="fas fa-file-download" aria-hidden="true"></i>
                            Descargar MEMO
                        </a>
                    </div>
                @endif
            </section>
        @endif
    </div>
</div>
@endsection
