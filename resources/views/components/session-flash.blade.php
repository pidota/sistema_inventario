@if(session('success'))
    <div id="flash-success" data-flash-auto-dismiss class="app-flash-message mb-4 flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
        <i class="fas fa-check-circle shrink-0 text-emerald-600" aria-hidden="true"></i>
        <span class="min-w-0 flex-1">{{ session('success') }}</span>
        <button type="button" onclick="window.dismissAppFlash(this.closest('[data-flash-auto-dismiss]'))" class="shrink-0 rounded-md p-1 text-emerald-600 hover:bg-emerald-100/80 hover:text-emerald-800" aria-label="Cerrar aviso">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
@endif
@if(session('error'))
    <div id="flash-error" data-flash-auto-dismiss class="app-flash-message mb-4 flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
        <i class="fas fa-exclamation-circle shrink-0 text-red-600" aria-hidden="true"></i>
        <span class="min-w-0 flex-1">{{ session('error') }}</span>
        <button type="button" onclick="window.dismissAppFlash(this.closest('[data-flash-auto-dismiss]'))" class="shrink-0 rounded-md p-1 text-red-600 hover:bg-red-100/80 hover:text-red-800" aria-label="Cerrar aviso">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
@endif
@if(session('info'))
    <div id="flash-info" data-flash-auto-dismiss class="app-flash-message mb-4 flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
        <i class="fas fa-info-circle shrink-0 text-blue-600" aria-hidden="true"></i>
        <span class="min-w-0 flex-1">{{ session('info') }}</span>
        <button type="button" onclick="window.dismissAppFlash(this.closest('[data-flash-auto-dismiss]'))" class="shrink-0 rounded-md p-1 text-blue-600 hover:bg-blue-100/80 hover:text-blue-800" aria-label="Cerrar aviso">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
@endif
