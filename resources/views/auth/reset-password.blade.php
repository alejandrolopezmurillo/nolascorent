<x-guest-layout>
    <div class="mb-4">
        <h3 class="heading-font fw-bold text-dark fs-3 mb-1" x-text="t('reset_title')">Establecer Nueva Contraseña</h3>
        <p class="text-muted small mb-0" x-text="t('reset_subtitle')">Ingresa tu nueva contraseña para recuperar el acceso a tu cuenta.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="mb-3 input-group-corporate">
            <label for="email" class="form-label small fw-bold text-dark mb-1">
                <i class="fa-solid fa-envelope text-muted me-1"></i> <span x-text="t('login_email_label')">Correo Electrónico</span>
            </label>
            <input id="email" class="form-control @error('email') is-invalid @enderror"
                   type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3 input-group-corporate">
            <label for="password" class="form-label small fw-bold text-dark mb-1">
                <i class="fa-solid fa-lock text-muted me-1"></i> <span x-text="t('login_password_label')">Nueva Contraseña</span>
            </label>
            <input id="password" class="form-control @error('password') is-invalid @enderror"
                   type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4 input-group-corporate">
            <label for="password_confirmation" class="form-label small fw-bold text-dark mb-1">
                <i class="fa-solid fa-shield-check text-muted me-1"></i> <span x-text="t('register_confirm_label')">Confirmar Contraseña</span>
            </label>
            <input id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror"
                   type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
            @error('password_confirmation')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-corp-primary py-3 mb-3">
            <i class="fa-solid fa-check"></i>
            <span x-text="t('reset_submit_btn')">Restablecer Contraseña</span>
        </button>
    </form>
</x-guest-layout>
