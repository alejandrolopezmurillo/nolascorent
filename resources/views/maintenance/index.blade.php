<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-screwdriver-wrench text-amber-600 me-2"></i> <span x-text="t('maint_title')">Mantenimiento</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('maint_subtitle')">
                    Mesa de ayuda técnica, gestión de incidencias y reportes de inquilinos
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Maintenance KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-indigo-50 text-indigo-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-toolbox"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('maint_stat_total')">Total Solicitudes</div>
                        <div class="heading-font fw-bold fs-4 text-dark">{{ $totalCount ?? $requests->total() }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-amber-50 text-amber-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('maint_stat_pending')">Pendientes / En Curso</div>
                        <div class="heading-font fw-bold fs-4 text-amber-600">{{ $pendingCount ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-emerald-50 text-emerald-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('maint_stat_resolved')">Resueltas</div>
                        <div class="heading-font fw-bold fs-4 text-emerald-600">{{ $completedCount ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Maintenance Table -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('maint_tbl_title')">Incidencia / Título</th>
                            <th x-text="t('maint_tbl_property')">Inmueble</th>
                            <th x-text="t('maint_tbl_tenant')">Inquilino</th>
                            <th x-text="t('maint_tbl_priority')">Prioridad</th>
                            <th x-text="t('maint_tbl_status')">Estado</th>
                            <th x-text="t('maint_tbl_date')">Fecha</th>
                            <th class="text-end pe-4" x-text="t('maint_tbl_actions')">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr class="clickable-row" onclick="window.location='{{ route('maintenance.edit', $req) }}'">
                                <td class="ps-4">
                                    <a href="{{ route('maintenance.edit', $req) }}" class="fw-bold text-dark heading-font text-decoration-none hover:text-indigo-600 d-block">
                                        {{ $req->title }}
                                    </a>
                                    <div class="text-muted small text-truncate" style="max-width: 260px; font-size: 0.72rem;">
                                        {{ $req->description }}
                                    </div>
                                </td>

                                <td>
                                    @if($req->property_id)
                                        <a href="{{ route('properties.edit', $req->property_id) }}" onclick="event.stopPropagation()" class="fw-semibold text-dark small text-decoration-none hover:text-indigo-600">
                                            {{ $req->property->name ?? '—' }}
                                        </a>
                                    @else
                                        <div class="fw-semibold text-dark small">{{ $req->property->name ?? '—' }}</div>
                                    @endif
                                    <div class="text-muted small" style="font-size: 0.72rem;">{{ $req->property->city ?? '' }}</div>
                                </td>

                                <td>
                                    @if($req->tenant_id)
                                        <a href="{{ route('tenants.edit', $req->tenant_id) }}" onclick="event.stopPropagation()" class="small text-dark text-decoration-none hover:text-indigo-600">
                                            {{ $req->tenant->full_name ?? '—' }}
                                        </a>
                                    @else
                                        <div class="small text-dark">{{ $req->tenant->full_name ?? '—' }}</div>
                                    @endif
                                    <div class="text-muted small" style="font-size: 0.72rem;">{{ $req->tenant->email ?? '' }}</div>
                                </td>

                                <td>
                                    <x-status-chip kind="priority" :value="$req->priority" short />
                                </td>

                                <td>
                                    <x-status-chip kind="maintenance" :value="$req->status" />
                                </td>

                                <td>
                                    <div class="small text-muted">{{ $req->created_at->format('d/m/Y') }}</div>
                                </td>

                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('maintenance.edit', $req) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Editar' : 'Edit'" aria-label="Editar"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                        <a href="{{ route('maintenance.show', $req) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Ver' : 'View'" aria-label="Ver"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                                        <form method="POST" action="{{ route('maintenance.destroy', $req) }}" onsubmit="return confirm('¿Eliminar esta solicitud?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nr-icon-btn is-danger" :title="currentLang === 'es' ? 'Eliminar' : 'Delete'" aria-label="Eliminar"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-clipboard-check fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-0 fw-semibold" x-text="t('maint_empty_title')">No hay reportes de mantenimiento.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="p-3 border-top">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
