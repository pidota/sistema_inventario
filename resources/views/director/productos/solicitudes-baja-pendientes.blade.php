@extends('layouts.director')

@section('title', 'Aprobación de Bajas')

@section('content')
<div class="space-y-3 py-1 sm:py-2 min-w-0">
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="border-b border-slate-100 px-4 py-3 bg-gradient-to-r from-teal-50 to-emerald-50">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center min-w-0">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-clipboard-check text-indigo-600 text-sm sm:text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <h5 class="text-base sm:text-lg font-bold text-slate-900">Solicitudes pendientes de administración</h5>
                        <p class="text-slate-600 text-xs sm:text-sm truncate">Revisa y firma antes del encargado de inventario</p>
                    </div>
                </div>
                <div class="bg-teal-700 px-2.5 py-1.5 rounded-lg shrink-0">
                    <span class="text-xs sm:text-sm font-semibold text-white">{{ $solicitudes->count() }} pendientes</span>
                </div>
            </div>
        </div>

        @if($solicitudes->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-3 py-2.5 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">Producto</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">Oficina</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">Solicitante</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">Fecha</th>
                            <th class="px-3 py-2.5 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">Motivo</th>
                            <th class="px-3 py-2.5 text-center text-xs font-bold text-slate-600 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @foreach($solicitudes as $solicitud)
                        <tr class="hover:bg-teal-50/40 transition-colors">
                            <td class="px-3 py-2.5">
                                <div class="font-bold text-gray-900 text-sm">{{ $solicitud->producto->nombre }}</div>
                                <div class="text-xs text-gray-500">{{ $solicitud->producto->categoria->nombre ?? 'Sin categoría' }}</div>
                            </td>
                            <td class="px-3 py-2.5 text-sm text-gray-700">
                                {{ $solicitud->oficina->nombre ?? 'Sin oficina' }}
                            </td>
                            <td class="px-3 py-2.5 text-sm text-gray-700">
                                {{ $solicitud->usuarioSolicitante->name ?? 'Sin usuario' }}
                            </td>
                            <td class="px-3 py-2.5 text-sm text-gray-700">
                                {{ $solicitud->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-3 py-2.5 text-sm text-gray-700 max-w-xs truncate" title="{{ $solicitud->motivo_solicitud }}">
                                {{ $solicitud->motivo_solicitud }}
                            </td>
                            <td class="px-3 py-2.5 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm"
                                            onclick="openAprobarModal({{ $solicitud->id }})">
                                        <i class="fas fa-check mr-1"></i>Aprobar
                                    </button>
                                    <button type="button"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-sm"
                                            onclick="openRechazarModal({{ $solicitud->id }})">
                                        <i class="fas fa-times mr-1"></i>Rechazar
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 px-3">
                <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                <p class="text-sm text-gray-600">No hay solicitudes pendientes para aprobación de dirección.</p>
            </div>
        @endif
    </div>
</div>

@foreach($solicitudes as $solicitud)
    <div id="aprobarModal{{ $solicitud->id }}" class="fixed inset-0 z-[10050] hidden items-center justify-center bg-slate-900/60 p-4">
        <div class="mx-auto w-full max-w-lg rounded-xl bg-white border border-slate-200 shadow-lg">
            <form method="POST" action="{{ route('director.solicitudes-baja.aprobar', $solicitud->id) }}">
                @csrf
                <div class="px-4 py-3 border-b border-slate-200">
                    <h3 class="text-sm font-semibold text-slate-900">Aprobar solicitud</h3>
                    <p class="text-xs text-slate-500 mt-1">Se enviará al encargado de inventario para aprobación final.</p>
                </div>
                <div class="p-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Observaciones (opcional)</label>
                    <textarea name="observaciones_director" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="px-4 py-3 border-t border-slate-200 flex justify-end gap-2">
                    <button type="button" onclick="closeAprobarModal({{ $solicitud->id }})" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-slate-700">Cancelar</button>
                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white">Confirmar aprobación</button>
                </div>
            </form>
        </div>
    </div>

    <div id="rechazarModal{{ $solicitud->id }}" class="fixed inset-0 z-[10050] hidden items-center justify-center bg-slate-900/60 p-4">
        <div class="mx-auto w-full max-w-lg rounded-xl bg-white border border-slate-200 shadow-lg">
            <form method="POST" action="{{ route('director.solicitudes-baja.rechazar', $solicitud->id) }}">
                @csrf
                <div class="px-4 py-3 border-b border-slate-200">
                    <h3 class="text-sm font-semibold text-slate-900">Rechazar solicitud</h3>
                    <p class="text-xs text-slate-500 mt-1">Debes indicar motivo de rechazo.</p>
                </div>
                <div class="p-4">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Motivo de rechazo</label>
                    <textarea name="observaciones_director" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="px-4 py-3 border-t border-slate-200 flex justify-end gap-2">
                    <button type="button" onclick="closeRechazarModal({{ $solicitud->id }})" class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-slate-700">Cancelar</button>
                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-rose-600 text-white">Confirmar rechazo</button>
                </div>
            </form>
        </div>
    </div>
@endforeach
@endsection

@section('scripts')
<script>
    function openAprobarModal(id) {
        const modal = document.getElementById('aprobarModal' + id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }
    function closeAprobarModal(id) {
        const modal = document.getElementById('aprobarModal' + id);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
    function openRechazarModal(id) {
        const modal = document.getElementById('rechazarModal' + id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }
    function closeRechazarModal(id) {
        const modal = document.getElementById('rechazarModal' + id);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
</script>
@endsection
