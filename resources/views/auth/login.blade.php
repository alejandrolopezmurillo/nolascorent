<x-guest-layout>
    <div class="mb-4">
        <h3 class="heading-font fw-bold text-dark fs-3 mb-1" x-text="t('login_title')">Iniciar Sesión</h3>
        <p class="text-muted small mb-0" x-text="t('login_subtitle')">Acceso para administradores y propietarios.</p>
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="login-form">
        @csrf

        <!-- Email Address -->
        <div class="mb-3 input-group-corporate">
            <label for="email" class="form-label small fw-bold text-dark mb-1">
                <i class="fa-solid fa-envelope text-muted me-1"></i> <span x-text="t('login_email_label')">Correo Electrónico</span>
            </label>
            <input id="email" class="form-control @error('email') is-invalid @enderror"
                   type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="admin@nolascorent.com">
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3 input-group-corporate">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label small fw-bold text-dark mb-0">
                    <i class="fa-solid fa-lock text-muted me-1"></i> <span x-text="t('login_password_label')">Contraseña</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="small text-decoration-none text-indigo-600 fw-semibold" href="{{ route('password.request') }}" x-text="t('login_forgot_password')">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
            <input id="password" class="form-control @error('password') is-invalid @enderror"
                   type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="mb-4 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label small text-muted user-select-none" x-text="t('login_remember_me')">
                Recordarme en este dispositivo
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-corp-primary py-3 mb-3">
            <i class="fa-solid fa-arrow-right-to-bracket"></i>
            <span x-text="t('login_submit_btn')">Ingresar al Dashboard</span>
        </button>
    </form>

    <!-- Register Link -->
    @if (Route::has('register'))
        <div class="text-center pt-3 border-top small text-muted">
            <span x-text="t('login_no_account')">¿No tienes cuenta aún?</span>
            <a href="{{ route('register') }}" class="fw-bold text-indigo-600 text-decoration-none ms-1" x-text="t('login_register_link')">
                Regístrate aquí
            </a>
        </div>
    @endif

    <!-- Tenant Portal Info Box -->
    <div class="mt-4 p-3 rounded-3 bg-light border small text-muted">
        <div class="d-flex gap-2 align-items-start">
            <i class="fa-solid fa-circle-info text-indigo-600 mt-1"></i>
            <span x-text="t('login_tenant_notice')">
                ¿Eres inquilino? Accede mediante tu enlace seguro sin contraseña enviado por tu arrendador.
            </span>
        </div>
    </div>
</x-guest-layout>
