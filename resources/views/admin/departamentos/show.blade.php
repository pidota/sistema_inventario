@extends('layouts.admin')

@section('title', 'Detalles del Departamento')

@section('content')
@php
    $totalOficinas = $oficinas->count();
    $totalUsuarios = $usuarios->count();
@endphp

<div class="space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white shadow-sm">
                    <i class="fas fa-building text-sm"></i>
                </span>
                <div class="min-w-0">
                    <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                        Detalle · ID {{ $departamento->id }}
                    </div>
                    <h1 class="mt-1.5 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">{{ $departamento->nombre }}</h1>
                    <p class="mt-0.5 text-xs text-slate-600 sm:text-sm">
                        Creado {{ $departamento->created_at->locale('es')->translatedFormat('d \d\e F Y') }}
                        · {{ $departamento->created_at->diffForHumans() }}
                    </p>
                </div>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <a href="{{ route('departamentos.edit', $departamento->id) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                    <i class="fas fa-pen text-[10px]"></i> Editar
                </a>
                <a href="{{ route('departamentos.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i> Listado
                </a>
            </div>
        </div>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Oficinas</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($totalOficinas, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Usuarios</p>
            <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ number_format($totalUsuarios, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Estado</p>
            <span class="mt-2 inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">
                <i class="fas fa-check-circle mr-1 text-[10px]"></i> Activo
            </span>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Última actualización</p>
            <p class="mt-1 text-sm font-semibold text-slate-900">{{ $departamento->updated_at->format('d/m/Y') }}</p>
            <p class="text-xs text-slate-500">{{ $departamento->updated_at->format('H:i') }}</p>
        </div>
    </div>

    {{-- Oficinas --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-4 py-3 sm:px-5">
            <div>
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-map-marker-alt text-slate-500 text-xs"></i>
                    Oficinas del departamento
                </h2>
                <p class="text-[11px] text-slate-500">{{ $totalOficinas }} registradas</p>
            </div>
            <a href="{{ route('oficinas.create') }}?departamento_id={{ $departamento->id }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-50">
                <i class="fas fa-plus text-[10px]"></i> Nueva oficina
            </a>
        </div>
        <div class="overflow-x-auto">
            @if($oficinas->isNotEmpty())
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-2.5 text-left font-semibold">Código</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Nombre</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Usuarios</th>
                            <th class="px-4 py-2.5 text-right font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($oficinas as $oficina)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 font-mono text-xs font-semibold text-slate-800">
                                        {{ $oficina->codigo }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $oficina->nombre }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold tabular-nums text-emerald-800">
                                        {{ $oficina->users_count ?? 0 }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex justify-end gap-1">
                                        <a href="{{ route('oficinas.show', $oficina->id) }}"
                                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"
                                           title="Ver">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>
                                        <a href="{{ route('oficinas.edit', $oficina->id) }}"
                                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100"
                                           title="Editar">
                                            <i class="fas fa-pen text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="px-4 py-10 text-center text-slate-500">
                    <i class="fas fa-map-marker-alt mb-2 text-2xl text-slate-300"></i>
                    <p class="text-sm font-medium text-slate-700">Sin oficinas</p>
                    <p class="mt-1 text-xs">Este departamento no tiene oficinas registradas.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Usuarios --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3 sm:px-5">
            <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-users text-slate-500 text-xs"></i>
                Usuarios del departamento
            </h2>
            <p class="text-[11px] text-slate-500">{{ $totalUsuarios }} asignados</p>
        </div>
        <div class="overflow-x-auto">
            @if($usuarios->isNotEmpty())
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-2.5 text-left font-semibold">ID</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Nombre</th>
                            <th class="px-4 py-2.5 text-left font-semibold">RUT</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Roles</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Oficina</th>
                            <th class="px-4 py-2.5 text-left font-semibold">Firma</th>
                            <th class="px-4 py-2.5 text-right font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($usuarios as $usuario)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 tabular-nums text-slate-500">{{ $usuario->id }}</td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $usuario->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-800">
                                        {{ $usuario->rut }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($usuario->roles ?? [] as $role)
                                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold text-white ring-1 ring-black/5"
                                                  style="background-color: {{ $role->color }};">
                                                {{ $role->etiqueta() }}
                                            </span>
                                        @empty
                                            <span class="text-[11px] text-slate-500">Sin roles</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full border border-indigo-200 bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold text-indigo-800">
                                        {{ $usuario->oficina->nombre ?? 'Sin oficina' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($usuario->firma)
                                        <img src="{{ asset('storage/firmas/' . $usuario->firma) }}"
                                             alt="Firma de {{ $usuario->name }}"
                                             class="h-8 w-16 rounded border border-slate-200 object-contain bg-white"
                                             title="Firma de {{ $usuario->name }}">
                                    @else
                                        <span class="text-[11px] text-slate-400">Sin firma</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('users.show', $usuario->id) }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 mr-1"
                                       title="Ver">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $usuario->id) }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100"
                                       title="Editar">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="px-4 py-10 text-center text-slate-500">
                    <i class="fas fa-users mb-2 text-2xl text-slate-300"></i>
                    <p class="text-sm font-medium text-slate-700">Sin usuarios</p>
                    <p class="mt-1 text-xs">Ningún usuario está asignado a este departamento.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
