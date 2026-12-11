@extends('layouts.director')

@section('title', 'Solicitar producto')

@section('content')
@php
    $inputClass = function (string $field) use ($errors): string {
        $base = 'h-10 w-full rounded-xl border bg-white px-3 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-1';

        return $base . ($errors->has($field)
            ? ' border-red-300 focus:border-red-400 focus:ring-red-200'
            : ' border-slate-200 focus:border-slate-400 focus:ring-slate-200');
    };
    $textareaClass = function (string $field) use ($errors): string {
        $base = 'w-full min-h-[5rem] rounded-xl border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-1';

        return $base . ($errors->has($field)
            ? ' border-red-300 focus:border-red-400 focus:ring-red-200'
            : ' border-slate-200 focus:border-slate-400 focus:ring-slate-200');
    };
    $labelClass = 'mb-1 block text-[11px] font-medium text-slate-600';
@endphp
<div class="min-w-0 space-y-4 pb-2">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-violet-50 text-[10px] font-semibold text-violet-800 uppercase tracking-wide ring-1 ring-violet-200">
                    <i class="fas fa-cart-plus mr-1.5 text-[10px]"></i>
                    Solicitud de producto
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Solicitar producto</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-2xl leading-snug">
                    Elige si va a <strong>Caja chica (Finanzas)</strong> o a <strong>Adquisiciones</strong>. Debes adjuntar el <strong>MEMO</strong> de autorización.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('director.solicitud-adquisicion.mis-solicitudes') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-list text-[10px]"></i>
                    Historial
                </a>
            </div>
        </div>
    </div>

    @if(!$usuario->departamento_id)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-900">
            No tienes departamento asignado. Contacta al administrador para poder solicitar productos.
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
            <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 bg-slate-50/80">
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-file-circle-plus text-violet-600 text-xs"></i>
                    Nueva solicitud
                </h2>
                <p class="text-[10px] uppercase tracking-wide text-slate-500 mt-0.5">Datos del producto y justificación</p>
            </div>

            <form method="POST" action="{{ route('director.solicitud-adquisicion.store') }}" enctype="multipart/form-data" class="p-4 sm:p-5">
                @csrf

                <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Departamento</p>
                        <p class="mt-0.5 font-semibold text-slate-900">{{ $usuario->departamento->nombre }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Oficina</p>
                        <p class="mt-0.5 font-semibold text-slate-900">{{ $usuario->oficina?->nombre ?? 'Sin oficina asignada' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="descripcion_producto" class="{{ $labelClass }}">Producto solicitado <span class="text-red-500">*</span></label>
                        <input type="text" id="descripcion_producto" name="descripcion_producto" value="{{ old('descripcion_producto') }}"
                               required maxlength="255" placeholder="Ej. Notebook, escritorio, toner…"
                               class="{{ $inputClass('descripcion_producto') }}">
                        @error('descripcion_producto')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cantidad" class="{{ $labelClass }}">Cantidad <span class="text-red-500">*</span></label>
                        <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}"
                               min="1" required class="{{ $inputClass('cantidad') }}">
                        <p class="mt-1 text-[11px] text-slate-500">Cuántos productos necesitas (ej. 2 notebooks, 5 sillas).</p>
                        @error('cantidad')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        @include('solicitud-adquisicion.partials.destino-compra-fields')
                    </div>

                    <div class="md:col-span-2">
                        <label for="justificacion" class="{{ $labelClass }}">Justificación <span class="text-red-500">*</span></label>
                        <textarea id="justificacion" name="justificacion" rows="4" required maxlength="2000"
                                  placeholder="Motivo y uso del producto…"
                                  class="{{ $textareaClass('justificacion') }}">{{ old('justificacion') }}</textarea>
                        @error('justificacion')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2 rounded-xl border border-emerald-200 bg-emerald-50/40 p-4">
                        <label for="archivo_memo" class="{{ $labelClass }} text-emerald-900">
                            Archivo MEMO <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="archivo_memo" name="archivo_memo" required
                               accept=".pdf,.doc,.docx,.png,.jpg,.jpeg"
                               class="block w-full rounded-lg border border-emerald-200 bg-white text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800">
                        <p class="mt-2 text-[11px] text-slate-600">PDF, Word o imagen. Máx. 10 MB. Si es PDF, no debe tener contraseña.</p>
                        @error('archivo_memo')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="observaciones_director" class="{{ $labelClass }}">Observaciones para el área de compra <span class="font-normal normal-case text-slate-400">(opcional)</span></label>
                        <textarea id="observaciones_director" name="observaciones_director" rows="2" maxlength="1000"
                                  placeholder="Comentarios adicionales…"
                                  class="{{ $textareaClass('observaciones_director') }}">{{ old('observaciones_director') }}</textarea>
                        @error('observaciones_director')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="foto_producto" class="{{ $labelClass }}">Foto del producto <span class="font-normal normal-case text-slate-400">(opcional)</span></label>
                        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4">
                            <input type="file" id="foto_producto" name="foto_producto" accept="image/jpeg,image/jpg,image/png,image/webp,image/gif"
                                   class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800">
                            <p class="mt-2 text-[11px] text-slate-500">JPG, PNG, WEBP o GIF. Máximo 5 MB.</p>
                            <div id="foto-preview-wrap" class="mt-3 hidden">
                                <p class="mb-1.5 text-[11px] font-medium text-slate-500">Vista previa</p>
                                <div class="inline-flex h-36 w-48 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                                    <img id="foto-preview" src="" alt="Vista previa" class="max-h-full max-w-full object-contain">
                                </div>
                            </div>
                        </div>
                        @error('foto_producto')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                    <a href="{{ route('director.dashboard') }}"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                        <i class="fas fa-paper-plane text-[10px]"></i>
                        Enviar a compra
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.getElementById('foto_producto')?.addEventListener('change', function () {
    const file = this.files[0];
    const wrap = document.getElementById('foto-preview-wrap');
    const img = document.getElementById('foto-preview');
    if (!file || !wrap || !img) return;
    if (!file.type.startsWith('image/')) {
        this.value = '';
        wrap.classList.add('hidden');
        return;
    }
    const reader = new FileReader();
    reader.onload = function (e) {
        img.src = e.target.result;
        wrap.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
});
</script>
@endsection
