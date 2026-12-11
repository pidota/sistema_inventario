@extends('layouts.inventario')

@section('title', 'Identificadores de catálogo')
@section('page-title', 'Identificadores de catálogo')
@section('page-description', 'Códigos y licencias con nombre genérico. Edita la ficha del identificador; las unidades ya creadas mantienen su marca y descripción.')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('inventario.productos.index') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <i class="fas fa-arrow-left text-xs"></i>
            Volver a productos
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-4 rounded-xl border border-violet-200 bg-violet-50/80 px-4 py-3 text-sm text-violet-950">
        <p class="font-semibold"><i class="fas fa-info-circle mr-1 text-violet-600"></i> Ficha de catálogo</p>
        <p class="mt-1 text-violet-900/90 leading-relaxed">
            Cada fila es un <strong>identificador</strong> (código de barras o licencia). El nombre debe ser genérico (ej. «Basurero»);
            el color o detalle va en la descripción de cada unidad al crearla. Al editar aquí solo cambias la referencia del catálogo, no las unidades existentes.
        </p>
    </div>

    <form method="GET" action="{{ route('inventario.productos.identificadores.index') }}" class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end">
        <div class="flex-1 min-w-0">
            <label for="buscar" class="mb-1 block text-xs font-semibold text-slate-600">Buscar</label>
            <input type="search" name="buscar" id="buscar" value="{{ request('buscar') }}"
                   placeholder="Identificador, nombre, marca, descripción o ID de unidad…"
                   class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-200">
        </div>
        <div class="w-full sm:w-44">
            <label for="tipo" class="mb-1 block text-xs font-semibold text-slate-600">Tipo</label>
            <select name="tipo" id="tipo" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-200">
                <option value="">Todos</option>
                <option value="tangible" @selected(request('tipo') === 'tangible')>Tangible</option>
                <option value="intangible" @selected(request('tipo') === 'intangible')>Intangible</option>
            </select>
        </div>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
            <i class="fas fa-search text-xs"></i>
            Filtrar
        </button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-[900px] w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Identificador</th>
                        <th class="px-4 py-3">Nombre (catálogo)</th>
                        <th class="px-4 py-3">Marca</th>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3 text-center">Unidades</th>
                        <th class="px-4 py-3 text-center">Ref. ID</th>
                        <th class="px-4 py-3 text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($identificadores as $fila)
                        @php
                            $ref = $fila->referencia;
                        @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-4 py-3">
                                <code class="rounded bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-800">{{ $fila->identificador }}</code>
                                <span class="mt-1 block text-[10px] font-medium uppercase tracking-wide text-slate-500">
                                    {{ $fila->tipo === 'intangible' ? 'Licencia' : 'Código de barras' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $ref?->nombre ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $ref?->marca ?: '—' }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $ref?->categoria?->nombre ?? 'Sin categoría' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-800">{{ $fila->unidades }}</span>
                            </td>
                            <td class="px-4 py-3 text-center font-mono text-xs text-slate-600">#{{ $fila->producto_referencia_id }}</td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('inventario.productos.identificadores.edit', ['tipo' => $fila->tipo, 'identificador' => $fila->identificador]) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-violet-200 bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-800 hover:bg-violet-100">
                                    <i class="fas fa-pen"></i>
                                    Editar ficha
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">
                                No hay identificadores que coincidan con la búsqueda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($identificadores->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $identificadores->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
