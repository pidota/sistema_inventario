@extends('layouts.inventario')

@section('title', 'Solicitud '.$solicitud->numero)
@section('page-title', $solicitud->numero)
@section('page-description', 'Detalle de solicitud de producto para registro en inventario')

@section('content')
<div class="min-w-0 space-y-4 pb-4">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-100 bg-slate-900 px-4 py-4 text-white sm:px-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <div class="inline-flex items-center rounded-full bg-white/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white ring-1 ring-white/20">
                        {{ $solicitud->etiquetaEstado() }}
                    </div>
                    <h2 class="mt-2 text-xl font-semibold leading-tight sm:text-2xl">{{ $solicitud->descripcion_producto }}</h2>
                    <p class="mt-1 font-mono text-sm text-slate-300">{{ $solicitud->numero }}</p>
                </div>
                <a href="{{ route('inventario.solicitud-adquisicion.index') }}"
                   class="inline-flex shrink-0 items-center gap-2 self-start rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    Volver
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 lg:divide-x lg:divide-slate-100">
            <div class="lg:col-span-4 xl:col-span-3 p-4 sm:p-5">
                @if($solicitud->urlFotoProducto())
                    <h3 class="mb-3 text-[10px] font-bold uppercase tracking-wider text-slate-500">Foto del producto</h3>
                    <a href="{{ $solicitud->urlFotoProducto() }}" target="_blank" rel="noopener"
                       class="flex justify-center rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <img src="{{ $solicitud->urlFotoProducto() }}" alt="Foto"
                             class="h-40 w-full max-w-[12rem] rounded-lg object-contain bg-white">
                    </a>
                @else
                    <div class="flex h-40 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-xs text-slate-500">
                        Sin foto adjunta
                    </div>
                @endif
            </div>

            <div class="lg:col-span-8 xl:col-span-9 p-4 sm:p-6 space-y-5">
                <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Cantidad</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->cantidadEtiqueta() }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Destino de compra</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->etiquetaDestinoCompra() }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Orden de compra</dt>
                        <dd class="mt-1 text-sm font-semibold {{ $solicitud->tieneOrdenCompra() ? 'text-emerald-700' : 'text-slate-900' }}">
                            {{ $solicitud->ordenCompra?->numero_orden ?? 'Sin orden aún' }}
                        </dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Solicitante</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Oficina destino</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->oficina?->nombre ?? '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Departamento</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->departamento->nombre ?? '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Recibido por</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $solicitud->recibidoPor->name ?? '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Fecha recepción</dt>
                        <dd class="mt-1 text-sm font-semibold tabular-nums text-slate-900">{{ $solicitud->fecha_recepcion_usuario?->format('d/m/Y H:i') ?? '—' }}</dd>
                    </div>
                </dl>

                <div>
                    <h3 class="mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Justificación</h3>
                    <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800">
                        {{ $solicitud->justificacion ?: '—' }}
                    </div>
                </div>

                @if($solicitud->observaciones_director)
                    <div>
                        <h3 class="mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Observaciones del director</h3>
                        <div class="rounded-xl border border-blue-200 bg-blue-50/50 px-4 py-3 text-sm text-slate-800">
                            {{ $solicitud->observaciones_director }}
                        </div>
                    </div>
                @endif

                @if($solicitud->estado === 'recibida')
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/60 p-4 space-y-3">
                        <p class="text-sm text-emerald-900">
                            El usuario confirmó la recepción. Registra el producto en inventario y luego marca esta solicitud como ingresada.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('inventario.productos.create') }}"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                                <i class="fas fa-plus text-[10px]"></i>
                                Ir a registrar producto
                            </a>
                        </div>
                        <form method="POST" action="{{ route('inventario.solicitud-adquisicion.ingresada', $solicitud) }}" class="space-y-2">
                            @csrf
                            <label for="observaciones_inventario" class="block text-[11px] font-semibold uppercase tracking-wide text-slate-600">
                                Nota interna (opcional)
                            </label>
                            <textarea id="observaciones_inventario" name="observaciones_inventario" rows="2"
                                      class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"
                                      placeholder="Ej. Ingresado como bien patrimonial #1851">{{ old('observaciones_inventario') }}</textarea>
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700"
                                    onclick="return confirm('¿Confirmas que ya registraste este producto en el inventario?')">
                                <i class="fas fa-check text-[10px]"></i>
                                Marcar como ingresada
                            </button>
                        </form>
                    </div>
                @elseif($solicitud->estado === 'en_adquisiciones')
                    <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
                        Todavía está en Adquisiciones. Cuando el solicitante marque <strong>Recibido</strong>, aparecerá aquí como pendiente de ingreso.
                    </div>
                @elseif($solicitud->estado === 'ingresada')
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        Ingresada por {{ $solicitud->ingresadoPor->name ?? '—' }}
                        el {{ $solicitud->fecha_ingreso_inventario?->format('d/m/Y H:i') ?? '—' }}.
                        @if($solicitud->observaciones_inventario)
                            <p class="mt-2 text-slate-600">{{ $solicitud->observaciones_inventario }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
