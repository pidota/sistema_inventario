@php
    $soloEstadoFisico = $solo_estado_fisico ?? false;
    $estadoOculto = old('estado', $estado ?? 'pendiente_decreto_alta');
@endphp

@if($soloEstadoFisico)
    <input type="hidden" name="estado" id="estado" value="{{ $estadoOculto }}">
    <div class="max-w-xs">
        <label class="form-label" for="estado_fisico">Estado físico</label>
        <select id="estado_fisico" name="estado_fisico" class="form-select">
            <option value="bueno" @selected(old('estado_fisico', $estado_fisico ?? 'bueno') === 'bueno')>Bueno</option>
            <option value="regular" @selected(old('estado_fisico', $estado_fisico ?? 'bueno') === 'regular')>Regular</option>
            <option value="malo" @selected(old('estado_fisico', $estado_fisico ?? 'bueno') === 'malo')>Malo</option>
        </select>
        <p class="form-help mt-1">Condición material del bien al momento del registro.</p>
    </div>
    @error('estado_fisico')
        <p class="form-error">{{ $message }}</p>
    @enderror
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <div>
        <label class="form-label" for="estado">Estado</label>
        @include('inventario.productos.partials.select_estado_operativo', [
            'estadoSeleccionado' => old('estado', $estado ?? 'pendiente_decreto_alta'),
            'claseSelect' => 'form-select',
            'soloManuales' => true,
        ])
        <p class="form-help mt-1">Para ingresos nuevos se recomienda <strong>Pendiente decreto alta</strong> hasta formalizar el decreto.</p>
    </div>
    @if(($mostrar_estado_fisico ?? false))
        <div>
            <label class="form-label" for="estado_fisico">Estado físico</label>
            <select id="estado_fisico" name="estado_fisico" class="form-select">
                <option value="bueno" @selected(old('estado_fisico', $estado_fisico ?? 'bueno') === 'bueno')>Bueno</option>
                <option value="regular" @selected(old('estado_fisico', $estado_fisico ?? 'bueno') === 'regular')>Regular</option>
                <option value="malo" @selected(old('estado_fisico', $estado_fisico ?? 'bueno') === 'malo')>Malo</option>
            </select>
        </div>
    @endif
    <div>
        <label class="form-label" for="fecha_adquisicion">Fecha de adquisición</label>
        <input type="date" id="fecha_adquisicion" name="fecha_adquisicion" class="form-input" value="{{ old('fecha_adquisicion', $fecha_adquisicion ?? '') }}">
        <p id="hint-fecha-adquisicion" class="form-help mt-1">Si eliges orden de compra con fecha y dejas esto vacío, se usará la fecha de la orden para calcular el vencimiento (cuando la categoría tenga vida útil).</p>
    </div>
    <div id="wrapper-fecha-vencimiento-tangible">
        <label class="form-label" for="fecha_vencimiento">Fecha de vencimiento</label>
        <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" class="form-input" value="{{ old('fecha_vencimiento', $fecha_vencimiento ?? '') }}" autocomplete="off">
        <p id="hint-vencimiento-categoria" class="form-help mt-1 text-slate-600 hidden" role="status"></p>
        <p id="hint-fungible-sin-vencimiento" class="form-help mt-1 text-amber-800 hidden rounded-lg border border-amber-200 bg-amber-50 px-2 py-1.5">
            Los bienes fungibles (consumo) no llevan fecha de vencimiento patrimonial.
        </p>
    </div>
</div>
@error('estado')
    <p class="form-error">{{ $message }}</p>
@enderror
@error('estado_fisico')
    <p class="form-error">{{ $message }}</p>
@enderror
@error('fecha_adquisicion')
    <p class="form-error">{{ $message }}</p>
@enderror
@error('fecha_vencimiento')
    <p class="form-error">{{ $message }}</p>
@enderror
@endif

