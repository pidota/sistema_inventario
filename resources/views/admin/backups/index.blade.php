@extends('layouts.admin')

@section('title', 'Respaldos de Base de Datos')

@section('content')
@php
    $totalBackups = count($backups ?? []);
@endphp

<div class="space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-database mr-1.5 text-slate-500 text-[10px]"></i>
                    Administración
                </div>
                <h1 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Respaldos de base de datos</h1>
                <p class="mt-1 max-w-2xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Copias de seguridad SQL: crear, subir, descargar, restaurar o eliminar archivos.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-archive text-[10px] opacity-80"></i>
                    {{ number_format($totalBackups, 0, ',', '.') }} archivos
                </span>
                <button type="button"
                        onclick="abrirModal('createModal')"
                        class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                    <i class="fas fa-plus text-[10px]"></i>
                    Crear respaldo
                </button>
                <button type="button"
                        onclick="abrirModal('uploadModal')"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-800 shadow-sm hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                    <i class="fas fa-upload text-[10px]"></i>
                    Subir respaldo
                </button>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <div class="flex items-start gap-2">
                <i class="fas fa-exclamation-circle mt-0.5 shrink-0 text-rose-600"></i>
                <div>
                    <p class="font-semibold">Errores de validación</p>
                    <ul class="mt-2 list-inside list-disc space-y-0.5 text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- Tabla --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-2.5 text-left font-semibold">Archivo</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Tamaño</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Creado</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Modificado</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($backups as $backup)
                        @php
                            $bytes = (int) ($backup['tamaño'] ?? 0);
                            $tamanoLabel = $bytes >= 1048576
                                ? number_format($bytes / 1048576, 2, ',', '.') . ' MB'
                                : number_format($bytes / 1024, 2, ',', '.') . ' KB';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-600">
                                        <i class="fas fa-file-alt text-xs"></i>
                                    </span>
                                    <span class="font-medium text-slate-900 break-all">{{ $backup['nombre'] }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums text-slate-700">{{ $tamanoLabel }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">{{ date('d/m/Y H:i', $backup['fecha_creacion']) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">{{ date('d/m/Y H:i', $backup['fecha_modificacion']) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.backups.download', $backup['nombre']) }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900"
                                       title="Descargar">
                                        <i class="fas fa-download text-xs"></i>
                                    </a>
                                    <button type="button"
                                            onclick="mostrarModalRestaurar(@js($backup['nombre']))"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 hover:bg-emerald-100"
                                            title="Restaurar">
                                        <i class="fas fa-undo text-xs"></i>
                                    </button>
                                    <button type="button"
                                            onclick="mostrarModalEliminar(@js($backup['nombre']))"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100"
                                            title="Eliminar">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center text-slate-500">
                                    <span class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <i class="fas fa-database text-lg"></i>
                                    </span>
                                    <h3 class="text-sm font-semibold text-slate-800">No hay respaldos</h3>
                                    <p class="mt-1 text-xs text-slate-500">Crea o sube tu primer archivo SQL de respaldo.</p>
                                    <button type="button"
                                            onclick="abrirModal('createModal')"
                                            class="mt-4 inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                                        <i class="fas fa-plus text-[10px]"></i> Crear respaldo
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal crear --}}
<div id="createModal" class="modal-backup fixed inset-0 z-50 hidden overflow-y-auto" aria-modal="true" role="dialog">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]" data-cerrar-modal></div>
        <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Crear respaldo</h3>
                    <p class="mt-1 text-xs text-slate-500">Genera un dump SQL de la base de datos actual.</p>
                </div>
                <button type="button" onclick="cerrarModal('createModal')" class="text-slate-400 hover:text-slate-600" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.backups.create') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="nombre_respaldo" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">
                        Nombre <span class="font-normal normal-case text-slate-400">(opcional)</span>
                    </label>
                    <input type="text"
                           id="nombre_respaldo"
                           name="nombre_respaldo"
                           placeholder="ej: antes_cambio_importante"
                           maxlength="100"
                           pattern="[a-zA-Z0-9_-]+"
                           class="block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                    <p class="mt-1 text-[11px] text-slate-500">Solo letras, números, guiones y guiones bajos.</p>
                    @error('nombre_respaldo')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-sky-800">
                    El archivo se guardará como <code class="rounded bg-white/60 px-1">backup_[nombre]_[fecha].sql</code>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="cerrarModal('createModal')"
                            class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        Crear respaldo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal subir --}}
