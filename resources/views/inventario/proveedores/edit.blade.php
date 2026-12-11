@extends('layouts.inventario')

@section('title', 'Editar proveedor')
@section('page-title', 'Editar proveedor')
@section('page-description', 'Modifica la información del proveedor')

@section('content')
@php
    $inputClass = 'w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20';
@endphp
<div class="min-w-0 space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-truck mr-1.5 text-slate-500 text-[10px]"></i>
                    Proveedores
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">
                    Editar proveedor
                </h2>
                <p class="mt-1 text-xs leading-snug text-slate-600 sm:text-sm">
                    <span class="font-medium text-slate-800">{{ $proveedor->razon_social }}</span>
                    · RUT {{ $proveedor->rut }}
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <a href="{{ route('inventario.proveedores.show', $proveedor) }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-eye text-[10px]"></i>
                    Ver detalles
                </a>
                <a href="{{ route('inventario.proveedores.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Volver al listado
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
                            <h3 class="text-sm font-semibold text-slate-900">Información del proveedor</h3>
                            <p class="text-xs text-slate-500">Campos obligatorios marcados con *</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 sm:p-5">
                    <form action="{{ route('inventario.proveedores.update', $proveedor) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="razon_social" class="mb-1 block text-xs font-semibold text-slate-700">
                                    Razón social <span class="text-red-600">*</span>
                                </label>
                                <input type="text"
                                       id="razon_social" name="razon_social"
                                       value="{{ old('razon_social', $proveedor->razon_social) }}"
                                       required
                                       class="{{ $inputClass }} @error('razon_social') border-red-400 ring-1 ring-red-200 @enderror">
                                @error('razon_social')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="rut" class="mb-1 block text-xs font-semibold text-slate-700">
                                    RUT <span class="text-red-600">*</span>
                                </label>
                                <input type="text"
                                       id="rut" name="rut"
                                       value="{{ old('rut', $proveedor->rut) }}"
                                       placeholder="12.345.678-9"
                                       required
                                       class="{{ $inputClass }} @error('rut') border-red-400 ring-1 ring-red-200 @enderror">
                                @error('rut')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="direccion" class="mb-1 block text-xs font-semibold text-slate-700">
                                Dirección <span class="text-red-600">*</span>
                            </label>
                            <input type="text"
                                   id="direccion" name="direccion"
                                   value="{{ old('direccion', $proveedor->direccion) }}"
                                   required
                                   class="{{ $inputClass }} @error('direccion') border-red-400 ring-1 ring-red-200 @enderror">
                            @error('direccion')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="telefono" class="mb-1 block text-xs font-semibold text-slate-700">
                                    Teléfono <span class="text-red-600">*</span>
                                </label>
                                <input type="tel"
                                       id="telefono" name="telefono"
                                       value="{{ old('telefono', $proveedor->telefono) }}"
                                       placeholder="+56 9 1234 5678"
                                       required
                                       class="{{ $inputClass }} @error('telefono') border-red-400 ring-1 ring-red-200 @enderror">
                                @error('telefono')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="correo" class="mb-1 block text-xs font-semibold text-slate-700">
                                    Correo electrónico <span class="text-red-600">*</span>
                                </label>
                                <input type="email"
                                       id="correo" name="correo"
                                       value="{{ old('correo', $proveedor->correo) }}"
                                       placeholder="proveedor@empresa.com"
                                       required
                                       class="{{ $inputClass }} @error('correo') border-red-400 ring-1 ring-red-200 @enderror">
                                @error('correo')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                            <a href="{{ route('inventario.proveedores.show', $proveedor) }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <i class="fas fa-times text-xs"></i>
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                                <i class="fas fa-save text-xs"></i>
                                Actualizar proveedor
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
                            <li>Todos los campos con <span class="font-semibold text-red-600">*</span> son obligatorios.</li>
                            <li>El RUT debe ser único en el sistema.</li>
                            <li>El correo debe tener un formato válido.</li>
                            <li>Los cambios se aplican al guardar el formulario.</li>
                        </ul>
                    </div>
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-chart-simple text-slate-500 text-xs"></i>
                        Estadísticas
                    </h3>
                </div>
                <div class="grid grid-cols-2 divide-x divide-slate-100 p-4 text-center">
                    <div class="px-2">
                        <p class="text-2xl font-bold tabular-nums text-slate-900">{{ $proveedor->productos_count ?? 0 }}</p>
                        <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">Productos</p>
                    </div>
                    <div class="px-2">
                        <p class="text-sm font-bold tabular-nums text-slate-900">{{ $proveedor->created_at->format('d/m/Y') }}</p>
                        <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">Registrado</p>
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
                    @if(($proveedor->productos_count ?? 0) == 0)
                        <button type="button"
                                onclick="confirmarEliminacion()"
                                class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 text-xs font-semibold text-rose-800 hover:bg-rose-100">
                            <i class="fas fa-trash text-[11px]"></i>
                            Eliminar proveedor
                        </button>
                    @else
                        <button type="button"
                                disabled
                                title="No se puede eliminar porque tiene productos asociados"
                                class="mt-3 inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-400">
                            <i class="fas fa-trash text-[11px]"></i>
                            Eliminar proveedor
                        </button>
                        <p class="mt-2 text-center text-[11px] text-slate-500">
                            Tiene {{ $proveedor->productos_count }} producto(s) asociado(s)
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
    const rutInput = document.getElementById('rut');
    if (rutInput) {
        rutInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9kK]/g, '');
            if (value.length > 1) {
                value = value.slice(0, -1).replace(/\B(?=(\d{3})+(?!\d))/g, '.') + '-' + value.slice(-1);
            }
            e.target.value = value;
        });
    }

    const telefonoInput = document.getElementById('telefono');
    if (telefonoInput) {
        telefonoInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9+]/g, '');
            if (value.startsWith('+56')) {
                if (value.length > 3) {
                    value = value.slice(0, 3) + ' ' + value.slice(3);
                }
                if (value.length > 7) {
                    value = value.slice(0, 7) + ' ' + value.slice(7);
                }
                if (value.length > 11) {
                    value = value.slice(0, 11) + ' ' + value.slice(11);
                }
            }
            e.target.value = value;
        });
    }
});

function confirmarEliminacion() {
    if (confirm('¿Estás seguro de que deseas eliminar este proveedor? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('inventario.proveedores.destroy', $proveedor) }}';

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