@if(! $soloEstadoFisico)
@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fecAdq = document.getElementById('fecha_adquisicion');
    const fecVen = document.getElementById('fecha_vencimiento');
    const catSel = document.getElementById('categoria_id');
    const ordenSel = document.getElementById('orden_compra_id');
    const fungibleSel = document.getElementById('es_fungible');
    const hint = document.getElementById('hint-vencimiento-categoria');
    const hintFungible = document.getElementById('hint-fungible-sin-vencimiento');
    const hintAdq = document.getElementById('hint-fecha-adquisicion');
    const wrapperVen = document.getElementById('wrapper-fecha-vencimiento-tangible');
    if (!fecVen || !hint) return;

    const esFungible = () => fungibleSel && fungibleSel.value === '1';

    function vidaUtilMesesDesdeCategoria() {
        if (!catSel) return 0;
        const opt = catSel.options[catSel.selectedIndex];
        if (!opt || !opt.value) return 0;
        const m = parseInt(String(opt.getAttribute('data-vida-util-meses') || ''), 10);
        return Number.isFinite(m) && m > 0 ? m : 0;
    }

    function fechaBaseAdquisicion() {
        if (fecAdq && fecAdq.value) return fecAdq.value;
        if (!ordenSel || !ordenSel.value) return '';
        const opt = ordenSel.options[ordenSel.selectedIndex];
        return opt ? (opt.getAttribute('data-fecha-iso') || '') : '';
    }

    function sumarMesesIso(isoDate, meses) {
        const d = new Date(isoDate + 'T12:00:00');
        if (Number.isNaN(d.getTime())) return '';
        d.setMonth(d.getMonth() + meses);
        const y = d.getFullYear();
        const mo = String(d.getMonth() + 1).padStart(2, '0');
        const da = String(d.getDate()).padStart(2, '0');
        return y + '-' + mo + '-' + da;
    }

    function syncVencimientoDesdeCategoria() {
        if (esFungible()) {
            if (wrapperVen) wrapperVen.classList.add('opacity-60');
            fecVen.value = '';
            fecVen.readOnly = true;
            fecVen.classList.add('bg-slate-100', 'cursor-not-allowed');
            hint.classList.add('hidden');
            if (hintFungible) hintFungible.classList.remove('hidden');
            if (hintAdq) {
                hintAdq.textContent = 'Opcional: fecha de compra o recepción del consumible (no calcula vencimiento).';
            }
            return;
        }

        if (wrapperVen) wrapperVen.classList.remove('opacity-60');
        if (hintFungible) hintFungible.classList.add('hidden');
        if (hintAdq) {
            hintAdq.textContent = 'Si eliges orden de compra con fecha y dejas esto vacío, se usará la fecha de la orden para calcular el vencimiento (cuando la categoría tenga vida útil).';
        }

        const meses = vidaUtilMesesDesdeCategoria();
        const base = fechaBaseAdquisicion();
        hint.classList.remove('hidden');
        if (meses > 0 && base) {
            fecVen.value = sumarMesesIso(base, meses);
            fecVen.readOnly = true;
            fecVen.classList.add('bg-slate-100', 'cursor-not-allowed');
            hint.textContent = 'Calculado automáticamente: fecha de adquisición (o fecha de la orden) + ' + meses + ' meses según la categoría.';
        } else if (meses > 0 && !base) {
            fecVen.readOnly = false;
            fecVen.classList.remove('bg-slate-100', 'cursor-not-allowed');
            fecVen.value = '';
            hint.textContent = 'Indica la fecha de adquisición o elige una orden con fecha para calcular el vencimiento con la vida útil de la categoría.';
        } else {
            fecVen.readOnly = false;
            fecVen.classList.remove('bg-slate-100', 'cursor-not-allowed');
            hint.textContent = 'La categoría no tiene vida útil en meses: indica la fecha de vencimiento manualmente (garantía / fin de vida útil).';
        }
    }

    syncVencimientoDesdeCategoria();
    if (fecAdq) fecAdq.addEventListener('change', syncVencimientoDesdeCategoria);
    if (catSel) catSel.addEventListener('change', syncVencimientoDesdeCategoria);
    if (fungibleSel) fungibleSel.addEventListener('change', syncVencimientoDesdeCategoria);
    if (ordenSel) ordenSel.addEventListener('change', syncVencimientoDesdeCategoria);
    if (window.jQuery) {
        window.jQuery(ordenSel).on('change.select2', syncVencimientoDesdeCategoria);
    }
});
</script>
@endpush
@endonce
@endif
