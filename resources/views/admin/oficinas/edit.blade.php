@extends('layouts.admin')

@section('title', 'Editar Oficina')

@php
    $fld = 'mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20';
    $lbl = 'mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600';
    $secTitle = 'mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500';
    $departamentoSeleccionado = (string) old('departamento_id', $oficina->departamento_id);
    $directorAutoId = data_get($directoresPorDepartamento ?? [], $departamentoSeleccionado . '.id');
    $modoEncargado = old('encargado_mode');
    if (! $modoEncargado) {
        $modoEncargado = ((int) ($oficina->id_encargado ?? 0) === (int) ($directorAutoId ?? 0) || ! $oficina->id_encargado)
            ? 'auto'
            : 'manual';
    }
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
                        Oficinas
                    </div>
                    <h1 class="mt-1.5 text-xl font-semibold leading-tight text-slate-900">Editar oficina</h1>
                    <p class="mt-0.5 truncate text-xs text-slate-600 sm:text-sm" title="{{ $oficina->etiqueta() }}">{{ $oficina->etiqueta() }}</p>
                </div>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <a href="{{ route('oficinas.show', $oficina->id) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-eye text-[10px]"></i> Ver detalle
                </a>
                <a href="{{ route('oficinas.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i> Listado
                </a>
            </div>
        </div>

        <form action="{{ route('oficinas.update', $oficina->id) }}" method="POST" class="px-4 py-4 sm:px-5 sm:py-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <div class="space-y-6 xl:col-span-2">
                    <section aria-labelledby="sec-dat">
                        <h2 id="sec-dat" class="{{ $secTitle }}">Datos principales</h2>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div>
                                <label for="codigo" class="{{ $lbl }}">Código <span class="text-rose-500">*</span></label>
                                <input type="text" id="codigo" name="codigo" value="{{ old('codigo', $oficina->codigo) }}"
                                       placeholder="Ej. FIN-01" required maxlength="20"
                                       class="{{ $fld }} uppercase {{ $errors->has('codigo') ? 'border-rose-300 ring-rose-500/20' : '' }}">
                                @error('codigo')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="nombre" class="{{ $lbl }}">Nombre <span class="text-rose-500">*</span></label>
                                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $oficina->nombre) }}"
                                       placeholder="Ej. Oficina Central" required
                                       class="{{ $fld }} {{ $errors->has('nombre') ? 'border-rose-300 ring-rose-500/20' : '' }}">
                                @error('nombre')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="departamento_id" class="{{ $lbl }}">Departamento <span class="text-rose-500">*</span></label>
                                <select id="departamento_id" name="departamento_id" required
                                        class="{{ $fld }} {{ $errors->has('departamento_id') ? 'border-rose-300 ring-rose-500/20' : '' }}">
                                    <option value="">Selecciona…</option>
                                    @foreach($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}" {{ (string) old('departamento_id', $oficina->departamento_id) === (string) $departamento->id ? 'selected' : '' }}>
                                            {{ $departamento->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('departamento_id')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <section aria-labelledby="sec-enc">
                        <h2 id="sec-enc" class="{{ $secTitle }}">Encargado</h2>
                        <p class="mb-3 rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs leading-snug text-sky-900">
                            <i class="fas fa-info-circle mr-1"></i>
                            Por defecto se asigna el director del departamento. Usa modo manual solo en casos especiales.
                        </p>
                        <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                            <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-600">Modo de asignación</p>
                            <div class="flex flex-col gap-2 sm:flex-row sm:gap-6">
                                <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                    <input type="radio" name="encargado_mode" value="auto" class="text-slate-900 focus:ring-slate-500" {{ $modoEncargado === 'auto' ? 'checked' : '' }}>
                                    Automático (director)
                                </label>
                                <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                    <input type="radio" name="encargado_mode" value="manual" class="text-slate-900 focus:ring-slate-500" {{ $modoEncargado === 'manual' ? 'checked' : '' }}>
                                    Manual (caso especial)
                                </label>
                            </div>
                            <p id="auto-director-hint" class="mt-2 text-xs text-slate-500"></p>
                        </div>
                        <div>
                            <label for="id_encargado" class="{{ $lbl }}">Encargado de la oficina</label>
                            <select id="id_encargado" name="id_encargado"
                                    class="{{ $fld }} {{ $errors->has('id_encargado') ? 'border-rose-300 ring-rose-500/20' : '' }}">
                                <option value="">Sin encargado (opcional)</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}" {{ (string) old('id_encargado', $oficina->id_encargado) === (string) $usuario->id ? 'selected' : '' }}>
                                        {{ $usuario->name }}
                                        @if($usuario->departamento) — {{ $usuario->departamento->nombre }} @endif
                                        @if($usuario->oficina) ({{ $usuario->oficina->nombre }}) @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('id_encargado')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </section>
                </div>

                <aside class="rounded-xl border border-slate-200 bg-slate-50/80 p-4 h-fit">
                    <h3 class="{{ $secTitle }}">Estado actual</h3>
                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Código</dt>
                            <dd class="mt-0.5 font-mono text-sm font-semibold text-slate-900">{{ $oficina->codigo }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Creada</dt>
                            <dd class="mt-0.5 text-slate-800">{{ $oficina->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Departamento</dt>
                            <dd class="mt-0.5 text-slate-800">{{ $oficina->departamento->nombre ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Encargado actual</dt>
                            <dd class="mt-0.5 text-slate-800">{{ $oficina->encargado->name ?? 'Sin encargado' }}</dd>
                        </div>
                        @if($oficina->departamento_id)
                            <div class="pt-2 border-t border-slate-200">
                                <a href="{{ route('departamentos.show', $oficina->departamento_id) }}"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 hover:text-slate-900">
                                    <i class="fas fa-building text-[10px]"></i> Ver departamento
                                </a>
                            </div>
                        @endif
                    </dl>
                </aside>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
                <a href="{{ route('oficinas.index') }}"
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
    const codigoInput = document.getElementById('codigo');
    const nombreInput = document.getElementById('nombre');
    const departamentoInput = document.getElementById('departamento_id');
    const encargadoInput = document.getElementById('id_encargado');
    const encargadoModeInputs = document.querySelectorAll('input[name="encargado_mode"]');
    const autoDirectorHint = document.getElementById('auto-director-hint');
    const directoresPorDepartamento = @json($directoresPorDepartamento ?? []);

    function getEncargadoMode() {
        const checked = document.querySelector('input[name="encargado_mode"]:checked');
        return checked ? checked.value : 'auto';
    }

    function renderAutoDirectorHint() {
        const depId = departamentoInput.value;
        if (!depId || !directoresPorDepartamento[depId]) {
            autoDirectorHint.textContent = 'No hay director activo para este departamento. Puedes guardar igual; se asignará cuando exista un director.';
            return;
        }
        const director = directoresPorDepartamento[depId];
        autoDirectorHint.textContent = director.count > 1
            ? `Se asignará automáticamente ${director.name} (hay ${director.count} directores; se usará el primero).`
            : `Se asignará automáticamente ${director.name}.`;
    }

    function syncEncargadoModeUI() {
        const manual = getEncargadoMode() === 'manual';
        encargadoInput.disabled = !manual;
        encargadoInput.classList.toggle('bg-slate-100', !manual);
        encargadoInput.classList.toggle('cursor-not-allowed', !manual);
        renderAutoDirectorHint();
    }

    departamentoInput.addEventListener('change', renderAutoDirectorHint);
    encargadoModeInputs.forEach((input) => input.addEventListener('change', syncEncargadoModeUI));
    syncEncargadoModeUI();

    form?.addEventListener('submit', function (e) {
        const errors = [];
        if (!codigoInput.value.trim()) errors.push('El código de la oficina es obligatorio.');
        if (!nombreInput.value.trim()) errors.push('El nombre de la oficina es obligatorio.');
        if (!departamentoInput.value) errors.push('Debes seleccionar un departamento.');
        if (getEncargadoMode() === 'manual' && !encargadoInput.value) {
            errors.push('En modo manual debes seleccionar un encargado.');
        }
        if (errors.length) {
            e.preventDefault();
            alert(errors.join('\n'));
        }
    });
});
</script>
@endsection
