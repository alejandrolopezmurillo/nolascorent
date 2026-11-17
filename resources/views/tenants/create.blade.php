<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-user-plus text-indigo-600 me-2"></i> <span x-text="currentLang === 'es' ? 'Nuevo Arrendatario' : 'New Tenant'">Nuevo Arrendatario</span>
                </h2>
                <p class="text-muted small mb-0" x-text="currentLang === 'es' ? 'Registra los datos del inquilino y genera automáticamente su portal con token criptográfico' : 'Register tenant profile and automatically generate cryptographic passwordless portal'">
                    Registra los datos del inquilino y genera automáticamente su portal con token criptográfico
                </p>
            </div>
            <a href="{{ route('tenants.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('tenants.store') }}">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Nombre(s)' : 'First Name'">Nombre(s)</span> <span class="text-danger">*</span></label>
                        <input name="first_name" value="{{ old('first_name') }}" class="form-control rounded-3 @error('first_name') is-invalid @enderror" :placeholder="currentLang === 'es' ? 'Ej: Carlos' : 'E.g., Charles'" required>
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Apellido(s)' : 'Last Name'">Apellido(s)</span> <span class="text-danger">*</span></label>
                        <input name="last_name" value="{{ old('last_name') }}" class="form-control rounded-3 @error('last_name') is-invalid @enderror" :placeholder="currentLang === 'es' ? 'Ej: Santana' : 'E.g., Santana'" required>
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-7">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Correo Electrónico' : 'Email Address'">Correo Electrónico</span> <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3 @error('email') is-invalid @enderror" placeholder="inquilino@ejemplo.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Teléfono / WhatsApp' : 'Phone / WhatsApp'">Teléfono / WhatsApp</span></label>
                        <input name="phone" value="{{ old('phone') }}" class="form-control rounded-3 @error('phone') is-invalid @enderror" placeholder="+1 (555) 000-0000">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" x-text="currentLang === 'es' ? 'Con código de país. A este número llegan los recordatorios por WhatsApp.' : 'Include the country code. WhatsApp reminders are sent to this number.'">Con código de país. A este número llegan los recordatorios por WhatsApp.</div>
                    </div>

                    <div class="col-md-7">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Usuario de WhatsApp (opcional)' : 'WhatsApp username (optional)'">Usuario de WhatsApp (opcional)</span></label>
                        <input name="whatsapp_username" value="{{ old('whatsapp_username', '') }}" class="form-control rounded-3 @error('whatsapp_username') is-invalid @enderror" placeholder="@usuario">
                        @error('whatsapp_username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" x-text="currentLang === 'es' ? 'Solo si el inquilino usa un usuario de WhatsApp y oculta su número. Así se le reconoce cuando escribe.' : 'Only if the tenant uses a WhatsApp username and hides their number, so they are recognized when they write.'">Solo si el inquilino usa un usuario de WhatsApp y oculta su número. Así se le reconoce cuando escribe.</div>
                    </div>

                    <!-- Portal Code -->
                    <div class="col-12">
                        <div class="p-3 rounded-3 d-flex gap-3 align-items-start" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="flex-grow-1">
                                <label class="form-label fw-bold small text-dark d-flex justify-content-between align-items-center">
                                    <span x-text="currentLang === 'es' ? 'Código de Acceso al Portal (ID de Inquilino)' : 'Portal Access Code (Tenant ID)'">Código de Acceso al Portal (ID de Inquilino)</span>
                                    <span class="text-muted fw-normal" style="font-size: 0.72rem;" x-text="currentLang === 'es' ? 'Opcional — si no se define, el sistema asigna el ID automático' : 'Optional — if blank, the system auto-assigns the ID'">Opcional</span>
                                </label>
                                <input name="portal_code"
                                       value="{{ old('portal_code') }}"
                                       class="form-control rounded-3 font-monospace @error('portal_code') is-invalid @enderror"
                                       :placeholder="currentLang === 'es' ? 'Ej: 101, JUAN24, 2024-001 (dejar vacío para ID automático)' : 'E.g. 101, JOHN24 (leave blank for auto ID)'"
                                       style="letter-spacing: 0.05em;">
                                @error('portal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="mt-1 small text-muted" x-text="currentLang === 'es' ? 'Este código será el usuario y contraseña del inquilino para acceder al portal.' : 'This code will be the tenant username and password to access the portal.'"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Informational Notice -->
                    <div class="col-12">
                        <div class="p-3 rounded-3 d-flex gap-3 align-items-start text-dark" style="background: #f0fdf4; border: 1px solid #a7f3d0;">
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0 mt-0.5" style="width: 32px; height: 32px; border-radius: 50%; background: #10b981; color: #fff;">
                                <i class="fa-solid fa-id-badge" style="font-size: 0.85rem;"></i>
                            </div>
                            <div class="small">
                                <strong class="d-block mb-1" style="color: #065f46;" x-text="currentLang === 'es' ? 'Acceso al Portal por ID' : 'Portal Access by ID'">Acceso al Portal por ID</strong>
                                <span class="text-muted" x-text="currentLang === 'es' ? 'Al registrar al inquilino el sistema le asignará un ID único. Ese ID es su usuario y contraseña para ingresar al portal desde la página de inicio.' : 'When the tenant is created, the system assigns a unique ID. That ID is their username and password to access the portal from the home page.'">
                                    Al registrar al inquilino el sistema le asignará un ID único. Ese ID es su usuario y contraseña para ingresar al portal desde la página de inicio.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('tenants.index') }}" class="btn btn-light border px-4 rounded-3" x-text="currentLang === 'es' ? 'Cancelar' : 'Cancel'">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #12343b; border-color: #12343b;">
                        <i class="fa-solid fa-check me-1"></i> <span x-text="currentLang === 'es' ? 'Registrar Inquilino' : 'Create Tenant'">Registrar Inquilino</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
