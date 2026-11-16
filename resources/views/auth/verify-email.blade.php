<x-guest-layout>
    <div class="mb-4">
        <h1 class="heading-font fw-semibold mb-2" style="font-size: 2rem; color: var(--nr-text); line-height: 1.15;" x-text="t('verify_title')">Verificar Correo Electrónico</h1>
        <p class="mb-0" style="color: var(--nr-muted); font-size: 0.95rem;" x-text="t('verify_desc')">
            ¡Gracias por unirte a Nolascorent! Te hemos enviado un enlace de verificación a tu correo. Haz clic en él para activar tu cuenta.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success border-0 rounded-3 p-3 mb-4 small fw-semibold text-emerald-800 bg-emerald-50">
            <i class="fa-solid fa-circle-check text-emerald-600 me-2"></i>
            <span x-text="t('verify_resent')">Se ha enviado un nuevo enlace de verificación a tu dirección de correo.</span>
        </div>
    @endif

    <div class="d-flex flex-column gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-corp-primary py-3">
            <span x-text="t('verify_resend_btn')">Reenviar Correo de Verificación</span>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="btn btn-link text-muted small text-decoration-none">
                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i>
                <span x-text="t('verify_logout_btn')">Cerrar Sesión</span>
            </button>
        </form>
    </div>
</x-guest-layout>
