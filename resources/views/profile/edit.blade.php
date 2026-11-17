<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                <i class="fa-solid fa-id-card text-indigo-600 me-2"></i> <span x-text="currentLang === 'es' ? 'Mi perfil' : 'My profile'">Mi perfil</span>
            </h2>
            <p class="text-muted small mb-0" x-text="currentLang === 'es' ? 'Tus datos de acceso a la plataforma.' : 'Your sign-in details for the platform.'">Tus datos de acceso a la plataforma.</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 d-flex flex-column gap-4">
        <!-- Account details -->
        <section class="nr-card">
            <div class="nr-card-head">
                <div>
                    <h3 class="nr-title" x-text="currentLang === 'es' ? 'Datos de la cuenta' : 'Account details'">Datos de la cuenta</h3>
                    <p class="mb-0 small text-muted" x-text="currentLang === 'es' ? 'Con este correo inicias sesión y recibes los avisos.' : 'You sign in and receive notices with this email.'">Con este correo inicias sesión y recibes los avisos.</p>
                </div>
            </div>
            <form method="post" action="{{ route('profile.update') }}" class="p-4">
                @csrf
                @method('patch')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label" x-text="currentLang === 'es' ? 'Nombre' : 'Name'">Nombre</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label" x-text="currentLang === 'es' ? 'Correo electrónico' : 'Email address'">Correo electrónico</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                               autocapitalize="off" autocorrect="off" spellcheck="false" class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="company_name" class="form-label" x-text="currentLang === 'es' ? 'Nombre de la empresa' : 'Company name'">Nombre de la empresa</label>
                        <input id="company_name" name="company_name" type="text" maxlength="150" value="{{ old('company_name', $user->company_name) }}" autocomplete="organization"
                               class="form-control @error('company_name') is-invalid @enderror" placeholder="Nolasco Rentals LLC">
                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text" x-text="currentLang === 'es' ? 'Aparece en sus facturas, correos, mensajes de WhatsApp y reportes. Si lo deja vacío se usa Nolasco Rent.' : 'Shown on your receipts, emails, WhatsApp messages and reports. Leave empty to use Nolasco Rent.'">Aparece en sus facturas, correos, mensajes de WhatsApp y reportes. Si lo deja vacío se usa Nolasco Rent.</div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-3 mt-4">
                    @if (session('status') === 'profile-updated')
                        <span class="nr-chip is-ok" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">
                            <span x-text="currentLang === 'es' ? 'Datos guardados' : 'Details saved'">Datos guardados</span>
                        </span>
                    @endif
                    <button type="submit" class="btn btn-primary" x-text="currentLang === 'es' ? 'Guardar datos' : 'Save details'">Guardar datos</button>
                </div>
            </form>
        </section>

        <!-- Password -->
        <section class="nr-card" id="password">
            <div class="nr-card-head">
                <div>
                    <h3 class="nr-title" x-text="currentLang === 'es' ? 'Cambiar contraseña' : 'Change password'">Cambiar contraseña</h3>
                    <p class="mb-0 small text-muted" x-text="currentLang === 'es' ? 'Usa una contraseña larga que no uses en otros sitios.' : 'Use a long password you do not use anywhere else.'">Usa una contraseña larga que no uses en otros sitios.</p>
                </div>
            </div>
            <form method="post" action="{{ route('password.update') }}" class="p-4">
                @csrf
                @method('put')

                <div class="mb-3">
                    <label for="update_password_current_password" class="form-label" x-text="currentLang === 'es' ? 'Contraseña actual' : 'Current password'">Contraseña actual</label>
                    <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                           class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif">
                    @foreach($errors->updatePassword->get('current_password') as $message)<div class="invalid-feedback">{{ $message }}</div>@endforeach
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="update_password_password" class="form-label" x-text="currentLang === 'es' ? 'Nueva contraseña' : 'New password'">Nueva contraseña</label>
                        <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                               class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif">
                        @foreach($errors->updatePassword->get('password') as $message)<div class="invalid-feedback">{{ $message }}</div>@endforeach
                    </div>
                    <div class="col-md-6">
                        <label for="update_password_password_confirmation" class="form-label" x-text="currentLang === 'es' ? 'Confirmar contraseña' : 'Confirm password'">Confirmar contraseña</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                               class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif">
                        @foreach($errors->updatePassword->get('password_confirmation') as $message)<div class="invalid-feedback">{{ $message }}</div>@endforeach
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-end gap-3 mt-4">
                    @if (session('status') === 'password-updated')
                        <span class="nr-chip is-ok" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">
                            <span x-text="currentLang === 'es' ? 'Contraseña actualizada' : 'Password updated'">Contraseña actualizada</span>
                        </span>
                    @endif
                    <button type="submit" class="btn btn-primary" x-text="currentLang === 'es' ? 'Cambiar contraseña' : 'Change password'">Cambiar contraseña</button>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
