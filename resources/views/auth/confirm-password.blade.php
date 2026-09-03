<x-guest-layout>
    <div class="mb-4">
        <h3 class="heading-font fw-bold text-dark fs-3 mb-1" x-text="t('confirm_title')">Confirmar Contraseña</h3>
        <p class="text-muted small mb-0" x-text="t('confirm_desc')">
            Esta es un área protegida del sistema. Por favor confirma tu contraseña para continuar.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-4 input-group-corporate">
            <label for="password" class="form-label small fw-bold text-dark mb-1">
                <i class="fa-solid fa-lock text-muted me-1"></i> <span x-text="t('login_password_label')">Contraseña</span>
            </label>
            <input id="password" class="form-control @error('password') is-invalid @enderror"
                   type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-corp-primary py-3 mb-2">
            <i class="fa-solid fa-shield-halved"></i>
            <span x-text="t('confirm_submit_btn')">Confirmar Acceso</span>
        </button>
    </form>
</x-guest-layout>
