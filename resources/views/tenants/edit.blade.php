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
            <div class="p-3.5 rounded-3 bg-light border mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="small text-muted d-block" style="font-size: 0.72rem;" x-text="currentLang === 'es' ? 'Portal de Autoservicio Asignado:' : 'Assigned Self-Service Portal:'">Portal de Autoservicio Asignado:</span>
                    <span class="font-monospace small text-indigo-600 fw-semibold">{{ url('/tenant/'.$tenant->access_token) }}</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url('/tenant/'.$tenant->access_token) }}" target="_blank" class="btn btn-sm btn-outline-indigo rounded-pill px-3 py-1">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> <span x-text="currentLang === 'es' ? 'Abrir' : 'Open'">Abrir</span>
                    </a>
                    <button type="button" @click="navigator.clipboard.writeText('{{ url('/tenant/'.$tenant->access_token) }}'); copied = true; setTimeout(() => copied = false, 2000)" class="btn btn-sm btn-light border rounded-pill px-3 py-1">
                        <i class="fa-regular" :class="copied ? 'fa-check text-success' : 'fa-copy text-muted'"></i>
                        <span x-text="copied ? (currentLang === 'es' ? '¡Copiado!' : 'Copied!') : (currentLang === 'es' ? 'Copiar' : 'Copy')">Copiar</span>
                    </button>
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
