<x-guest-layout>
    <div class="mb-4">
        <h1 class="heading-font fw-semibold mb-2" style="font-size: 2rem; color: var(--nr-text); line-height: 1.15;" x-text="t('login_title')">Iniciar Sesión</h1>
        <p class="mb-0" style="color: var(--nr-muted); font-size: 0.95rem;" x-text="t('login_subtitle')">Acceso para administradores y propietarios.</p>
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="login-form">
        @csrf

        <!-- Email Address -->
        <div class="mb-3 input-group-corporate">
            <label for="email" class="form-label small fw-semibold mb-1" style="color: var(--nr-text);" x-text="t('login_email_label')">Correo Electrónico</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror"
                   type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" autocapitalize="off" autocorrect="off" spellcheck="false"
                   placeholder="admin@nolascorent.com">
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3 input-group-corporate">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label small fw-semibold mb-0" style="color: var(--nr-text);" x-text="t('login_password_label')">Contraseña</label>
                @if (Route::has('password.request'))
                    <a class="small text-decoration-none fw-semibold" style="color: var(--nr-brand);" href="{{ route('password.request') }}" x-text="t('login_forgot_password')">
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
            <span x-text="t('login_submit_btn')">Ingresar</span>
        </button>
    </form>

    <div class="text-center pt-3 border-top small text-muted">
        <span x-text="lang === 'es' ? '¿Eres propietario y aún no tienes cuenta?' : 'Are you a property owner without an account?'">¿Eres propietario y aún no tienes cuenta?</span>
        <a href="{{ route('register') }}" class="fw-bold text-decoration-none ms-1" style="color: var(--nr-brand);" x-text="lang === 'es' ? 'Crea tu cuenta' : 'Create your account'">Crea tu cuenta</a>
    </div>
</x-guest-layout>
