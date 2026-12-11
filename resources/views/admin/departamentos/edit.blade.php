@extends('layouts.admin')

@section('title', 'Editar Departamento')

@php
    $fld = 'mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20';
    $lbl = 'mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600';
    $secTitle = 'mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500';
@endphp

@section('content')
<div class="space-y-4 pb-2">
    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i> Corrige antes de guardar
            </p>
            <ul class="mt-2 list-inside list-disc space-y-0.5 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="flex min-w-0 items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white shadow-sm">
                    <i class="fas fa-pen text-sm"></i>
                </span>
                <div class="min-w-0">
                    <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                        Departamentos
                    </div>
                    <h1 class="mt-1.5 text-xl font-semibold leading-tight text-slate-900">Editar departamento</h1>
                    <p class="mt-0.5 truncate text-xs text-slate-600 sm:text-sm" title="{{ $departamento->nombre }}">{{ $departamento->nombre }}</p>
                </div>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <a href="{{ route('departamentos.show', $departamento->id) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-eye text-[10px]"></i> Ver detalle
                </a>
                <a href="{{ route('departamentos.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i> Listado
                </a>
            </div>
        </div>

        <form action="{{ route('departamentos.update', $departamento->id) }}" method="POST" class="px-4 py-4 sm:px-5 sm:py-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <section aria-labelledby="sec-dat" class="lg:col-span-2">
                    <h2 id="sec-dat" class="{{ $secTitle }}">Datos del departamento</h2>
                    <div class="max-w-xl">
                        <label for="nombre" class="{{ $lbl }}">Nombre <span class="text-rose-500">*</span></label>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $departamento->nombre) }}"
                               placeholder="Ej. Recursos Humanos" required
                               class="{{ $fld }} {{ $errors->has('nombre') ? 'border-rose-300 ring-rose-500/20' : '' }}">
                        @error('nombre')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <aside class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                    <h3 class="{{ $secTitle }}">Registro</h3>
                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">ID</dt>
                            <dd class="mt-0.5 font-semibold tabular-nums text-slate-900">{{ $departamento->id }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Creado</dt>
                            <dd class="mt-0.5 text-slate-800">{{ $departamento->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Actualizado</dt>
                            <dd class="mt-0.5 text-slate-800">{{ $departamento->updated_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>
                </aside>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                <a href="{{ route('departamentos.index') }}"
                   class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancelar
                </a>
                <button type="submit"
                        class="inline-flex h-9 items-center justify-center gap-2 rounded-lg bg-slate-900 px-5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                    <i class="fas fa-check text-xs"></i>
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const nombreInput = document.getElementById('nombre');
    form?.addEventListener('submit', function (e) {
        if (!nombreInput?.value.trim()) {
            e.preventDefault();
            nombreInput?.focus();
        }
    });
});
</script>
@endsection
