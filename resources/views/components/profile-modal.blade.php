<!-- Modal de Perfil -->
<div id="modalPerfil" class="fixed inset-0 bg-black/50 z-[9999] hidden" onclick="closeProfileModal()">
    <div class="flex items-center justify-center min-h-screen p-3 sm:p-4">
        <div class="bg-white rounded-xl shadow-xl border border-slate-200 overflow-hidden w-full max-w-3xl max-h-[92vh] overflow-y-auto"
            onclick="event.stopPropagation()">
            {{-- Header --}}
            <div class="border-b border-slate-200 bg-slate-50 px-3 py-2.5 sm:px-4 sm:py-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 shrink-0 bg-slate-200 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-slate-600 text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <h5 class="text-sm font-semibold text-slate-900 leading-tight">Mi Perfil</h5>
                            <p class="text-[11px] text-slate-500 leading-snug">Información personal y configuración</p>
                        </div>
                    </div>
                    <button type="button" class="shrink-0 p-1 text-slate-400 hover:text-slate-600 rounded"
                        onclick="closeProfileModal()" aria-label="Cerrar">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            </div>

            {{-- Cuerpo --}}
            <div class="p-3 sm:p-4 bg-white space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 items-start">
                    {{-- Información personal --}}
                    <section class="rounded-lg border border-slate-200">
                        <header class="px-3 py-1.5 border-b border-slate-100 bg-slate-50 flex items-center gap-1.5 rounded-t-lg">
                            <i class="fas fa-id-card text-blue-600 text-xs"></i>
                            <h6 class="text-xs font-semibold text-slate-900">Información Personal</h6>
                        </header>
                        <dl class="px-3 py-2 text-xs divide-y divide-slate-100">
                            <div class="flex justify-between gap-2 py-1.5">
                                <dt class="text-slate-500 shrink-0">Nombre</dt>
                                <dd class="font-medium text-slate-900 text-right truncate">{{ auth()->user()->name }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 py-1.5">
                                <dt class="text-slate-500 shrink-0">RUT</dt>
                                <dd class="font-medium text-slate-900 text-right">{{ auth()->user()->rut }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 py-1.5">
                                <dt class="text-slate-500 shrink-0">Correo</dt>
                                <dd class="font-medium text-right min-w-0">
                                    @if (filled(auth()->user()->email))
                                        <a href="mailto:{{ auth()->user()->email }}"
                                            class="text-blue-600 hover:underline break-all">{{ auth()->user()->email }}</a>
                                    @else
                                        <span class="text-slate-400">Sin correo</span>
                                    @endif
                                </dd>
                            </div>
                            <div class="flex justify-between gap-2 py-1.5">
                                <dt class="text-slate-500 shrink-0">Contrato</dt>
                                <dd class="font-medium text-slate-900 text-right">{{ ucfirst(auth()->user()->tipo_contrato ?? '—') }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 py-1.5">
                                <dt class="text-slate-500 shrink-0">Cargo</dt>
                                <dd class="font-medium text-slate-900 text-right truncate">{{ auth()->user()->cargo ?? '—' }}</dd>
                            </div>
                            <div class="py-1.5">
                                <dt class="text-slate-500 mb-1">Roles</dt>
                                <dd class="flex flex-wrap gap-1">
                                    @forelse (auth()->user()->getActiveRoles() as $role)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium text-white"
                                            style="background-color: {{ $role->color }};">
                                            {{ ucfirst(str_replace('_', ' ', $role->nombre)) }}
                                        </span>
                                    @empty
                                        <span class="text-[10px] text-slate-400">Sin roles</span>
                                    @endforelse
                                </dd>
                            </div>
                        </dl>
                    </section>

                    {{-- Ubicación --}}
                    <section class="rounded-lg border border-slate-200">
                        <header class="px-3 py-1.5 border-b border-slate-100 bg-slate-50 flex items-center gap-1.5 rounded-t-lg">
                            <i class="fas fa-building text-emerald-600 text-xs"></i>
                            <h6 class="text-xs font-semibold text-slate-900">Ubicación</h6>
                        </header>
                        <dl class="px-3 py-2 text-xs divide-y divide-slate-100">
                            <div class="flex justify-between gap-2 py-1.5">
                                <dt class="text-slate-500 shrink-0">Departamento</dt>
                                <dd class="font-medium text-slate-900 text-right truncate">{{ auth()->user()->departamento->nombre ?? 'Sin asignar' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 py-1.5">
                                <dt class="text-slate-500 shrink-0">Oficina</dt>
                                <dd class="font-medium text-slate-900 text-right truncate">{{ auth()->user()->oficina->nombre ?? 'Sin asignar' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2 py-1.5">
                                <dt class="text-slate-500 shrink-0">Desde</dt>
                                <dd class="font-medium text-slate-900 text-right">{{ auth()->user()->created_at->format('d/m/Y') }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 items-start">
                    {{-- Firma digital --}}
                    <section class="rounded-lg border border-slate-200 flex flex-col">
                        <header class="px-3 py-1.5 border-b border-slate-100 bg-slate-50 flex items-center gap-1.5 rounded-t-lg shrink-0">
                            <i class="fas fa-signature text-purple-600 text-xs"></i>
                            <h6 class="text-xs font-semibold text-slate-900">Firma Digital</h6>
                        </header>
                        <div class="px-3 py-2 flex flex-col gap-2 min-h-0">
                            <div id="firmaPerfilVista" class="{{ auth()->user()->firma ? '' : 'hidden' }} text-center">
                                <p class="text-[11px] text-slate-500 mb-1">Tu firma:</p>
                                <div class="mx-auto w-36 h-14 flex items-center justify-center border border-slate-200 rounded bg-slate-50 overflow-hidden p-1">
                                    <img id="firmaPerfilImg"
                                        src="{{ auth()->user()->firma ? asset('storage/firmas/' . auth()->user()->firma) : '' }}"
                                        alt="Firma de {{ auth()->user()->name }}"
                                        class="max-w-full max-h-full w-auto h-auto object-contain">
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1">Para autorizar solicitudes de baja y similares.</p>
                            </div>

                            <div id="firmaPerfilEmpty" class="{{ auth()->user()->firma ? 'hidden' : '' }} text-center py-1">
                                <i class="fas fa-pen-nib text-slate-300 text-lg mb-1"></i>
                                <p class="text-xs font-medium text-slate-700">Sin firma digital</p>
                                <p class="text-[10px] text-slate-500 mt-0.5">PNG/JPG, máx. 2 MB.</p>
                            </div>

                            <form id="uploadFirmaForm" class="space-y-2 shrink-0" enctype="multipart/form-data">
                                @csrf
                                <div>
                                    <label for="firma_archivo" class="block text-[11px] font-medium text-slate-600 mb-1">
                                        {{ auth()->user()->firma ? 'Reemplazar firma' : 'Subir firma' }}
                                    </label>
                                    <input id="firma_archivo" type="file" name="firma"
                                        accept=".jpg,.jpeg,.png,.gif,.bmp,.webp,image/*" required
                                        class="block w-full text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[11px] file:font-medium file:bg-purple-50 file:text-purple-700">
                                </div>
                                <button type="submit" id="submitFirmaBtn"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold rounded-lg shadow-sm disabled:opacity-60 disabled:cursor-not-allowed"
                                    style="background-color:#7c3aed;color:#fff;border:1px solid #6d28d9;">
                                    <i class="fas fa-upload text-[10px]" style="color:#fff;"></i>
                                    <span class="firma-submit-text" style="color:#fff;">Guardar firma digital</span>
                                    <span class="firma-loading-text hidden" style="color:#fff;">Guardando…</span>
                                </button>
                            </form>
                            <div id="firmaMessage" class="hidden"></div>
                        </div>
                    </section>

                    {{-- Seguridad --}}
                    <section class="rounded-lg border border-slate-200">
                        <header class="px-3 py-1.5 border-b border-slate-100 bg-slate-50 flex items-center gap-1.5 rounded-t-lg">
                            <i class="fas fa-lock text-rose-600 text-xs"></i>
                            <h6 class="text-xs font-semibold text-slate-900">Seguridad</h6>
                        </header>
                        <div class="px-3 py-2">
                            <form method="POST" action="{{ route('cambiar.password') }}" class="space-y-2" id="changePasswordForm">
                                @csrf
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-600 mb-0.5">Contraseña actual</label>
                                    <input type="password" name="password_actual" required
                                        class="w-full px-2 py-1.5 text-xs border border-slate-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[11px] font-medium text-slate-600 mb-0.5">Nueva</label>
                                        <input type="password" name="password_nueva" required
                                            class="w-full px-2 py-1.5 text-xs border border-slate-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-medium text-slate-600 mb-0.5">Confirmar</label>
                                        <input type="password" name="password_nueva_confirmation" required
                                            class="w-full px-2 py-1.5 text-xs border border-slate-300 rounded-md focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                                <div class="flex justify-end gap-2 pt-1">
                                    <button type="button"
                                        class="px-2.5 py-1 text-[11px] font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-md"
                                        onclick="closeProfileModal()">
                                        Cancelar
                                    </button>
                                    <button type="submit"
                                        class="px-2.5 py-1 text-[11px] font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-md"
                                        id="submitPasswordBtn">
                                        <span class="submit-text">Cambiar</span>
                                        <span class="loading-text hidden">…</span>
                                    </button>
                                </div>
                            </form>
                            <div id="passwordMessage" class="mt-2 hidden"></div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('changePasswordForm');
        const submitBtn = document.getElementById('submitPasswordBtn');
        const messageDiv = document.getElementById('passwordMessage');

        const firmaForm = document.getElementById('uploadFirmaForm');
        const firmaBtn = document.getElementById('submitFirmaBtn');
        const firmaMessageDiv = document.getElementById('firmaMessage');
        const firmaVista = document.getElementById('firmaPerfilVista');
        const firmaEmpty = document.getElementById('firmaPerfilEmpty');
        const firmaImg = document.getElementById('firmaPerfilImg');

        if (firmaForm && firmaBtn) {
            const firmaSubmitText = firmaBtn.querySelector('.firma-submit-text');
            const firmaLoadingText = firmaBtn.querySelector('.firma-loading-text');

            firmaForm.addEventListener('submit', function(e) {
                e.preventDefault();

                firmaBtn.disabled = true;
                if (firmaSubmitText) firmaSubmitText.classList.add('hidden');
                if (firmaLoadingText) firmaLoadingText.classList.remove('hidden');
                if (firmaMessageDiv) firmaMessageDiv.classList.add('hidden');

                const formData = new FormData(firmaForm);

                fetch("{{ route('perfil.firma') }}", {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    })
                    .then(async (response) => {
                        const data = await response.json().catch(() => null);
                        if (!data) {
                            throw new Error('Invalid JSON');
                        }
                        return {
                            ok: response.ok,
                            data
                        };
                    })
                    .then(({
                        ok,
                        data
                    }) => {
                        if (!firmaMessageDiv) {
                            return;
                        }
                        if (ok && data.success) {
                            firmaMessageDiv.innerHTML = `
                        <div class="rounded-md bg-green-50 border border-green-200 px-2 py-1.5">
                            <p class="text-[11px] text-green-800">${data.message}</p>
                        </div>
                    `;
                            firmaMessageDiv.classList.remove('hidden');

                            if (firmaImg && data.firma_url) {
                                firmaImg.src = data.firma_url + '?t=' + Date.now();
                            }
                            if (firmaVista) firmaVista.classList.remove('hidden');
                            if (firmaEmpty) firmaEmpty.classList.add('hidden');

                            firmaForm.reset();
                        } else {
                            const msg = (data && data.message) ? data.message :
                                'No se pudo guardar la firma.';
                            firmaMessageDiv.innerHTML = `
                        <div class="rounded-md bg-red-50 border border-red-200 px-2 py-1.5">
                            <p class="text-[11px] text-red-800">${msg}</p>
                        </div>
                    `;
                            firmaMessageDiv.classList.remove('hidden');
                        }
                    })
                    .catch(() => {
                        if (!firmaMessageDiv) {
                            return;
                        }
                        firmaMessageDiv.innerHTML = `
                    <div class="rounded-md bg-red-50 border border-red-200 px-2 py-1.5">
                        <p class="text-[11px] text-red-800">Error al guardar la firma. Inténtalo de nuevo.</p>
                    </div>
                `;
                        firmaMessageDiv.classList.remove('hidden');
                    })
                    .finally(() => {
                        firmaBtn.disabled = false;
                        if (firmaSubmitText) firmaSubmitText.classList.remove('hidden');
                        if (firmaLoadingText) firmaLoadingText.classList.add('hidden');
                    });
            });
        }

        if (form && submitBtn && messageDiv) {
            const submitText = submitBtn.querySelector('.submit-text');
            const loadingText = submitBtn.querySelector('.loading-text');
            if (submitText && loadingText) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    submitBtn.disabled = true;
                    submitText.classList.add('hidden');
                    loadingText.classList.remove('hidden');
                    messageDiv.classList.add('hidden');

                    const formData = new FormData(form);

                    fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                messageDiv.innerHTML = `
                        <div class="rounded-md bg-green-50 border border-green-200 px-2 py-1.5">
                            <p class="text-[11px] text-green-800">${data.message}</p>
                        </div>
                    `;
                                messageDiv.classList.remove('hidden');
                                form.reset();
                                setTimeout(() => {
                                    closeProfileModal();
                                }, 2000);
                            } else {
                                messageDiv.innerHTML = `
                        <div class="rounded-md bg-red-50 border border-red-200 px-2 py-1.5">
                            <p class="text-[11px] text-red-800">${data.message}</p>
                        </div>
                    `;
                                messageDiv.classList.remove('hidden');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            messageDiv.innerHTML = `
                    <div class="rounded-md bg-red-50 border border-red-200 px-2 py-1.5">
                        <p class="text-[11px] text-red-800">Error al cambiar la contraseña. Inténtalo de nuevo.</p>
                    </div>
                `;
                            messageDiv.classList.remove('hidden');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitText.classList.remove('hidden');
                            loadingText.classList.add('hidden');
                        });
                });
            }
        }
    });
</script>
