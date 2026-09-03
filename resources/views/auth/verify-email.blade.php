<x-guest-layout>
    <div class="text-center mb-3">
        <h5 class="fw-bold"><i class="fa-solid fa-envelope-circle-check me-2 text-primary"></i>Verify email</h5>
        <p class="small text-muted">Bootstrap · Animate · FontAwesome</p>
    </div>
    <div class="mb-3 small text-muted">Thanks for signing up! Please verify your email by clicking the link we emailed you.</div>
    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">A new verification link has been sent.</div>
    @endif
    <div class="d-flex justify-content-between align-items-center mt-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-primary"><i class="fa-solid fa-paper-plane me-1"></i> Resend Email</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link btn-sm">Log Out</button>
        </form>
    </div>
</x-guest-layout>
