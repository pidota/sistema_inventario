{{-- Modal ver firmas (reutilizable en pendientes e historial) — flujo Finanzas → Control interno → inventario --}}
<div id="firmasModal{{ $solicitud->id }}" class="fixed inset-0 bg-slate-900/50 overflow-y-auto h-full w-full z-[10050] hidden items-start sm:items-center justify-center p-3 sm:p-4">
    <div class="relative mx-auto w-full max-w-4xl rounded-2xl border border-slate-200 bg-white shadow-2xl ring-1 ring-slate-100 flex flex-col max-h-[min(92vh,820px)] my-2 sm:my-0" onclick="event.stopPropagation()">
        <div class="bg-slate-900 text-white px-3 py-2.5 sm:px-4 rounded-t-2xl flex-shrink-0 flex items-center justify-between gap-2">
            <h3 class="text-sm sm:text-base font-semibold flex items-center gap-2 min-w-0">
                <i class="fas fa-signature shrink-0"></i>
                <span class="truncate">Circuito de la solicitud</span>
            </h3>
            <button type="button" onclick="closeFirmasModal({{ $solicitud->id }})" class="shrink-0 p-1.5 rounded-lg text-white/90 hover:bg-white/15" aria-label="Cerrar">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="px-3 py-2 sm:px-4 sm:py-3 overflow-y-auto flex-1 min-h-0 space-y-2">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2 text-[11px] sm:text-xs">
                <div class="min-w-0">
                    <p class="text-slate-500 font-semibold uppercase tracking-wide">Producto</p>
                    <p class="text-slate-900 font-medium leading-snug truncate" title="{{ $solicitud->producto->nombre }}">{{ $solicitud->producto->nombre }}</p>
                </div>
                <div class="min-w-0">
                    <p class="text-slate-500 font-semibold uppercase tracking-wide">Solicitante</p>
                    <p class="text-slate-900 font-medium leading-snug truncate" title="{{ $solicitud->usuarioSolicitante->name ?? '' }}">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</p>
                </div>
                <div class="min-w-0">
                    <p class="text-slate-500 font-semibold uppercase tracking-wide">Fecha</p>
                    <p class="text-slate-900 font-medium tabular-nums">{{ $solicitud->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white px-2.5 py-2">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Motivo</p>
                <p class="text-xs text-slate-800 leading-snug line-clamp-3 mt-0.5" title="{{ e($solicitud->motivo_solicitud) }}">{{ $solicitud->motivo_solicitud }}</p>
            </div>

            @if(filled($solicitud->adjunto_informe))
                <div class="rounded-lg border border-slate-200 bg-white px-2.5 py-2">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Adjunto técnico</p>
                    <a href="{{ asset('storage/adjuntos_baja/' . $solicitud->adjunto_informe) }}"
                       target="_blank" rel="noopener"
                       class="mt-1 inline-flex items-center gap-2 text-xs font-semibold text-slate-700 hover:text-slate-900">
                        <i class="fas fa-file-arrow-down text-slate-500"></i>
                        Ver archivo
                    </a>
                    <p class="text-[11px] text-slate-500 mt-1 break-all">{{ $solicitud->adjunto_informe }}</p>
                </div>
            @endif

            @if(filled($solicitud->observaciones_finanzas) || $solicitud->finanzasRevisor)
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-700">Obs. Dirección de Finanzas</p>
                    <p class="text-xs text-slate-800 max-h-14 overflow-y-auto leading-snug mt-0.5 whitespace-pre-wrap">{{ filled($solicitud->observaciones_finanzas) ? $solicitud->observaciones_finanzas : '—' }}</p>
                    @if($solicitud->finanzasRevisor)
                        <p class="text-[10px] text-slate-500 mt-1 truncate">
                            {{ $solicitud->finanzasRevisor->name }}
                            @if($solicitud->fecha_revision_finanzas)
                                · {{ \Carbon\Carbon::parse($solicitud->fecha_revision_finanzas)->format('d/m/Y') }}
                            @endif
                        </p>
                    @endif
                </div>
            @endif

            @if(filled($solicitud->observaciones_control_interno) || $solicitud->controlInternoRevisor)
                <div class="rounded-lg border border-amber-200 bg-amber-50/80 px-2.5 py-2">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-amber-900">Obs. Control interno</p>
                    <p class="text-xs text-amber-950/90 max-h-14 overflow-y-auto leading-snug mt-0.5 whitespace-pre-wrap">{{ filled($solicitud->observaciones_control_interno) ? $solicitud->observaciones_control_interno : '—' }}</p>
                    @if($solicitud->controlInternoRevisor)
                        <p class="text-[10px] text-amber-900/80 mt-1 truncate">
                            {{ $solicitud->controlInternoRevisor->name }}
                            @if($solicitud->fecha_revision_control_interno)
                                · {{ \Carbon\Carbon::parse($solicitud->fecha_revision_control_interno)->format('d/m/Y') }}
                            @endif
                        </p>
                    @endif
                </div>
            @endif

            @if(filled($solicitud->observaciones_director) || $solicitud->director_revisor_id)
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-600">Obs. dirección departamental (histórico)</p>
                    <p class="text-xs text-slate-800 max-h-14 overflow-y-auto leading-snug mt-0.5 whitespace-pre-wrap">{{ filled($solicitud->observaciones_director) ? $solicitud->observaciones_director : '—' }}</p>
                    @if($solicitud->directorRevisor)
                        <p class="text-[10px] text-slate-500 mt-1 truncate">
                            {{ $solicitud->directorRevisor->name }}
                            @if($solicitud->fecha_revision_director)
                                · {{ \Carbon\Carbon::parse($solicitud->fecha_revision_director)->format('d/m/Y') }}
                            @endif
                        </p>
                    @endif
                </div>
            @endif

            @if($solicitud->observaciones_encargado)
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2">
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-700">Obs. inventario (registro operativo)</p>
                    <p class="text-xs text-slate-800 max-h-14 overflow-y-auto leading-snug mt-0.5 whitespace-pre-wrap">{{ $solicitud->observaciones_encargado }}</p>
                    @if($solicitud->encargadoRevisor)
                        <p class="text-[10px] text-slate-500 mt-1 truncate">
                            {{ $solicitud->encargadoRevisor->name }}
                            @if($solicitud->fecha_revision)
                                · {{ \Carbon\Carbon::parse($solicitud->fecha_revision)->format('d/m/Y') }}
                            @endif
                        </p>
                    @endif
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-2 flex flex-col min-h-0">
                    <p class="text-[10px] font-bold uppercase text-slate-700 tracking-wide mb-1">Solicitante</p>
                    @if($solicitud->firma_solicitante)
                        <div class="flex flex-1 items-center justify-center rounded border border-slate-200 bg-white p-1 min-h-[5.5rem]">
                            <img src="{{ asset('storage/firmas/' . $solicitud->firma_solicitante) }}"
                                 alt="Firma solicitante"
                                 class="max-h-20 w-full object-contain">
                        </div>
                        <p class="text-[11px] text-slate-700 font-medium truncate mt-1" title="{{ $solicitud->usuarioSolicitante->name ?? '' }}">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</p>
                    @else
                        <p class="text-[11px] text-amber-800 py-3 text-center">Sin firma</p>
                    @endif
                </div>

                <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-2 flex flex-col min-h-0">
                    <p class="text-[10px] font-bold uppercase text-slate-700 tracking-wide mb-1">Finanzas</p>
                    @if($solicitud->firma_finanzas)
                        <div class="flex flex-1 items-center justify-center rounded border border-slate-200 bg-white p-1 min-h-[5.5rem]">
                            <img src="{{ asset('storage/firmas/' . $solicitud->firma_finanzas) }}"
                                 alt="Firma Finanzas"
                                 class="max-h-20 w-full object-contain">
                        </div>
                        <p class="text-[11px] text-slate-700 font-medium truncate mt-1" title="{{ $solicitud->finanzasRevisor->name ?? '' }}">{{ $solicitud->finanzasRevisor->name ?? '—' }}</p>
                        @if($solicitud->fecha_revision_finanzas)
                            <p class="text-[10px] text-slate-500 tabular-nums">{{ \Carbon\Carbon::parse($solicitud->fecha_revision_finanzas)->format('d/m/Y') }}</p>
                        @endif
                    @else
                        <p class="text-[11px] text-slate-600 py-3 text-center leading-snug">
                            @if($solicitud->estado === 'pendiente' && ($solicitud->etapa_actual ?? '') === 'finanzas')
                                Pendiente en Finanzas
                            @else
                                Sin registro en esta etapa
                            @endif
                        </p>
                    @endif
                </div>

                <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-2 flex flex-col min-h-0">
                    <p class="text-[10px] font-bold uppercase text-slate-700 tracking-wide mb-1">Control interno</p>
                    @if($solicitud->firma_control_interno)
                        <div class="flex flex-1 items-center justify-center rounded border border-slate-200 bg-white p-1 min-h-[5.5rem]">
                            <img src="{{ asset('storage/firmas/' . $solicitud->firma_control_interno) }}"
                                 alt="Firma Control interno"
                                 class="max-h-20 w-full object-contain">
                        </div>
                        <p class="text-[11px] text-slate-700 font-medium truncate mt-1" title="{{ $solicitud->controlInternoRevisor->name ?? '' }}">{{ $solicitud->controlInternoRevisor->name ?? '—' }}</p>
                        @if($solicitud->fecha_revision_control_interno)
                            <p class="text-[10px] text-slate-500 tabular-nums">{{ \Carbon\Carbon::parse($solicitud->fecha_revision_control_interno)->format('d/m/Y') }}</p>
                        @endif
                    @else
                        <p class="text-[11px] text-slate-600 py-3 text-center leading-snug">
                            @if($solicitud->estado === 'pendiente' && ($solicitud->etapa_actual ?? '') === 'control_interno')
                                Pendiente Control interno
                            @else
                                Sin firma en esta etapa
                            @endif
                        </p>
                    @endif
                </div>
            </div>

            @if($solicitud->firma_director || filled($solicitud->fecha_revision_director))
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-2">
                    <p class="text-[10px] font-bold uppercase text-slate-600 tracking-wide mb-1">Firma dirección departamental (histórico)</p>
                    @if($solicitud->firma_director)
                        <div class="flex justify-center rounded border border-slate-200 bg-white p-2 max-h-28 mx-auto">
                            <img src="{{ asset('storage/firmas/' . $solicitud->firma_director) }}" alt="Firma director histórico" class="max-h-24 object-contain">
                        </div>
                        <p class="text-[11px] text-slate-700 font-medium truncate mt-1">{{ $solicitud->directorRevisor->name ?? '—' }}</p>
                    @elseif($solicitud->fecha_revision_director)
                        <p class="text-xs text-slate-700">Hay fecha de revisión departamental pero no firma cargada para esa etapa anterior.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="border-t border-slate-100 bg-slate-50 px-4 py-3 rounded-b-2xl flex justify-end flex-shrink-0">
            <button type="button" onclick="closeFirmasModal({{ $solicitud->id }})"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                <i class="fas fa-times text-[11px]"></i>Cerrar
            </button>
        </div>
    </div>
</div>
