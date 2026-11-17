<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-user-pen text-indigo-600 me-2"></i> <span x-text="currentLang === 'es' ? 'Editar Inquilino' : 'Edit Tenant'">Editar Inquilino</span> — {{ $tenant->full_name }}
                </h2>
                <p class="text-muted small mb-0" x-text="currentLang === 'es' ? 'Actualizar información de contacto y credenciales de acceso' : 'Update contact records and access credentials'">
                    Actualizar información de contacto y credenciales de acceso
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tenants.show', $tenant) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <i class="fa-solid fa-eye me-1"></i> <span x-text="currentLang === 'es' ? 'Ver Expediente' : 'View File'">Ver Expediente</span>
                </a>
                <a href="{{ route('tenants.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ copied: false }">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <!-- Active Portal Credentials Banner -->
            <div class="rounded-3 overflow-hidden mb-4" style="border: 1px solid #a7f3d0;">
                <div class="px-3 py-2 d-flex justify-content-between align-items-center" style="background: #f0fdf4; border-bottom: 1px solid #a7f3d0;">
                    <span class="small fw-bold" style="color: #065f46;">
                        <i class="fa-solid fa-id-badge me-1" style="color: #10b981;"></i>
                        <span x-text="currentLang === 'es' ? 'Credencial de Acceso al Portal' : 'Portal Access Credential'">Credencial de Acceso al Portal</span>
                    </span>
                    <span class="rounded-pill px-2 fw-bold" style="background: #10b981; color: #fff; font-size: 0.65rem; letter-spacing: 0.05em;"><x-tr es="USUARIO = CONTRASEÑA" en="USERNAME = PASSWORD" /></span>
                </div>
                <div class="px-3 py-2 bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <span class="text-muted d-block" style="font-size: 0.7rem;" x-text="currentLang === 'es' ? 'Código actual de acceso:' : 'Current access code:'">Código actual:</span>
                        <span class="fw-bold font-monospace fs-5 text-dark">{{ $tenant->portal_code ?? $tenant->id }}</span>
                        <span class="text-muted small ms-1">→ {{ url('/tenant/'.($tenant->portal_code ?? $tenant->id)) }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ url('/tenant/'.($tenant->portal_code ?? $tenant->id)) }}" target="_blank"
                           class="btn btn-sm rounded-pill px-3 fw-semibold text-white"
                           style="background: #4f46e5; border: none; font-size: 0.78rem;">
                            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>
                            <span x-text="currentLang === 'es' ? 'Abrir Portal' : 'Open Portal'">Abrir</span>
                        </a>
                        <button type="button"
                                @click="navigator.clipboard.writeText('{{ $tenant->portal_code ?? $tenant->id }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                class="btn btn-sm rounded-pill px-3 fw-semibold"
                                style="background: #f1f5f9; border: 1px solid #e2e8f0; font-size: 0.78rem;">
                            <i class="fa-regular" :class="copied ? 'fa-check text-success' : 'fa-copy'"></i>
                            <span x-text="copied ? '¡Copiado!' : 'Copiar'">Copiar</span>
                        </button>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('tenants.update', $tenant) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Nombre(s)' : 'First Name'">Nombre(s)</span> <span class="text-danger">*</span></label>
                        <input name="first_name" value="{{ old('first_name', $tenant->first_name) }}" class="form-control rounded-3 @error('first_name') is-invalid @enderror" required>
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Apellido(s)' : 'Last Name'">Apellido(s)</span> <span class="text-danger">*</span></label>
                        <input name="last_name" value="{{ old('last_name', $tenant->last_name) }}" class="form-control rounded-3 @error('last_name') is-invalid @enderror" required>
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-7">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Correo Electrónico' : 'Email Address'">Correo Electrónico</span> <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $tenant->email) }}" class="form-control rounded-3 @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Teléfono / WhatsApp' : 'Phone / WhatsApp'">Teléfono / WhatsApp</span></label>
                        <input name="phone" value="{{ old('phone', $tenant->phone) }}" class="form-control rounded-3 @error('phone') is-invalid @enderror">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" x-text="currentLang === 'es' ? 'Con código de país. A este número llegan los recordatorios por WhatsApp.' : 'Include the country code. WhatsApp reminders are sent to this number.'">Con código de país. A este número llegan los recordatorios por WhatsApp.</div>
                    </div>

                    <div class="col-md-7">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Usuario de WhatsApp (opcional)' : 'WhatsApp username (optional)'">Usuario de WhatsApp (opcional)</span></label>
                        <input name="whatsapp_username" value="{{ old('whatsapp_username', $tenant->whatsapp_username) }}" class="form-control rounded-3 @error('whatsapp_username') is-invalid @enderror" placeholder="@usuario">
                        @error('whatsapp_username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" x-text="currentLang === 'es' ? 'Solo si el inquilino usa un usuario de WhatsApp y oculta su número. Así se le reconoce cuando escribe.' : 'Only if the tenant uses a WhatsApp username and hides their number, so they are recognized when they write.'">Solo si el inquilino usa un usuario de WhatsApp y oculta su número. Así se le reconoce cuando escribe.</div>
                    </div>

                    <!-- Portal Code -->
                    <div class="col-12">
                        <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <label class="form-label fw-bold small text-dark d-flex justify-content-between align-items-center mb-1">
                                <span x-text="currentLang === 'es' ? 'Código de Acceso al Portal' : 'Portal Access Code'">Código de Acceso al Portal</span>
                                <span class="text-muted fw-normal" style="font-size: 0.72rem;" x-text="currentLang === 'es' ? 'Si se deja vacío, se mantiene el actual' : 'If blank, the current code is kept'">Opcional</span>
                            </label>
                            <input name="portal_code"
                                   value="{{ old('portal_code', $tenant->portal_code) }}"
                                   class="form-control rounded-3 font-monospace @error('portal_code') is-invalid @enderror"
                                   :placeholder="currentLang === 'es' ? 'Ej: 101, JUAN24 (dejar vacío para mantener actual)' : 'E.g. 101, JOHN24 (leave blank to keep current)'"
                                   style="letter-spacing: 0.05em;">
                            @error('portal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="mt-1 small text-muted" x-text="currentLang === 'es' ? 'Este código es el usuario y contraseña del inquilino para su portal.' : 'This code is the tenant username and password for their portal.'"></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('tenants.index') }}" class="btn btn-light border px-4 rounded-3" x-text="currentLang === 'es' ? 'Cancelar' : 'Cancel'">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1"></i> <span x-text="currentLang === 'es' ? 'Guardar Cambios' : 'Save Changes'">Guardar Cambios</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
