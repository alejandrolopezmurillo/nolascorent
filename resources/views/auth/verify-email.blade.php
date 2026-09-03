<x-guest-layout>
    <div class="mb-4">
        <h3 class="heading-font fw-bold text-dark fs-3 mb-1" x-text="t('verify_title')">Verificar Correo Electrónico</h3>
        <p class="text-muted small mb-0" x-text="t('verify_desc')">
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
                <i class="fa-solid fa-paper-plane"></i>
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
