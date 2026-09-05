<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-users text-indigo-600 me-2"></i> <span x-text="t('tenants_title')">Inquilinos</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('tenants_subtitle')">
                    Gestión de arrendatarios, asignación de inmuebles y portales de autoservicio
                </p>
            </div>
            <a href="{{ route('tenants.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs" style="background: #4f46e5; border-color: #4f46e5;">
                <i class="fa-solid fa-user-plus me-1"></i> <span x-text="t('tenants_btn_new')">+ Nuevo Inquilino</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ copiedId: null }">
        <!-- Flash Alert Feedback -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Quick Portfolio Roster Stats -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-indigo-50 text-indigo-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('tenants_stat_total')">Total Arrendatarios</div>
                        <div class="heading-font fw-bold fs-4 text-dark">{{ $totalTenants ?? $tenants->total() }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-emerald-50 text-emerald-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('tenants_stat_active')">Con Contrato Activo</div>
                        <div class="heading-font fw-bold fs-4 text-dark">{{ $activeTenantsCount ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-purple-50 text-purple-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('tenants_stat_portals')">Portales de Acceso</div>
                        <div class="heading-font fw-bold fs-4 text-dark">
                            <span class="live-dot d-inline-block me-1"></span> 100% Activos
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Tenants Ledger Table -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('tenants_tbl_tenant')">Arrendatario</th>
                            <th x-text="t('tenants_tbl_contact')">Contacto</th>
                            <th x-text="t('tenants_tbl_lease')">Propiedad / Contrato</th>
                            <th x-text="t('tenants_tbl_portal')">Portal de Inquilino (Token Seguro)</th>
                            <th class="text-end pe-4" x-text="t('tenants_tbl_actions')">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tenants as $t)
                            @php
                                $activeLease = $t->leases->first();
                                $phoneDigits = preg_replace('/[^0-9]/', '', $t->phone ?? '');
                            @endphp
                            <tr class="clickable-row" onclick="window.location='{{ route('tenants.edit', $t) }}'">
                                <!-- Tenant Identity -->
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="{{ route('tenants.edit', $t) }}" class="text-decoration-none">
                                            <div class="w-10 h-10 rounded-circle bg-indigo-100 text-indigo-700 d-flex align-items-center justify-content-center fw-bold fs-6 shadow-2xs">
                                                {{ strtoupper(substr($t->first_name, 0, 1) . substr($t->last_name, 0, 1)) }}
                                            </div>
                                        </a>
                                        <div>
                                            <a href="{{ route('tenants.edit', $t) }}" class="fw-bold text-dark heading-font text-decoration-none hover:text-indigo-600 d-block">
                                                {{ $t->full_name }}
                                            </a>
                                            <div class="small text-muted" style="font-size: 0.75rem;">
                                                <i class="fa-regular fa-envelope me-1 text-slate-400"></i> {{ $t->email }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Phone & Quick WhatsApp Link -->
                                <td onclick="event.stopPropagation()">
                                    @if($t->phone)
                                        <div class="small text-dark fw-medium">
                                            <i class="fa-solid fa-phone text-slate-400 me-1"></i> {{ $t->phone }}
                                        </div>
                                        @if(strlen($phoneDigits) >= 7)
                                            <a href="https://wa.me/{{ $phoneDigits }}" target="_blank" class="small text-emerald-600 text-decoration-none fw-semibold" style="font-size: 0.72rem;">
                                                <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>

                                <!-- Assigned Property / Lease -->
                                <td>
                                    @if($activeLease && $activeLease->property)
                                        <a href="{{ route('leases.edit', $activeLease) }}" onclick="event.stopPropagation()" class="fw-semibold text-dark small text-truncate text-decoration-none hover:text-indigo-600 d-block" style="max-width: 200px;">
                                            <i class="fa-solid fa-building text-indigo-500 me-1"></i> {{ $activeLease->property->name }}
                                        </a>
                                        <div class="small text-muted" style="font-size: 0.72rem;">
                                            ${{ number_format($activeLease->monthly_rent, 2) }}/mes • 
                                            <span class="badge rounded-pill px-2 py-0.5" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700; font-size: 0.65rem;">
                                                {{ ucfirst($activeLease->status) }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="badge bg-light text-muted border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;" x-text="t('tenants_no_active_lease')">
                                            Sin contrato activo
                                        </span>
                                    @endif
                                </td>

                                <!-- Secure Passwordless Portal Access -->
                                <td onclick="event.stopPropagation()">
                                    <div class="d-inline-flex align-items-center gap-1.5 flex-wrap">
                                        <!-- Direct Open Portal Link -->
                                        <a href="{{ url('/tenant/'.$t->access_token) }}" target="_blank"
                                           class="btn btn-sm btn-outline-indigo rounded-pill px-2.5 py-1 small d-inline-flex align-items-center gap-1 shadow-2xs"
                                           style="border-color: #6366f1; color: #4f46e5; font-size: 0.75rem;"
                                           :title="currentLang === 'es' ? 'Abrir portal en nueva pestaña' : 'Open portal in new tab'">
                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.7rem;"></i>
                                            <span x-text="t('tenants_open_portal')">Abrir Portal</span>
                                        </a>

                                        <!-- Copy Portal Magic Link -->
                                        <button type="button"
                                                @click="navigator.clipboard.writeText('{{ url('/tenant/'.$t->access_token) }}'); copiedId = {{ $t->id }}; setTimeout(() => copiedId = null, 2000)"
                                                class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 small d-inline-flex align-items-center gap-1 shadow-2xs"
                                                style="font-size: 0.75rem;"
                                                :title="currentLang === 'es' ? 'Copiar enlace al portapapeles' : 'Copy link to clipboard'">
                                            <i class="fa-regular" :class="copiedId === {{ $t->id }} ? 'fa-check text-success' : 'fa-copy text-slate-500'"></i>
                                            <span x-text="copiedId === {{ $t->id }} ? t('tenants_copied') : t('tenants_copy_link')">Copiar Enlace</span>
                                        </button>
                                    </div>
                                </td>

                                <!-- Row Actions -->
                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('tenants.show', $t) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-dark shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</span>
                                        </a>
                                        <a href="{{ route('tenants.edit', $t) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-indigo-600 shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                                        </a>
                                        <form method="POST" action="{{ route('tenants.destroy', $t) }}" onsubmit="return confirm('¿Eliminar este inquilino del sistema? Se conservarán los recibos contables.')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-danger shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                                <span x-text="currentLang === 'es' ? 'Eliminar' : 'Delete'">Eliminar</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-users fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold" x-text="t('tenants_empty_title')">No tienes inquilinos registrados aún en tu portafolio.</p>
                                    <a href="{{ route('tenants.create') }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;" x-text="t('tenants_empty_btn')">
                                        Registrar Primer Inquilino
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($tenants->hasPages())
                <div class="p-3 border-top">
                    {{ $tenants->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
