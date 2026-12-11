@extends('layouts.director')

@section('title', 'Solicitudes de producto')

@section('content')
@php $total = $solicitudes->count(); @endphp
<div class="min-w-0 space-y-4 pb-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:px-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                        <i class="fas fa-clipboard-list mr-1.5 text-slate-500 text-[10px]"></i>
                        Revisión departamental
                    </div>
                    <h1 class="mt-2 text-xl font-semibold text-slate-900">Solicitudes de producto del departamento</h1>
                    <p class="mt-1 text-sm text-slate-600">{{ $total }} pendiente{{ $total === 1 ? '' : 's' }} de revisión</p>
                </div>
                <a href="{{ route('director.solicitud-adquisicion.historial') }}"
                   class="inline-flex shrink-0 items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-clock-rotate-left text-[10px]"></i>
                    Historial
                </a>
            </div>
        </div>

        <div class="border-b border-indigo-100 bg-indigo-50/70 px-4 py-3 sm:px-5">
            <div class="flex gap-3">
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700">
                    <i class="fas fa-circle-info text-sm"></i>
                </span>
                <div class="min-w-0 text-sm text-slate-700 leading-relaxed">
                    <p class="font-medium text-slate-900">¿Qué verás en esta página?</p>
                    <p class="mt-1">
                        Aquí aparecen las solicitudes de producto que los <strong>funcionarios de tu departamento</strong>
                        @if($director->departamento)
                            (<span class="font-medium">{{ $director->departamento->nombre }}</span>)
                        @endif
                        envían cuando necesitan adquirir un bien. Debes <strong>aprobar</strong> la solicitud adjuntando el MEMO para derivarla a Adquisiciones, o <strong>rechazarla</strong> indicando el motivo al solicitante.
                    </p>
                </div>
            </div>
        </div>

        @if($solicitudes->isEmpty())
            <div class="px-6 py-16 text-center text-slate-500">
                <i class="fas fa-inbox text-3xl text-slate-300"></i>
                <p class="mt-3 font-medium text-slate-800">Sin solicitudes pendientes</p>
                <p class="mt-2 max-w-md mx-auto text-sm text-slate-600">
                    Cuando un funcionario de tu departamento solicite un producto, la verás aquí para aprobarla o rechazarla.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-2.5 text-left">N° / Producto</th>
                            <th class="px-4 py-2.5 text-left">Solicitante</th>
                            <th class="px-4 py-2.5 text-left">Oficina</th>
                            <th class="px-4 py-2.5 text-left">Justificación</th>
                            <th class="px-4 py-2.5 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($solicitudes as $solicitud)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-start gap-3">
                                        @if($solicitud->urlFotoProducto())
                                            <a href="{{ $solicitud->urlFotoProducto() }}" target="_blank" rel="noopener" class="shrink-0">
                                                <img src="{{ $solicitud->urlFotoProducto() }}" alt="Foto producto"
                                                     class="h-14 w-14 rounded-lg border border-slate-200 object-cover bg-slate-100">
                                            </a>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-mono text-xs text-slate-500">{{ $solicitud->numero }}</div>
                                            <div class="font-semibold text-slate-900">{{ $solicitud->descripcion_producto }}</div>
                                            <div class="text-xs text-slate-500">{{ $solicitud->cantidadEtiqueta() }} · {{ $solicitud->etiquetaDestinoCompra() }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <div class="font-medium text-slate-900">{{ $solicitud->usuarioSolicitante->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $solicitud->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="px-4 py-3 align-top text-xs text-slate-700">
                                    {{ $solicitud->oficina?->etiqueta() ?? '—' }}
                                </td>
                                <td class="px-4 py-3 align-top text-xs text-slate-700 max-w-xs">
                                    <p class="line-clamp-3">{{ $solicitud->justificacion }}</p>
                                </td>
                                <td class="px-4 py-3 align-middle text-center">
                                    <div class="inline-flex flex-wrap justify-center gap-1.5">
                                        <button type="button" onclick="openDirAprobar({{ $solicitud->id }})"
                                                class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                            <i class="fas fa-check mr-1"></i> Aprobar
                                        </button>
                                        <button type="button" onclick="openDirRechazar({{ $solicitud->id }})"
                                                class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                                            <i class="fas fa-times mr-1"></i> Rechazar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@foreach($solicitudes as $solicitud)
    <div id="dirAprobar{{ $solicitud->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm" onclick="closeDirAprobar({{ $solicitud->id }})">
        <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route('director.solicitud-adquisicion.aprobar', $solicitud->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="flex items-center justify-between gap-3 bg-slate-900 px-4 py-3 text-white">
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold sm:text-base">Aprobar y enviar a {{ $solicitud->etiquetaDestinoCompra() }}</h3>
                        <p class="text-[11px] text-slate-300">Adjunta el MEMO para autorizar el trámite.</p>
                    </div>
                    <button type="button" onclick="closeDirAprobar({{ $solicitud->id }})"
                            class="shrink-0 rounded-lg p-1 text-slate-300 hover:bg-slate-800 hover:text-white"
                            aria-label="Cerrar">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="max-h-[min(70vh,32rem)] overflow-y-auto divide-y divide-slate-200">
                    <section class="px-4 py-3">
                        <h4 class="mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Resumen de la solicitud</h4>
                        <div class="flex gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3">
                            @if($solicitud->urlFotoProducto())
                                <a href="{{ $solicitud->urlFotoProducto() }}" target="_blank" rel="noopener" class="shrink-0" title="Ver foto">
                                    <img src="{{ $solicitud->urlFotoProducto() }}" alt="Foto producto"
                                         class="h-16 w-16 rounded-lg border border-slate-200 bg-white object-cover">
                                </a>
                            @endif
                            <dl class="min-w-0 flex-1 grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs">
                                <div class="col-span-2">
                                    <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Producto</dt>
                                    <dd class="font-semibold text-slate-900">{{ $solicitud->descripcion_producto }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">N°</dt>
                                    <dd class="font-mono font-semibold text-slate-800">{{ $solicitud->numero }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Cantidad</dt>
                                    <dd class="font-semibold text-slate-800">{{ $solicitud->cantidadEtiqueta() }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Solicitante</dt>
                                    <dd class="truncate text-slate-700">{{ $solicitud->usuarioSolicitante->name }}</dd>
                                </div>
                                <div>
                                    <dt class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Oficina</dt>
                                    <dd class="truncate text-slate-700">{{ $solicitud->oficina?->etiqueta() ?? '—' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </section>

                    <section class="bg-emerald-50/40 px-4 py-3">
                        <label class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-emerald-800">
                            Archivo MEMO <span class="text-rose-600">*</span>
                        </label>
                        <input type="file" name="archivo_memo" required accept=".pdf,.doc,.docx,.png,.jpg,.jpeg"
                               class="block w-full rounded-lg border border-emerald-200 bg-white text-xs text-slate-700 file:mr-2 file:rounded-md file:border-0 file:bg-slate-900 file:px-2.5 file:py-1.5 file:text-[11px] file:font-semibold file:text-white hover:file:bg-slate-800">
                        <p class="mt-1 text-[10px] text-slate-500">PDF, Word o imagen. Máx. 10 MB. Si es PDF, no debe tener contraseña.</p>
                    </section>

                    <section class="px-4 py-3">
                        <label for="obs-dir-{{ $solicitud->id }}" class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-slate-500">
                            Observaciones (opcional)
                        </label>
                        <textarea id="obs-dir-{{ $solicitud->id }}" name="observaciones_director" rows="2" maxlength="1000"
                                  placeholder="Comentarios para Adquisiciones…"
                                  class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200"></textarea>
                    </section>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-200 bg-slate-50 px-4 py-3">
                    <button type="button" onclick="closeDirAprobar({{ $solicitud->id }})"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                        <i class="fas fa-check mr-1"></i> Confirmar envío
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="dirRechazar{{ $solicitud->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm" onclick="closeDirRechazar({{ $solicitud->id }})">
        <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route('director.solicitud-adquisicion.rechazar', $solicitud->id) }}">
                @csrf
                <div class="flex items-start justify-between gap-3 bg-rose-700 px-5 py-4 text-white">
                    <div class="min-w-0">
                        <h3 class="font-semibold">Rechazar solicitud</h3>
                        <p class="mt-0.5 text-xs text-rose-100">Indica el motivo para notificar al solicitante.</p>
                    </div>
                    <button type="button" onclick="closeDirRechazar({{ $solicitud->id }})"
                            class="shrink-0 rounded-lg p-1.5 text-rose-100 hover:bg-rose-800 hover:text-white"
                            aria-label="Cerrar">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="divide-y divide-slate-200">
                    <section class="px-5 py-4">
                        <h4 class="mb-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">Solicitud</h4>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                            <span class="font-mono text-xs text-slate-500">{{ $solicitud->numero }}</span>
                            <p class="mt-1 font-semibold text-slate-900">{{ $solicitud->descripcion_producto }}</p>
                            <p class="mt-1 text-xs text-slate-600">{{ $solicitud->usuarioSolicitante->name }}</p>
                        </div>
                    </section>

                    <section class="bg-rose-50/40 px-5 py-4">
                        <h4 class="mb-3 text-[11px] font-bold uppercase tracking-wider text-rose-800">Motivo del rechazo</h4>
                        <div class="rounded-xl border border-rose-200 bg-white p-4">
                            <label class="mb-2 block text-xs font-semibold text-slate-700">
                                Motivo <span class="text-rose-600">*</span>
                            </label>
                            <textarea name="observaciones_director" rows="4" required maxlength="1000"
                                      placeholder="Explica por qué no se autoriza esta solicitud…"
                                      class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-200"></textarea>
                        </div>
                    </section>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-200 bg-slate-50 px-5 py-4">
                    <button type="button" onclick="closeDirRechazar({{ $solicitud->id }})"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                        <i class="fas fa-times mr-1"></i> Rechazar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection

@section('scripts')
<script>
function openDirAprobar(id) {
    const el = document.getElementById('dirAprobar' + id);
    if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
}
function closeDirAprobar(id) {
    const el = document.getElementById('dirAprobar' + id);
    if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
}
function openDirRechazar(id) {
    const el = document.getElementById('dirRechazar' + id);
    if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
}
function closeDirRechazar(id) {
    const el = document.getElementById('dirRechazar' + id);
    if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
}
</script>
@endsection
