<x-guest-layout>
    <div class="mb-4">
        <h1 class="heading-font fw-semibold mb-2" style="font-size: 2rem; color: var(--nr-text); line-height: 1.15;" x-text="t('confirm_title')">Confirmar Contraseña</h1>
        <p class="mb-0" style="color: var(--nr-muted); font-size: 0.95rem;" x-text="t('confirm_desc')">
            Esta es un área protegida del sistema. Por favor confirma tu contraseña para continuar.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-4 input-group-corporate">
            <label for="password" class="form-label small fw-semibold mb-1" style="color: var(--nr-text);"><span x-text="t('login_password_label')">Contraseña</span>
            </label>
            <input id="password" class="form-control @error('password') is-invalid @enderror"
                   type="password" name="password" required autocomplete="current-password"
                   placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-corp-primary py-3 mb-2">
            <span x-text="t('confirm_submit_btn')">Confirmar Acceso</span>
        </button>
    </form>
</x-guest-layout>
