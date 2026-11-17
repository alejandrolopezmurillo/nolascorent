<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                <i class="fa-solid fa-user-shield text-indigo-600 me-2"></i> <span x-text="currentLang === 'es' ? 'Propietarios' : 'Owners'">Propietarios</span>
            </h2>
            <p class="text-muted small mb-0" x-text="currentLang === 'es' ? 'Cuentas registradas en la plataforma. Cada propietario solo ve sus propias propiedades e inquilinos.' : 'Accounts on the platform. Each owner only sees their own properties and tenants.'">
                Cuentas registradas en la plataforma. Cada propietario solo ve sus propias propiedades e inquilinos.
            </p>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 nr-stack">
                    <thead>
                        <tr>
                            <th class="ps-4" x-text="currentLang === 'es' ? 'Cuenta' : 'Account'">Cuenta</th>
                            <th x-text="currentLang === 'es' ? 'Rol' : 'Role'">Rol</th>
                            <th class="text-end" x-text="currentLang === 'es' ? 'Propiedades' : 'Properties'">Propiedades</th>
                            <th class="text-end" x-text="currentLang === 'es' ? 'Inquilinos' : 'Tenants'">Inquilinos</th>
                            <th x-text="currentLang === 'es' ? 'Registro' : 'Joined'">Registro</th>
                            <th x-text="currentLang === 'es' ? 'Estado' : 'Status'">Estado</th>
                            <th class="text-end pe-4" x-text="currentLang === 'es' ? 'Acción' : 'Action'">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($owners as $owner)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $owner->name }}</div>
                                    @if($owner->company_name)
                                        <div class="small text-indigo-700 fw-semibold"><i class="fa-solid fa-building me-1"></i>{{ $owner->company_name }}</div>
                                    @endif
                                    <div class="small text-muted">{{ $owner->email }}</div>
                                </td>
                                <td>
                                    <span class="nr-chip {{ $owner->isAdmin() ? 'is-brand' : '' }}">
                                        <span x-text="currentLang === 'es' ? '{{ $owner->isAdmin() ? 'Administrador' : 'Propietario' }}' : '{{ $owner->isAdmin() ? 'Administrator' : 'Owner' }}'">{{ $owner->isAdmin() ? 'Administrador' : 'Propietario' }}</span>
                                    </span>
                                </td>
                                <td class="text-end">{{ $owner->properties_count }}</td>
                                <td class="text-end">{{ $owner->tenants_count }}</td>
                                <td>{{ $owner->created_at?->format('m/d/Y') }}</td>
                                <td>
                                    <span class="nr-chip {{ $owner->is_active ? 'is-ok' : 'is-bad' }}">
                                        <span x-text="currentLang === 'es' ? '{{ $owner->is_active ? 'Activa' : 'Suspendida' }}' : '{{ $owner->is_active ? 'Active' : 'Suspended' }}'">{{ $owner->is_active ? 'Activa' : 'Suspendida' }}</span>
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    @unless($owner->isAdmin())
                                        <a href="{{ route('admin.owners.edit', $owner) }}" class="btn btn-sm btn-light border me-1">
                                            <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                                        </a>
                                        <form method="POST" action="{{ route('admin.owners.status', $owner) }}" class="d-inline"
                                              onsubmit="return confirm('{{ $owner->is_active ? '¿Suspender esta cuenta? No podrá entrar hasta que la reactive. / Suspend this account? The owner cannot sign in until it is reactivated.' : '¿Reactivar esta cuenta? / Reactivate this account?' }}')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-light border {{ $owner->is_active ? 'text-danger' : '' }}">
                                                <span x-text="currentLang === 'es' ? '{{ $owner->is_active ? 'Suspender' : 'Reactivar' }}' : '{{ $owner->is_active ? 'Suspend' : 'Reactivate' }}'">{{ $owner->is_active ? 'Suspender' : 'Reactivar' }}</span>
                                            </button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($owners->hasPages())
                <div class="p-3 border-top">{{ $owners->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
