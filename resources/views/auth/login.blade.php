<x-guest-layout>
    <div class="text-center mb-4">
        <h4 class="fw-bold"><i class="fa-solid fa-right-to-bracket me-2 text-primary"></i>Welcome back</h4>
        <p class="text-muted small">jQuery 3.6.1 · Bootstrap 5 · Animate.css</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="login-form" class="needs-validation">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold"><i class="fa-solid fa-envelope me-1"></i> Email</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold"><i class="fa-solid fa-lock me-1"></i> Password</label>
            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label">Remember me</label>
            <span class="float-end small text-muted" id="login-moment"></span>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
                <a class="small text-decoration-underline" href="{{ route('password.request') }}">Forgot your password?</a>
            @endif
            <button type="submit" class="btn btn-primary px-4 fw-semibold animate__animated animate__pulse"><i class="fa-solid fa-arrow-right-to-bracket me-1"></i> Log in</button>
        </div>
    </form>

    <div class="text-center mt-4">
        <small class="text-muted">Select demo (Select2)</small>
        <select class="form-select form-select-sm select2-login mt-1" style="width:100%">
            <option>Landlord — gestión completa</option>
            <option>Tenant — portal con single link</option>
            <option>Demo — login rápido</option>
        </select>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if(window.moment){
                const el = document.getElementById('login-moment');
                if(el) el.textContent = window.moment().format('h:mm a');
            }
            if(window.$ && window.$.fn && window.$.fn.select2){
                window.$('.select2-login').select2({ width: '100%' });
                window.$('#login-form').on('submit', function(e){
                    // SweetAlert2 loading
                    if(window.Swal){
                        window.Swal.fire({ title: 'Ingresando...', timer: 800, didOpen: () => window.Swal.showLoading(), showConfirmButton:false });
                    }
                });
            }
        });
    </script>
</x-guest-layout>
