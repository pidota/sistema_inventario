@extends('layouts.admin')

@section('title', 'Crear Usuario')

@push('styles')
    @include('admin.usuarios.partials.select2-oficina-styles')
@endpush

@php
    $fld = 'mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20';
    $lbl = 'mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600';
    $secTitle = 'mb-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500';
@endphp

@section('content')
<div class="space-y-4 pb-2">
    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold flex items-center gap-2"><i class="fas fa-exclamation-circle"></i> Revisa antes de enviar</p>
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
                    <i class="fas fa-user-plus text-sm"></i>
                </span>
                <div>
                    <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">Usuarios</div>
                    <h1 class="mt-1.5 text-xl font-semibold leading-tight text-slate-900">Nuevo usuario</h1>
                    <p class="mt-0.5 text-xs text-slate-600 sm:text-sm">Completa los datos obligatorios marcados con *.</p>
                </div>
            </div>
            <a href="{{ route('users.index') }}"
               class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                <i class="fas fa-arrow-left text-[10px]"></i> Volver al listado
            </a>
        </div>

        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" id="create-user-form" class="px-4 py-4 sm:px-5 sm:py-5">
            @csrf

            <div class="space-y-6">
                {{-- Identificación --}}
                <section aria-labelledby="sec-ident">
                    <h2 id="sec-ident" class="{{ $secTitle }}">Identificación</h2>
                    <div class="grid grid-cols-1 gap-x-4 gap-y-2.5 md:grid-cols-3">
                        <div class="md:col-span-2">
                            <label for="name" class="{{ $lbl }}">Nombre completo <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Ej. Juan Pérez" required
                                   class="{{ $fld }} {{ $errors->has('name') ? 'border-red-300 ring-red-500/20' : '' }}">
                            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="rut_display" class="{{ $lbl }}">RUT <span class="text-red-500">*</span></label>
                            <input type="text" id="rut_display" value="" placeholder="12.345.678-9" required autocomplete="off"
                                   class="{{ $fld }} {{ $errors->has('rut') ? 'border-red-300 ring-red-500/20' : '' }}">
                            <input type="hidden" id="rut" name="rut" value="{{ old('rut') }}">
                            @error('rut')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                {{-- Acceso --}}
                <section aria-labelledby="sec-access">
                    <h2 id="sec-access" class="{{ $secTitle }}">Contacto y acceso</h2>
                    <div class="grid grid-cols-1 gap-x-4 gap-y-2.5 md:grid-cols-3">
                        <div>
                            <label for="email" class="{{ $lbl }}">Correo electrónico</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="correo@institucion.cl" autocomplete="email"
                                   class="{{ $fld }} {{ $errors->has('email') ? 'border-red-300 ring-red-500/20' : '' }}">
                            <p class="mt-1 text-[11px] text-slate-500">Opcional; si lo completas debe ser único.</p>
                            @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="password" class="{{ $lbl }}">Contraseña <span class="text-red-500">*</span></label>
                            <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres" required
                                   class="{{ $fld }} {{ $errors->has('password') ? 'border-red-300 ring-red-500/20' : '' }}">
                            @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="tipo_contrato" class="{{ $lbl }}">Tipo de contrato <span class="text-red-500">*</span></label>
                            <select id="tipo_contrato" name="tipo_contrato" required
                                    class="{{ $fld }} {{ $errors->has('tipo_contrato') ? 'border-red-300 ring-red-500/20' : '' }}">
                                <option value="">Seleccionar…</option>
                                <option value="planta" {{ old('tipo_contrato') == 'planta' ? 'selected' : '' }}>Planta</option>
                                <option value="contrata" {{ old('tipo_contrato') == 'contrata' ? 'selected' : '' }}>Contrata</option>
                                <option value="honorarios" {{ old('tipo_contrato') == 'honorarios' ? 'selected' : '' }}>Honorarios</option>
                                <option value="practica" {{ old('tipo_contrato') == 'practica' ? 'selected' : '' }}>Práctica</option>
                            </select>
                            @error('tipo_contrato')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                {{-- Organización --}}
                <section aria-labelledby="sec-org">
                    <h2 id="sec-org" class="{{ $secTitle }}">Organización</h2>
                    <div class="grid grid-cols-1 gap-x-4 gap-y-2.5 md:grid-cols-3">
                        <div>
                            <label for="cargo" class="{{ $lbl }}">Cargo</label>
                            <input type="text" id="cargo" name="cargo" value="{{ old('cargo') }}" placeholder="Opcional"
                                   class="{{ $fld }} {{ $errors->has('cargo') ? 'border-red-300 ring-red-500/20' : '' }}">
                            @error('cargo')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="departamento_id" class="{{ $lbl }}">Departamento</label>
                            <select id="departamento_id" name="departamento_id"
                                    class="{{ $fld }} {{ $errors->has('departamento_id') ? 'border-red-300 ring-red-500/20' : '' }}">
                                <option value="">Sin asignar</option>
                                @foreach($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}" {{ old('departamento_id') == $departamento->id ? 'selected' : '' }}>{{ $departamento->nombre }}</option>
                                @endforeach
                            </select>
                            @error('departamento_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="select2-oficina-wrap">
                            <label for="oficina_id" class="{{ $lbl }}">Oficina</label>
                            <select id="oficina_id" name="oficina_id"
                                    class="{{ $fld }} {{ $errors->has('oficina_id') ? 'border-red-300 ring-red-500/20' : '' }}">
                                <option value="">Sin asignar</option>
                                @foreach($oficinas as $oficina)
                                    <option value="{{ $oficina->id }}"
                                            data-departamento-id="{{ $oficina->departamento_id }}"
                                            {{ (string) old('oficina_id') === (string) $oficina->id ? 'selected' : '' }}>
                                        {{ $oficina->nombre }}{{ $oficina->departamento ? ' · '.$oficina->departamento->nombre : '' }}{{ filled($oficina->codigo) ? ' ('.$oficina->codigo.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-[11px] text-slate-500">Escribe el nombre (ej. Casino, Transito). Si elegiste departamento, solo se listan sus oficinas.</p>
                            @error('oficina_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                {{-- Roles --}}
                <section aria-labelledby="sec-roles">
                    <h2 id="sec-roles" class="{{ $secTitle }}">Roles en el sistema <span class="text-red-500">*</span></h2>
                    <div id="roles-form-box" class="rounded-xl border border-slate-200 bg-slate-50/80 p-4 max-w-3xl">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-stretch">
                            <div class="min-w-0 flex-1">
                                <select id="role-selector"
                                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                                    <option value="">Elegir rol…</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" data-color="{{ $role->color }}" data-icon="{{ $role->icono }}">
                                            {{ $role->etiqueta() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" id="add-role-btn"
                                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm hover:bg-slate-50">
                                <i class="fas fa-plus text-xs"></i> Agregar
                            </button>
                        </div>
                        <div id="roles-list" class="mt-2 flex min-h-[1.25rem] flex-wrap gap-1.5" aria-live="polite"></div>
                        <p id="roles-empty-hint" class="mt-1.5 text-[11px] leading-snug text-slate-500">Añade uno o más roles con el botón Agregar.</p>
                        @error('roles')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </section>

                {{-- Firma + acciones --}}
                <div class="flex flex-col gap-4 border-t border-slate-100 pt-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="w-full max-w-xs">
                        <label class="{{ $lbl }}">Firma digital <span class="font-normal normal-case text-slate-400">(opcional)</span></label>
                        <div class="overflow-hidden rounded-lg border border-dashed border-slate-300 bg-slate-50">
                            <div class="signature-preview hidden px-3 py-2" id="signature-preview">
                                <img id="signature-image" src="" alt="" class="mx-auto max-h-10 rounded border border-slate-200 object-contain">
                                <button type="button" id="remove-signature" class="mt-2 w-full rounded-lg bg-rose-600 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Quitar archivo</button>
                            </div>
                            <div class="signature-upload-area cursor-pointer px-2 py-2 text-center transition hover:bg-slate-100/80" id="signature-upload-area">
                                <svg class="mx-auto h-6 w-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="mt-0.5 text-[11px] font-medium text-slate-600">Subir imagen</p>
                                <p class="text-[10px] leading-tight text-slate-400">PNG/JPG · 2&nbsp;MB</p>
                                <input type="file" class="hidden" id="firma" name="firma" accept="image/png,image/jpeg,image/jpg,image/gif,image/bmp,image/webp">
                            </div>
                        </div>
                        @error('firma')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex w-full shrink-0 flex-col gap-2 sm:w-auto sm:flex-row sm:justify-end">
                        <a href="{{ route('users.index') }}" class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Cancelar
                        </a>
                        <button type="submit" class="inline-flex h-9 items-center justify-center gap-2 rounded-lg bg-slate-900 px-5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                            <i class="fas fa-check text-xs"></i> Crear usuario
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
@include('admin.usuarios.partials.select2-oficina-scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rutDisplay = document.getElementById('rut_display');
    const rutHidden = document.getElementById('rut');

    function limpiarRut(valor) {
        return String(valor).replace(/[^0-9kK]/g, '').toUpperCase();
    }

    function normalizarRut(limpio) {
        if (limpio.length <= 1) return limpio;
        return limpio.slice(0, -1) + '-' + limpio.slice(-1);
    }

    function formatearRutConPuntos(limpio) {
        if (limpio.length <= 1) return limpio;
        const cuerpo = limpio.slice(0, -1);
        const dv = limpio.slice(-1);
        const invertido = cuerpo.split('').reverse().join('');
        const partes = invertido.match(/.{1,3}/g) || [];
        const cuerpoConPuntos = partes.join('.').split('').reverse().join('');
        return cuerpoConPuntos + '-' + dv;
    }

    function sincronizarRutVisual() {
        const limpio = limpiarRut(rutDisplay.value);
        rutHidden.value = normalizarRut(limpio);
        rutDisplay.value = formatearRutConPuntos(limpio);
    }

    rutDisplay.addEventListener('input', sincronizarRutVisual);

    if (rutHidden.value) {
        rutDisplay.value = formatearRutConPuntos(limpiarRut(rutHidden.value));
    }

    const rolesList = document.getElementById('roles-list');
    const roleSelector = document.getElementById('role-selector');
    const addRoleBtn = document.getElementById('add-role-btn');
    const rolesEmptyHint = document.getElementById('roles-empty-hint');
    let selectedRoles = [];

    function syncRolesHint() {
        if (rolesEmptyHint) rolesEmptyHint.style.display = selectedRoles.length ? 'none' : 'block';
    }

    function addRole() {
        const selectedOption = roleSelector.options[roleSelector.selectedIndex];
        if (!selectedOption.value) return;

        const roleId = selectedOption.value;
        const roleName = selectedOption.text;
        const roleColor = selectedOption.dataset.color;
        const roleIcon = selectedOption.dataset.icon;

        if (selectedRoles.includes(roleId)) {
            alert('Este rol ya está agregado');
            return;
        }

        selectedRoles.push(roleId);

        const roleBadge = document.createElement('div');
        roleBadge.className = 'inline-block';
        roleBadge.innerHTML = `
            <span class="inline-flex items-center gap-1 rounded-full border border-black/10 px-2.5 py-1 text-xs font-medium text-white shadow-sm" style="background-color: ${roleColor};">
                <i class="${roleIcon} text-[10px] opacity-95"></i>
                ${roleName}
                <button type="button" class="ml-0.5 rounded-full p-0.5 hover:bg-black/15" onclick="removeRole('${roleId}', this.parentElement.parentElement)" aria-label="Quitar rol">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </span>`;

        rolesList.appendChild(roleBadge);
        syncRolesHint();
        updateRolesInput();
        roleSelector.value = '';
    }

    window.removeRole = function(roleId, badgeElement) {
        selectedRoles = selectedRoles.filter(id => id !== roleId);
        badgeElement.remove();
        syncRolesHint();
        updateRolesInput();
    };

    function updateRolesInput() {
        const box = document.getElementById('roles-form-box');
        if (!box) return;
        box.querySelectorAll('input[name="roles[]"]').forEach(el => el.remove());
        selectedRoles.forEach(roleId => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'roles[]';
            input.value = roleId;
            box.appendChild(input);
        });
    }

    syncRolesHint();
    addRoleBtn.addEventListener('click', addRole);
    roleSelector.addEventListener('change', function() { if (this.value) addRole(); });

    const signatureInput = document.getElementById('firma');
    const signaturePreview = document.getElementById('signature-preview');
    const signatureImage = document.getElementById('signature-image');
    const signatureUploadArea = document.getElementById('signature-upload-area');
    document.getElementById('remove-signature').addEventListener('click', function() {
        signatureInput.value = '';
        signaturePreview.classList.add('hidden');
        signatureUploadArea.classList.remove('hidden');
    });

    signatureUploadArea.addEventListener('click', () => signatureInput.click());

    signatureInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const allowed = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/bmp', 'image/webp'];
        if (!allowed.includes(file.type)) {
            alert('Usa PNG, JPG, JPEG, GIF, BMP o WEBP.');
            this.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            alert('El archivo supera 2 MB.');
            this.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(ev) {
            signatureImage.src = ev.target.result;
            signaturePreview.classList.remove('hidden');
            signatureUploadArea.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('create-user-form').addEventListener('submit', function(e) {
        const errors = [];
        if (!document.getElementById('name').value.trim()) errors.push('El nombre es requerido');
        sincronizarRutVisual();
        if (!rutHidden.value.trim()) errors.push('El RUT es requerido');
        const pwd = document.getElementById('password').value;
        if (!pwd) errors.push('La contraseña es requerida');
        else if (pwd.length < 6) errors.push('La contraseña debe tener al menos 6 caracteres');
        if (!document.getElementById('tipo_contrato').value) errors.push('Selecciona el tipo de contrato');
        if (selectedRoles.length === 0) errors.push('Debes seleccionar al menos un rol');
        if (errors.length) {
            e.preventDefault();
            alert(errors.join('\n'));
        }
    });
});
</script>
@endsection
