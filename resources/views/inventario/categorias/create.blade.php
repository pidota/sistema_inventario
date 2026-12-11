@extends('layouts.inventario')

@push('styles')
<style>
    .cat-create-page .cat-existing-scroll {
        --cat-existing-row-h: 4.25rem;
        max-height: calc(var(--cat-existing-row-h) * 4 + 0.5rem * 3);
        overflow-y: auto;
        overflow-x: hidden;
        scroll-snap-type: y proximity;
        scrollbar-width: thin;
        scrollbar-color: rgb(148 163 184 / 0.7) transparent;
    }
    .cat-create-page .cat-existing-scroll::-webkit-scrollbar {
        width: 6px;
    }
    .cat-create-page .cat-existing-scroll::-webkit-scrollbar-thumb {
        background-color: rgb(148 163 184 / 0.55);
        border-radius: 9999px;
    }
    .cat-create-page .cat-existing-scroll li {
        min-height: var(--cat-existing-row-h);
        scroll-snap-align: start;
    }
</style>
@endpush

@section('title', 'Crear categoría')
@section('page-title', 'Crear categoría')
@section('page-description', 'Agrega una nueva categoría al sistema')

@section('content')
@php
    $inputClass = 'w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20';
@endphp
<div class="cat-create-page min-w-0 space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-tags mr-1.5 text-slate-500 text-[10px]"></i>
                    Categorías
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">
                    Crear nueva categoría
                </h2>
                <p class="mt-1 text-xs leading-snug text-slate-600 sm:text-sm">
                    Completa los datos para clasificar bienes en el inventario municipal.
                </p>
            </div>
            <a href="{{ $urlVolver }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <i class="fas fa-arrow-left text-[10px]"></i>
                Volver
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 lg:gap-6">
        {{-- Formulario --}}
        <div class="lg:col-span-2">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                            <i class="fas fa-plus text-sm" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Información de la categoría</h3>
                            <p class="text-xs text-slate-500">Campos obligatorios marcados con *</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 sm:p-5">
                    <form action="{{ route('inventario.categorias.store') }}" method="POST" class="space-y-4">
                        @csrf
                        @if(! empty($returnPath))
                            <input type="hidden" name="return" value="{{ $returnPath }}">
                        @endif

                        <div>
                            <label for="nombre" class="mb-1 block text-xs font-semibold text-slate-700">
                                Nombre de la categoría <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   id="nombre" name="nombre"
                                   value="{{ old('nombre') }}"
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
                                      class="{{ $inputClass }} resize-y @error('descripcion') border-red-400 ring-1 ring-red-200 @enderror">{{ old('descripcion') }}</textarea>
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
                                       @checked(old('es_inventariable', '1') === '1')>
                                <span class="text-sm text-slate-800">
                                    Esta categoría es inventariable patrimonial
                                    <span class="mt-1 block text-xs text-slate-500">
                                        Desmarca para categorías de consumo que no deben ingresar por Alta de Inventario.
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
                                   value="{{ old('vida_util_meses') }}"
                                   placeholder="Opcional — ej: 36, 120"
                                   class="{{ $inputClass }} @error('vida_util_meses') border-red-400 ring-1 ring-red-200 @enderror">
                            <p class="mt-1.5 text-xs text-slate-500">
                                Tiempo típico de uso para este tipo de bien. Los productos de esta categoría tomarán este valor salvo excepciones en el producto.
                            </p>
                            @error('vida_util_meses')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                            <a href="{{ $urlVolver }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                                <i class="fas fa-save text-xs"></i>
                                Guardar categoría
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
                            <li>La descripción ayuda a identificar el tipo de bienes.</li>
                            <li>Marca inventariable según el Art. 10 del reglamento.</li>
                            <li>La vida útil es referencial para nuevos productos.</li>
                        </ul>
                    </div>
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-tags text-slate-500 text-xs"></i>
                        Categorías existentes
                    </h3>
                    <p class="mt-0.5 text-[11px] text-slate-500">
                        {{ $categoriasExistentes->count() }} registradas
                        @if($categoriasExistentes->count() > 4)
                            · vista de 4 en 4
                        @endif
                    </p>
                </div>
                <div class="cat-existing-scroll p-3">
                    @if($categoriasExistentes->count() > 0)
                        <ul class="space-y-2" role="list">
                            @foreach($categoriasExistentes as $categoria)
                                <li class="flex items-start justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2.5">
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-slate-900 leading-tight">{{ $categoria->nombre }}</p>
                                        @if($categoria->descripcion)
                                            <p class="mt-0.5 text-[11px] text-slate-500 line-clamp-2">{{ $categoria->descripcion }}</p>
                                        @endif
                                    </div>
                                    <span class="inline-flex shrink-0 items-center rounded-md bg-slate-200 px-1.5 py-0.5 text-[10px] font-bold tabular-nums text-slate-700">
                                        {{ $categoria->productos_count ?? 0 }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="py-6 text-center text-xs text-slate-500">No hay categorías registradas aún.</p>
                    @endif
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-bolt text-slate-500 text-xs"></i>
                        Acciones rápidas
                    </h3>
                </div>
                <div class="flex flex-col gap-2 p-4">
                    <a href="{{ route('inventario.categorias.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-list text-slate-500"></i>
                        Ver todas las categorías
                    </a>
                    <a href="{{ route('inventario.productos.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-plus text-slate-500"></i>
                        Crear producto
                    </a>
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
</script>
@endpush
