<x-guest-layout>
    <div class="mb-4">
        <h3 class="heading-font fw-bold text-dark fs-3 mb-1" x-text="t('register_title')">Crear Cuenta de Propietario</h3>
        <p class="text-muted small mb-0" x-text="t('register_subtitle')">Comienza a gestionar tu portafolio y contratos en minutos.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" id="register-form">
        @csrf

        <!-- Name -->
        <div class="mb-3 input-group-corporate">
            <label for="name" class="form-label small fw-bold text-dark mb-1">
                <i class="fa-solid fa-user text-muted me-1"></i> <span x-text="t('register_name_label')">Nombre Completo</span>
            </label>
            <input id="name" class="form-control @error('name') is-invalid @enderror"
                   type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Alejandro López">
            @error('name')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="mb-3 input-group-corporate">
            <label for="email" class="form-label small fw-bold text-dark mb-1">
                <i class="fa-solid fa-envelope text-muted me-1"></i> <span x-text="t('register_email_label')">Correo Electrónico</span>
            </label>
            <input id="email" class="form-control @error('email') is-invalid @enderror"
                   type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="propietario@empresa.com">
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password and Password Confirmation Grid -->
        <div class="row g-3 mb-4">
            <div class="col-md-6 input-group-corporate">
                <label for="password" class="form-label small fw-bold text-dark mb-1">
                    <i class="fa-solid fa-lock text-muted me-1"></i> <span x-text="t('register_password_label')">Contraseña</span>
                </label>
                <input id="password" class="form-control @error('password') is-invalid @enderror"
                       type="password" name="password" required autocomplete="new-password"
                       placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 input-group-corporate">
                <label for="password_confirmation" class="form-label small fw-bold text-dark mb-1">
                    <i class="fa-solid fa-shield-check text-muted me-1"></i> <span x-text="t('register_confirm_label')">Confirmar</span>
                </label>
                <input id="password_confirmation" class="form-control"
                       type="password" name="password_confirmation" required autocomplete="new-password"
                       placeholder="••••••••">
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-corp-primary py-3 mb-3">
            <i class="fa-solid fa-user-plus"></i>
            <span x-text="t('register_submit_btn')">Crear Cuenta Gratuita</span>
        </button>
    </form>

    <!-- Login Link -->
    <div class="text-center pt-3 border-top small text-muted">
        <span x-text="t('register_has_account')">¿Ya tienes una cuenta?</span>
        <a href="{{ route('login') }}" class="fw-bold text-indigo-600 text-decoration-none ms-1" x-text="t('register_login_link')">
            Inicia sesión
        </a>
    </div>
</x-guest-layout>
