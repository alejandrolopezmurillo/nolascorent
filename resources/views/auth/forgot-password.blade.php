<x-guest-layout>
    <div class="text-center mb-3">
        <h5 class="fw-bold"><i class="fa-solid fa-key me-2 text-warning"></i>Forgot password</h5>
        <p class="small text-muted">No problem — jQuery + Bootstrap + SweetAlert2</p>
    </div>

    <div class="mb-3 small text-muted">
        Just let us know your email and we will email you a reset link.
    </div>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" id="forgot-form">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold"><i class="fa-solid fa-envelope me-1"></i> Email</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@example.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-end">
            <button class="btn btn-warning fw-semibold"><i class="fa-solid fa-paper-plane me-1"></i> Email Reset Link</button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if(window.$ && window.$.fn && window.$.fn.select2){
                window.$('#forgot-form').on('submit', function(){
                    if(window.Swal) window.Swal.fire({ icon:'info', title:'Enviando...', text:'Revisa tu email', timer:2000, showConfirmButton:false });
                });
            }
        });
    </script>
</x-guest-layout>
