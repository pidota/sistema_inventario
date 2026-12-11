@php
    extract(\App\View\RegistroDestinoVolver::fromRequest(request()));
@endphp
<div class="space-y-3">
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl px-5 py-4 shadow-lg text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.4em] text-slate-300">Inventario · Registro</p>
            <h1 class="text-xl md:text-2xl font-semibold mt-1.5">{{ $title ?? 'Nuevo Registro' }}</h1>
            <p class="mt-1 text-xs md:text-sm text-slate-300">Completa la información solicitada para crear el registro.</p>
        </div>
        <div class="flex items-center gap-2">
            <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/10 border border-white/20 text-xs">
                <i class="fas fa-shield-check text-slate-200"></i>
                <span>Datos protegidos</span>
            </div>
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 text-xs md:text-sm font-semibold text-slate-900 bg-white rounded-xl shadow-sm hover:bg-slate-100 transition-colors">
                <i class="fas fa-arrow-left"></i>
                {{ $backText }}
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm px-5 py-4">
        <div class="space-y-4">
