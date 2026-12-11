@extends('layouts.admin')

@section('title', 'Detalles del Usuario')

@section('content')
@php
    $productosAsignados = $usuario->productos ?? collect();
    $rolesActivos = $usuario->roles ?? collect();
@endphp

<div class="space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white shadow-sm">
                    <i class="fas fa-user text-sm"></i>
                </span>
                <div class="min-w-0">
                    <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                        Detalle · ID {{ $usuario->id }}
                    </div>
                    <h1 class="mt-1.5 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">{{ $usuario->name }}</h1>
                    <p class="mt-0.5 text-xs text-slate-600 sm:text-sm">
                        @if($usuario->email)
                            <a href="mailto:{{ $usuario->email }}" class="font-medium text-slate-800 hover:underline">{{ $usuario->email }}</a>
                        @else
                            Sin correo registrado
                        @endif
                        · Registrado {{ $usuario->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <a href="{{ route('users.edit', $usuario->id) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                    <i class="fas fa-pen text-[10px]"></i> Editar
                </a>
                <a href="{{ route('users.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i> Listado
                </a>
            </div>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">RUT</p>
            <span class="mt-2 inline-flex rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-800">
                {{ $usuario->rut }}
            </span>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Contrato</p>
            <p class="mt-1 text-sm font-semibold text-slate-900">{{ ucfirst($usuario->tipo_contrato ?? 'No especificado') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Roles</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ $rolesActivos->count() }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Productos</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ $productosAsignados->count() }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        {{-- Información general --}}
        <div class="lg:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-4 py-3 sm:px-5">
                <h2 class="flex items-center gap-1.5 text-sm font-semibold text-slate-900">
                    <i class="fas fa-id-card text-xs text-slate-500"></i>
                    Información general
                </h2>
            </div>
            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 sm:p-5">
                <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Cargo</p>
                    <p class="mt-1 text-sm font-medium text-slate-900">{{ $usuario->cargo ?? 'No especificado' }}</p>
                </div>
                <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Correo</p>
                    @if($usuario->email)
                        <a href="mailto:{{ $usuario->email }}" class="mt-1 block text-sm font-medium text-slate-900 break-all hover:underline">{{ $usuario->email }}</a>
                    @else
                        <p class="mt-1 text-sm text-slate-500">Sin correo</p>
                    @endif
                </div>
                <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Creado</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $usuario->created_at->locale('es')->translatedFormat('d \d\e F Y') }}</p>
                    <p class="text-xs text-slate-500">{{ $usuario->created_at->format('H:i') }}</p>
                </div>
                <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Actualizado</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $usuario->updated_at->locale('es')->translatedFormat('d \d\e F Y') }}</p>
                    <p class="text-xs text-slate-500">{{ $usuario->updated_at->format('H:i') }}</p>
                </div>
            </div>

            <div class="border-t border-slate-100 px-4 py-3 sm:px-5">
                <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Roles asignados</p>
                <div class="flex flex-wrap gap-1.5">
                    @forelse($rolesActivos as $role)
                        <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold text-white ring-1 ring-black/5"
                              style="background-color: {{ $role->color }};">
                            @if($role->icono)<i class="{{ $role->icono }} text-[10px]"></i>@endif
                            {{ $role->etiqueta() }}
                        </span>
                    @empty
                        <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                            Sin roles asignados
                        </span>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Ubicación y firma --}}
        <div class="space-y-4">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-4 py-3">
                    <h2 class="flex items-center gap-1.5 text-sm font-semibold text-slate-900">
                        <i class="fas fa-sitemap text-xs text-slate-500"></i>
                        Ubicación
                    </h2>
                </div>
                <div class="space-y-3 p-4">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-3 text-center">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Departamento</p>
                        @if($usuario->departamento)
                            <a href="{{ route('departamentos.show', $usuario->departamento_id) }}"
                               class="mt-1 block text-sm font-semibold text-slate-900 hover:underline">
                                {{ $usuario->departamento->nombre }}
                            </a>
                        @else
                            <p class="mt-1 text-sm text-slate-500">Sin asignar</p>
                        @endif
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-3 text-center">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Oficina</p>
                        @if($usuario->oficina)
                            <a href="{{ route('oficinas.show', $usuario->oficina_id) }}"
                               class="mt-1 block text-sm font-semibold text-slate-900 hover:underline">
                                {{ $usuario->oficina->nombre }}
                            </a>
                        @else
                            <p class="mt-1 text-sm text-slate-500">Sin asignar</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-4 py-3">
                    <h2 class="flex items-center gap-1.5 text-sm font-semibold text-slate-900">
                        <i class="fas fa-signature text-xs text-slate-500"></i>
                        Firma digital
                    </h2>
                </div>
                <div class="p-4 text-center">
                    @if($usuario->firma)
                        <img src="{{ asset('storage/firmas/' . $usuario->firma) }}"
                             alt="Firma de {{ $usuario->name }}"
                             class="firma-preview mx-auto max-h-20 cursor-pointer rounded-lg border border-slate-200 object-contain transition hover:shadow-md"
                             title="Clic para ampliar"
                             onclick="ampliarFirma(this)">
                        <p class="mt-2 text-[11px] text-slate-500">Clic en la imagen para ampliar</p>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 py-6 text-slate-500">
                            <i class="fas fa-pen-nib mb-2 text-lg"></i>
                            <p class="text-xs font-medium">Sin firma registrada</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Productos asignados --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3 sm:px-5">
            <h2 class="flex items-center gap-1.5 text-sm font-semibold text-slate-900">
                <i class="fas fa-boxes text-xs text-slate-500"></i>
                Productos asignados
            </h2>
            <p class="text-[11px] text-slate-500">{{ $productosAsignados->count() }} registrados</p>
        </div>
        <div class="overflow-x-auto">
            @if($productosAsignados->isNotEmpty())
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-2.5 text-left font-semibold">ID</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Nombre</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Categoría</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Estado</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Asignación</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Devolución</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($productosAsignados as $producto)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 tabular-nums text-slate-500">{{ $producto->id }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $producto->nombre ?? 'Sin nombre' }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">
                                        Asignado
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    {{ $producto->pivot->fecha_asignacion ? \Carbon\Carbon::parse($producto->pivot->fecha_asignacion)->format('d/m/Y') : '—' }}
                                </td>
                                <td class="px-4 py-3 text-slate-700">
                                    {{ $producto->pivot->fecha_devolucion ? \Carbon\Carbon::parse($producto->pivot->fecha_devolucion)->format('d/m/Y') : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="px-4 py-10 text-center sm:px-5">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                        <i class="fas fa-box-open"></i>
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-900">No hay productos asignados</p>
                    <p class="mt-1 text-xs text-slate-500">El encargado de inventario los asignará cuando corresponda.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function ampliarFirma(img) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm';
    modal.setAttribute('role', 'dialog');
    modal.innerHTML = `
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <h3 class="flex items-center gap-2 text-sm font-semibold text-slate-900">
                    <i class="fas fa-signature text-slate-500"></i> Firma
                </h3>
                <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100" onclick="cerrarModalFirma()" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4 text-center">
                <img src="${img.src}" alt="${img.alt}" class="mx-auto max-h-96 rounded-lg border border-slate-200 object-contain">
            </div>
            <div class="border-t border-slate-100 px-4 py-3 text-right">
                <button type="button" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800" onclick="cerrarModalFirma()">
                    Cerrar
                </button>
            </div>
        </div>`;
    modal.addEventListener('click', function(e) {
        if (e.target === modal) cerrarModalFirma();
    });
    document.body.appendChild(modal);
    window._firmaModal = modal;
    document.addEventListener('keydown', _firmaEsc);
}

function _firmaEsc(e) {
    if (e.key === 'Escape') cerrarModalFirma();
}

function cerrarModalFirma() {
    if (window._firmaModal) {
        document.body.removeChild(window._firmaModal);
        window._firmaModal = null;
        document.removeEventListener('keydown', _firmaEsc);
    }
}
</script>
@endsection
