<x-guest-layout>
    <div class="text-center mb-3">
        <h4 class="fw-bold"><i class="fa-solid fa-user-plus me-2 text-success"></i>Create account</h4>
        <p class="small text-muted">Bootstrap · Select2 · jQuery UI · Moment</p>
    </div>

    <form method="POST" action="{{ route('register') }}" id="register-form">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label fw-semibold"><i class="fa-solid fa-user me-1"></i> Name</label>
            <input id="name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Alejandro Lopez">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold"><i class="fa-solid fa-envelope me-1"></i> Email</label>
            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold"><i class="fa-solid fa-lock me-1"></i> Password</label>
                <input id="password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label fw-semibold">Confirm</label>
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
            </div>
        </div>

        <div class="mt-3">
            <label class="form-label fw-semibold"><i class="fa-solid fa-question me-1"></i> How did you hear about us? (Select2)</label>
            <select class="form-select select2-register" style="width:100%">
                <option>Google</option><option>Friend</option><option>Social Media</option><option>Other</option>
            </select>
        </div>

        <div class="mt-3">
            <label class="form-label fw-semibold"><i class="fa-regular fa-calendar me-1"></i> Preferred move-in (jQuery UI)</label>
            <input type="text" id="movein-date" class="form-control" placeholder="mm/dd/yyyy">
            <small class="text-muted"><span id="movein-moment"></span></small>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <a class="small text-decoration-underline" href="{{ route('login') }}">Already registered?</a>
            <button type="submit" class="btn btn-success px-4 fw-semibold"><i class="fa-solid fa-user-check me-1"></i> Register</button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if(window.$ && window.$.fn && window.$.fn.select2){
                window.$('.select2-register').select2({ width:'100%' });
                window.$('#movein-date').datepicker({
                    dateFormat: 'mm/dd/yy',
                    minDate: 0,
                    onSelect: function(dateText){
                        if(window.moment){
                            const m = window.moment(dateText, 'MM/DD/YYYY');
                            document.getElementById('movein-moment').textContent = 'Seleccionado: ' + m.format('dddd, MMMM Do YYYY') + ' (' + m.fromNow() + ')';
                        }
                    }
                });
                window.$('#register-form').on('submit', function(){
                    if(window.Swal) window.Swal.fire({ icon:'success', title:'Creando cuenta', text:'Bienvenido a Nolascorent', timer:1500, showConfirmButton:false });
                });
            }
        });
    </script>
</x-guest-layout>
