<x-guest-layout>
    <div class="text-center mb-3">
        <h5 class="fw-bold"><i class="fa-solid fa-shield-halved me-2 text-danger"></i>Confirm password</h5>
        <p class="small text-muted">Secure area — Bootstrap + SweetAlert2</p>
    </div>
    <div class="mb-3 small text-muted text-center">Please confirm your password before continuing.</div>
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold"><i class="fa-solid fa-lock me-1"></i> Password</label>
            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex justify-content-end">
            <button class="btn btn-dark"><i class="fa-solid fa-check me-1"></i> Confirm</button>
        </div>
    </form>
</x-guest-layout>
