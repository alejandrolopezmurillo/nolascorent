<x-guest-layout>
    <div class="text-center mb-3">
        <h5 class="fw-bold"><i class="fa-solid fa-unlock me-2 text-primary"></i>Reset Password</h5>
        <p class="small text-muted">Bootstrap · Animate · Moment</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password">
            @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="d-flex justify-content-end">
            <button class="btn btn-primary"><i class="fa-solid fa-check me-1"></i> Reset Password</button>
        </div>
    </form>
    <p class="small text-muted text-center mt-3"><i class="fa-regular fa-clock me-1"></i><span id="reset-moment"></span></p>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if(window.moment){
                const el = document.getElementById('reset-moment');
                if(el) el.textContent = window.moment().format('LLL');
            }
        });
    </script>
</x-guest-layout>
