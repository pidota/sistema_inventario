@extends('layouts.inventario')

@section('title', 'Editar categoría')
@section('page-title', 'Editar categoría')
@section('page-description', 'Modifica la información de la categoría')

@section('content')
@php
    $fallbackCategorias = route('inventario.categorias.index');
    $backUrl = url()->previous();
    if (!is_string($backUrl) || $backUrl === url()->current()) {
        $backUrl = $fallbackCategorias;
    }
    $inputClass = 'w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20';
@endphp
<div class="min-w-0 space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-tags mr-1.5 text-slate-500 text-[10px]"></i>
                    Categorías
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">
                    Editar categoría
                </h2>
                <p class="mt-1 text-xs leading-snug text-slate-600 sm:text-sm">
                    <span class="font-medium text-slate-800">{{ $categoria->nombre }}</span>
                    · ID #{{ $categoria->id }}
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <a href="{{ route('inventario.categorias.show', $categoria) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-eye text-[10px]"></i>
                    Ver detalles
                </a>
                <a href="{{ $backUrl }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Volver
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 lg:gap-6">
        {{-- Formulario --}}
        <div class="lg:col-span-2">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                            <i class="fas fa-pen text-sm" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Información de la categoría</h3>
                            <p class="text-xs text-slate-500">Campos obligatorios marcados con *</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 sm:p-5">
                    <form action="{{ route('inventario.categorias.update', $categoria) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="redirect_to" value="{{ $backUrl }}">

                        <div>
                            <label for="nombre" class="mb-1 block text-xs font-semibold text-slate-700">
                                Nombre de la categoría <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   id="nombre" name="nombre"
                                   value="{{ old('nombre', $categoria->nombre) }}"
                                   placeholder="Ej: Oficina, Tecnología, Limpieza…"
                                   required
                                   class="{{ $inputClass }} @error('nombre') border-red-400 ring-1 ring-red-200 @enderror">
                            @error('nombre')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="descripcion" class="mb-1 block text-xs font-semibold text-slate-700">
                                Descripción <span class="font-normal text-slate-500">(opcional)</span>
                            </label>
                            <textarea id="descripcion" name="descripcion" rows="4"
                                      placeholder="Describe brevemente qué tipo de productos pertenecen a esta categoría…"
                                      class="{{ $inputClass }} resize-y @error('descripcion') border-red-400 ring-1 ring-red-200 @enderror">{{ old('descripcion', $categoria->descripcion) }}</textarea>
                            @error('descripcion')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <label class="mb-2 block text-xs font-semibold text-slate-700">
                                Control inventariable (Art. 10)
                            </label>
                            <label class="inline-flex cursor-pointer items-start gap-2.5">
                                <input type="hidden" name="es_inventariable" value="0">
                                <input type="checkbox" name="es_inventariable" value="1"
                                       class="mt-0.5 h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-500"
                                       @checked(old('es_inventariable', $categoria->es_inventariable ? '1' : '0') === '1')>
                                <span class="text-sm text-slate-800">
                                    Esta categoría es inventariable patrimonial
                                    <span class="mt-1 block text-xs text-slate-500">
                                        Si está desmarcada, la categoría quedará bloqueada para Alta de Inventario.
                                    </span>
                                </span>
                            </label>
                            @error('es_inventariable')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="vida_util_meses" class="mb-1 block text-xs font-semibold text-slate-700">
                                Vida útil de referencia (meses)
                            </label>
                            <input type="number"
                                   id="vida_util_meses" name="vida_util_meses"
                                   min="0" max="1200" step="1"
                                   value="{{ old('vida_util_meses', $categoria->vida_util_meses) }}"
                                   placeholder="Opcional — ej: 36, 120"
                                   class="{{ $inputClass }} @error('vida_util_meses') border-red-400 ring-1 ring-red-200 @enderror">
                            <p class="mt-1.5 text-xs text-slate-500">
                                Estándar de vida útil para bienes de esta categoría. Los productos nuevos y los sin valor propio tomarán este criterio.
                            </p>
                            @error('vida_util_meses')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                            <a href="{{ $backUrl }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                                <i class="fas fa-save text-xs"></i>
                                Actualizar categoría
                            </button>
                        </div>
                    </form>
                </div>
            </article>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-circle-info text-slate-500 text-xs"></i>
                        Información
                    </h3>
                </div>
                <div class="p-4">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <p class="font-semibold text-slate-900">Importante</p>
                        <ul class="mt-2 list-inside list-disc space-y-1 text-xs leading-relaxed text-slate-600">
                            <li>El nombre debe ser único en el sistema.</li>
                            <li>La descripción es opcional pero recomendada.</li>
                            <li>Los cambios se aplican al guardar el formulario.</li>
                            <li>La vida útil en meses es el referente municipal por tipo de bien.</li>
                        </ul>
                    </div>
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-chart-simple text-slate-500 text-xs"></i>
                        Resumen
                    </h3>
                </div>
                <div class="grid grid-cols-2 divide-x divide-slate-100 p-4 text-center">
                    <div class="px-2">
                        <p class="text-2xl font-bold tabular-nums text-slate-900">{{ $categoria->productos_count ?? 0 }}</p>
                        <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">Productos</p>
                    </div>
                    <div class="px-2">
                        <p class="text-sm font-bold tabular-nums text-slate-900">{{ $categoria->created_at->format('d/m/Y') }}</p>
                        <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">Registrada</p>
                    </div>
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-rose-200 bg-white shadow-sm ring-1 ring-rose-100">
                <div class="border-b border-rose-100 bg-rose-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-rose-900 flex items-center gap-2">
                        <i class="fas fa-triangle-exclamation text-rose-600 text-xs"></i>
                        Zona de peligro
                    </h3>
                </div>
                <div class="p-4">
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Solo puedes eliminar si no tiene productos asociados. Esta acción no se puede deshacer.
                    </p>
                    @if(($categoria->productos_count ?? 0) == 0)
                        <button type="button"
                                onclick="confirmarEliminacion()"
                                class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                            <i class="fas fa-trash text-[11px]"></i>
                            Eliminar categoría
                        </button>
                    @else
                        <button type="button"
                                disabled
                                title="No se puede eliminar porque tiene productos asociados"
                                class="mt-3 inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-400">
                            <i class="fas fa-trash text-[11px]"></i>
                            Eliminar categoría
                        </button>
                        <p class="mt-2 text-center text-[11px] text-slate-500">
                            Tiene {{ $categoria->productos_count }} producto(s) asociado(s)
                        </p>
                    @endif
                </div>
            </article>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nombreInput = document.getElementById('nombre');
    const descripcionInput = document.getElementById('descripcion');

    if (nombreInput && descripcionInput) {
        nombreInput.addEventListener('input', function(e) {
            if (!descripcionInput.value && e.target.value) {
                const sugerencias = {
                    'oficina': 'Productos de oficina y papelería',
                    'tecnologia': 'Equipos tecnológicos y electrónicos',
                    'limpieza': 'Productos de limpieza y aseo',
                    'mantenimiento': 'Herramientas y productos de mantenimiento',
                    'seguridad': 'Equipos y productos de seguridad'
                };

                const nombreLower = e.target.value.toLowerCase();
                for (const [key, value] of Object.entries(sugerencias)) {
                    if (nombreLower.includes(key)) {
                        descripcionInput.value = value;
                        break;
                    }
                }
            }
        });
    }
});

function confirmarEliminacion() {
    if (confirm('¿Estás seguro de que deseas eliminar esta categoría? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('inventario.categorias.destroy', $categoria) }}';

        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';

        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';

        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
