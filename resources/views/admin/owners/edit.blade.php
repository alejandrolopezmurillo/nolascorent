<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-user-pen text-indigo-600 me-2"></i> <span x-text="currentLang === 'es' ? 'Editar propietario' : 'Edit owner'">Editar propietario</span>
                </h2>
                <p class="text-muted small mb-0">{{ $owner->name }}</p>
            </div>
            <a href="{{ route('admin.owners.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{
            password: '',
            shown: false,
            generate() {
                const letters = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                const values = new Uint32Array(12);
                crypto.getRandomValues(values);
                this.password = Array.from(values, v => letters[v % letters.length]).join('');
                this.shown = true;
                this.$nextTick(() => { this.$refs.confirmation.value = this.password; });
            }
         }">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('admin.owners.update', $owner) }}" autocomplete="off">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="company_name" class="form-label" x-text="currentLang === 'es' ? 'Nombre de la empresa' : 'Company name'">Nombre de la empresa</label>
                    <input id="company_name" name="company_name" type="text" maxlength="150" value="{{ old('company_name', $owner->company_name) }}"
                           class="form-control @error('company_name') is-invalid @enderror" placeholder="Nolasco Rentals LLC">
                    @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text" x-text="currentLang === 'es' ? 'Aparece en las facturas, correos, WhatsApp y reportes de este propietario.' : 'Shown on this owner\'s receipts, emails, WhatsApp messages and reports.'">Aparece en las facturas, correos, WhatsApp y reportes de este propietario.</div>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label" x-text="currentLang === 'es' ? 'Correo electrónico' : 'Email address'">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $owner->email) }}" required
                           class="form-control @error('email') is-invalid @enderror" autocapitalize="off" autocorrect="off" spellcheck="false">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text" x-text="currentLang === 'es' ? 'Con este correo entrará el propietario.' : 'The owner signs in with this email.'">Con este correo entrará el propietario.</div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label mb-0" x-text="currentLang === 'es' ? 'Nueva contraseña' : 'New password'">Nueva contraseña</label>
                        <button type="button" class="btn btn-sm btn-light border" @click="generate()">
                            <i class="fa-solid fa-wand-magic-sparkles me-1"></i> <span x-text="currentLang === 'es' ? 'Generar una' : 'Generate one'">Generar una</span>
                        </button>
                    </div>
                    <input id="password" name="password" x-model="password" :type="shown ? 'text' : 'password'" autocomplete="new-password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text" x-text="currentLang === 'es' ? 'Déjala vacía para no cambiarla. Si la cambias, se cierran las sesiones abiertas del propietario.' : 'Leave it empty to keep the current one. Changing it signs the owner out everywhere.'">Déjala vacía para no cambiarla.</div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label" x-text="currentLang === 'es' ? 'Confirmar contraseña' : 'Confirm password'">Confirmar contraseña</label>
                    <input id="password_confirmation" name="password_confirmation" x-ref="confirmation" :type="shown ? 'text' : 'password'" autocomplete="new-password" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('admin.owners.index') }}" class="btn btn-light border" x-text="currentLang === 'es' ? 'Cancelar' : 'Cancel'">Cancelar</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check me-1"></i> <span x-text="currentLang === 'es' ? 'Guardar cambios' : 'Save changes'">Guardar cambios</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
