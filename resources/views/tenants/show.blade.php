<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-id-card text-indigo-600 me-2"></i> {{ $tenant->full_name }}
                </h2>
                <p class="text-muted small mb-0">{{ $tenant->email }} · {{ $tenant->phone ?? 'Sin teléfono registrado' }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('reports.index', ['tenant_id' => $tenant->id]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="fa-solid fa-file-pdf me-1"></i> <span x-text="currentLang === 'es' ? 'Generar reporte' : 'Generate report'">Generar reporte</span>
                </a>
                <a href="{{ route('tenants.edit', $tenant) }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #12343b; border-color: #12343b;">
                    <i class="fa-solid fa-pen-to-square me-1"></i> <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                </a>
                <a href="{{ route('tenants.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ copied: false }">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Tenant Identity & Magic Token Card -->
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-md-auto text-center">
                    <div class="w-20 h-20 rounded-circle bg-indigo-100 text-indigo-700 d-flex align-items-center justify-content-center fw-bold fs-2 shadow-sm mx-auto">
                        {{ strtoupper(substr($tenant->first_name, 0, 1) . substr($tenant->last_name, 0, 1)) }}
                    </div>
                </div>
                <div class="col-md">
                    <h3 class="heading-font fw-bold text-dark mb-1">{{ $tenant->full_name }}</h3>
                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small mb-3">
                        <span><i class="fa-regular fa-envelope me-1 text-slate-400"></i> {{ $tenant->email }}</span>
                        @if($tenant->phone)
                            <span>•</span>
                            <span><i class="fa-solid fa-phone me-1 text-slate-400"></i> {{ $tenant->phone }}</span>
                            @php $digits = preg_replace('/[^0-9]/', '', $tenant->phone); @endphp
                            @if(strlen($digits) >= 7)
                                <a href="https://wa.me/{{ $digits }}" target="_blank" class="badge rounded-pill px-2.5 py-1 text-decoration-none fw-semibold" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                                    <i class="fa-brands fa-whatsapp text-emerald-600 me-1"></i> WhatsApp
                                </a>
                            @endif
                        @endif
                        <span>•</span>
                        <span class="text-slate-500"><x-tr es="Registrado el" en="Registered on" /> {{ $tenant->created_at->format('m/d/Y') }}</span>
                    </div>

                    <!-- Credentials Box -->
                    <div class="rounded-3 overflow-hidden" style="border: 1px solid #a7f3d0;">
                        <!-- Header -->
                        <div class="px-3 py-2 d-flex justify-content-between align-items-center" style="background: #f0fdf4; border-bottom: 1px solid #a7f3d0;">
                            <span class="small fw-bold" style="color: #065f46;">
                                <i class="fa-solid fa-id-badge me-1" style="color: #10b981;"></i>
                                <x-tr es="Credenciales de Acceso al Portal" en="Portal access" />
                            </span>
                            <span class="rounded-pill px-2 py-0.5 fw-bold" style="background: #10b981; color: #fff; font-size: 0.65rem; letter-spacing: 0.05em;"><x-tr es="USUARIO = CONTRASEÑA" en="USERNAME = PASSWORD" /></span>
                        </div>
                        <!-- Code Display -->
                        <div class="p-3 bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="text-muted" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 2px;">
                                    <x-tr es="Código de Acceso (usuario y contraseña)" en="Access code (username and password)" />
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold font-monospace" style="font-size: 1.6rem; color: #0f172a; letter-spacing: -0.02em;">
                                        {{ $tenant->portal_code ?? $tenant->id }}
                                    </span>
                                    <span class="text-muted small">→</span>
                                    <span class="small fw-semibold font-monospace" style="color: #12343b;">
                                        {{ url('/tenant/'.($tenant->portal_code ?? $tenant->id)) }}
                                    </span>
                                </div>
                                @if($tenant->portal_code)
                                    <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                        <i class="fa-solid fa-circle-check me-1" style="color: #10b981;"></i><x-tr es="Código personalizado por el administrador" en="Custom code set by the administrator" />
                                    </div>
                                @else
                                    <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                        <i class="fa-solid fa-info-circle me-1" style="color: #94a3b8;"></i><x-tr es="ID automático del sistema" en="Automatic system ID" />
                                    </div>
                                @endif
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ url('/tenant/'.($tenant->portal_code ?? $tenant->id)) }}" target="_blank"
                                   class="btn btn-sm rounded-pill px-3 fw-semibold text-white"
                                   style="background: #12343b; border: none; font-size: 0.78rem;">
                                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> <x-tr es="Abrir Portal" en="Open portal" />
                                </a>
                                <button type="button"
                                        @click="navigator.clipboard.writeText('{{ $tenant->portal_code ?? $tenant->id }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                        class="btn btn-sm rounded-pill px-3 fw-semibold"
                                        style="background: #f1f5f9; border: 1px solid #e2e8f0; font-size: 0.78rem;">
                                    <i class="fa-regular" :class="copied ? 'fa-check text-success' : 'fa-copy'"></i>
                                    <span x-text="copied ? (currentLang === 'es' ? '¡Copiado!' : 'Copied!') : (currentLang === 'es' ? 'Copiar código' : 'Copy code')">Copiar código</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leases and Maintenance Sections -->
        <div class="row g-4">
            <!-- Leases -->
            <div class="col-lg-6">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-file-contract text-indigo-600"></i>
                            <span x-text="currentLang === 'es' ? 'Contratos Asignados' : 'Assigned Leases'">Contratos Asignados</span>
                        </h5>
                        <a href="{{ route('leases.create') }}" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0.5" style="font-size: 0.75rem;">
                            <x-tr es="+ Nuevo Contrato" en="+ New lease" />
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($tenant->leases as $lease)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-bold text-dark small">
                                        <i class="fa-solid fa-building text-slate-400 me-1"></i> {{ $lease->property->name ?? 'Inmueble' }}
                                    </span>
                                    <x-status-chip kind="lease" :value="$lease->status" />
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small pt-1">
                                    <span class="fw-semibold text-dark">${{ number_format($lease->monthly_rent, 2) }}<x-tr es="/mes" en="/mo" /></span>
                                    <span>{{ $lease->start_date->format('m/d/Y') }} → {{ $lease->end_date->format('m/d/Y') }}</span>
                                    <a href="{{ route('leases.show', $lease) }}" class="text-indigo-600 fw-semibold text-decoration-none" style="font-size: 0.75rem;">
                                        <x-tr es="Ver expediente →" en="View lease →" />
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-regular fa-folder-open fa-2x mb-2 text-slate-300"></i>
                                <p class="mb-0"><x-tr es="No hay contratos vinculados a este inquilino." en="No leases linked to this tenant." /></p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Maintenance Requests -->
            <div class="col-lg-6">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-screwdriver-wrench text-amber-600"></i>
                            <span x-text="currentLang === 'es' ? 'Solicitudes Técnicas' : 'Service Requests'">Solicitudes Técnicas</span>
                        </h5>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($tenant->maintenanceRequests as $req)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-bold text-dark small">{{ $req->title }}</span>
                                    <span class="d-inline-flex gap-1 flex-wrap justify-content-end"><x-status-chip kind="priority" :value="$req->priority" /><x-status-chip kind="maintenance" :value="$req->status" /></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small pt-1">
                                    <span><i class="fa-solid fa-building text-slate-400 me-1"></i> {{ $req->property->name ?? '-' }}</span>
                                    <a href="{{ route('maintenance.show', $req) }}" class="text-indigo-600 fw-semibold text-decoration-none" style="font-size: 0.75rem;">
                                        <x-tr es="Ver detalle →" en="View details →" />
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-solid fa-clipboard-check fa-2x mb-2 text-emerald-300"></i>
                                <p class="mb-0"><x-tr es="No hay solicitudes técnicas pendientes." en="No pending maintenance requests." /></p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
