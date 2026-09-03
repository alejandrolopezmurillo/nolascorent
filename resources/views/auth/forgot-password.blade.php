<x-guest-layout>
    <div class="mb-4">
        <h3 class="heading-font fw-bold text-dark fs-3 mb-1" x-text="t('forgot_title')">Recuperar Contraseña</h3>
        <p class="text-muted small mb-0" x-text="t('forgot_desc')">
            Ingresa tu correo y te enviaremos un enlace seguro para restablecer tu contraseña.
        </p>
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" id="forgot-form">
        @csrf

        <!-- Email Address -->
        <div class="mb-4 input-group-corporate">
            <label for="email" class="form-label small fw-bold text-dark mb-1">
                <i class="fa-solid fa-envelope text-muted me-1"></i> <span x-text="t('login_email_label')">Correo Electrónico</span>
            </label>
            <input id="email" class="form-control @error('email') is-invalid @enderror"
                   type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="propietario@empresa.com">
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-corp-primary py-3 mb-3">
            <i class="fa-solid fa-paper-plane"></i>
            <span x-text="t('forgot_submit_btn')">Enviar Enlace de Recuperación</span>
        </button>
    </form>

    <div class="text-center pt-3 border-top small text-muted">
        <a href="{{ route('login') }}" class="fw-bold text-indigo-600 text-decoration-none" x-text="t('forgot_back_to_login')">
            ← Regresar a Iniciar Sesión
        </a>
    </div>
</x-guest-layout>