<div id="uploadModal" class="modal-backup fixed inset-0 z-50 hidden overflow-y-auto" aria-modal="true" role="dialog">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]" data-cerrar-modal></div>
        <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Subir respaldo</h3>
                    <p class="mt-1 text-xs text-slate-500">Importa un archivo .sql existente al servidor.</p>
                </div>
                <button type="button" onclick="cerrarModal('uploadModal')" class="text-slate-400 hover:text-slate-600" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.backups.upload') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="backup_file" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">
                        Archivo SQL
                    </label>
                    <input type="file"
                           id="backup_file"
                           name="backup_file"
                           accept=".sql"
                           required
                           class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-slate-800 hover:file:bg-slate-200">
                    <p class="mt-1 text-[11px] text-slate-500">Tamaño máximo: 50 MB</p>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="cerrarModal('uploadModal')"
                            class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        Subir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal eliminar --}}
<div id="modalEliminar" class="modal-backup fixed inset-0 z-50 hidden overflow-y-auto" aria-modal="true" role="dialog">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]" data-cerrar-modal></div>
        <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-xl">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-600 ring-1 ring-amber-200">
                    <i class="fas fa-triangle-exclamation"></i>
                </span>
                <div class="min-w-0">
                    <h3 class="text-base font-semibold text-slate-900">Eliminar respaldo</h3>
                    <p class="mt-1 text-sm text-slate-600">¿Eliminar este archivo del servidor?</p>
                    <p class="mt-2 break-all text-xs font-mono text-slate-500" id="nombreArchivoEliminar"></p>
                    <p class="mt-2 text-xs font-medium text-rose-600">Esta acción no se puede deshacer.</p>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" onclick="cerrarModal('modalEliminar')"
                        class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancelar
                </button>
                <form id="formEliminar" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal restaurar --}}
<div id="modalRestaurar" class="modal-backup fixed inset-0 z-50 hidden overflow-y-auto" aria-modal="true" role="dialog">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]" data-cerrar-modal></div>
        <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-xl">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600 ring-1 ring-rose-200">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div class="min-w-0">
                    <h3 class="text-base font-semibold text-slate-900">Restaurar respaldo</h3>
                    <p class="mt-1 text-sm font-semibold text-slate-800">Reemplazará todos los datos actuales.</p>
                    <p class="mt-2 break-all text-xs font-mono text-slate-500" id="nombreArchivoRestaurar"></p>
                    <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                        Se creará un respaldo automático antes de restaurar.
                    </div>
                </div>
            </div>
            <form id="formRestaurar" method="POST" class="mt-4 space-y-4">
                @csrf
                <label class="flex items-start gap-2 cursor-pointer">
                    <input type="checkbox" name="confirmar" value="1" required
                           class="mt-0.5 h-4 w-4 rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                    <span class="text-sm text-slate-700">Confirmo que deseo restaurar este respaldo</span>
                </label>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="cerrarModal('modalRestaurar')"
                            class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                        Restaurar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const rutasBackup = {
    eliminar: @json(route('admin.backups.delete', ['filename' => '__FILENAME__'])),
    restaurar: @json(route('admin.backups.restore', ['filename' => '__FILENAME__'])),
};

function abrirModal(id) {
    document.getElementById(id)?.classList.remove('hidden');
}

function cerrarModal(id) {
    document.getElementById(id)?.classList.add('hidden');
}

function cerrarTodosModales() {
    document.querySelectorAll('.modal-backup').forEach((el) => el.classList.add('hidden'));
}

function mostrarModalEliminar(filename) {
    document.getElementById('nombreArchivoEliminar').textContent = filename;
    document.getElementById('formEliminar').action = rutasBackup.eliminar.replace('__FILENAME__', encodeURIComponent(filename));
    abrirModal('modalEliminar');
}

function mostrarModalRestaurar(filename) {
    document.getElementById('nombreArchivoRestaurar').textContent = filename;
    document.getElementById('formRestaurar').action = rutasBackup.restaurar.replace('__FILENAME__', encodeURIComponent(filename));
    const checkbox = document.querySelector('#formRestaurar input[name="confirmar"]');
    if (checkbox) checkbox.checked = false;
    abrirModal('modalRestaurar');
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.modal-backup [data-cerrar-modal]').forEach((overlay) => {
        overlay.addEventListener('click', cerrarTodosModales);
    });

    document.querySelectorAll('.modal-backup').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) cerrarTodosModales();
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') cerrarTodosModales();
    });
});
</script>
@endsection
