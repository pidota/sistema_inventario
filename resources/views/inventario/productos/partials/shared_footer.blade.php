@php
    extract(\App\View\RegistroDestinoVolver::fromRequest(request()));
@endphp
<section class="form-section">
    <div class="px-4 py-3 flex flex-col md:flex-row md:items-center md:justify-end gap-2">
        <a href="{{ $backUrl }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs md:text-sm font-semibold transition-colors">
            <i class="fas fa-arrow-left"></i>
            Cancelar
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-700 text-xs md:text-sm font-semibold transition-colors shadow">
            <i class="fas fa-save"></i>
            Guardar registro
        </button>
    </div>
</section>
