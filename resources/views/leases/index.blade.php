<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-contract text-indigo-600 me-2"></i> <span x-text="t('leases_title')">Contratos</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('leases_subtitle')">
                    Administración de arrendamientos vigentes, vencimientos y recargos por mora
                </p>
            </div>
            <a href="{{ route('leases.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs" style="background: #4f46e5; border-color: #4f46e5;">
                <i class="fa-solid fa-plus me-1"></i> <span x-text="t('leases_btn_new')">+ Nuevo Contrato</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Quick Leases KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-indigo-50 text-indigo-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-folder-tree"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('leases_stat_total')">Total Contratos</div>
                        <div class="heading-font fw-bold fs-4 text-dark">{{ $totalLeasesCount ?? $leases->total() }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-emerald-50 text-emerald-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-file-circle-check"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('leases_stat_active')">Vigentes</div>
                        <div class="heading-font fw-bold fs-4 text-dark">{{ $activeLeasesCount ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-slate-100 text-slate-700 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('leases_stat_expired')">Vencidos / Otros</div>
                        <div class="heading-font fw-bold fs-4 text-dark">{{ max(0, ($totalLeasesCount ?? 0) - ($activeLeasesCount ?? 0)) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Leases Table -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('leases_tbl_property')">Inmueble</th>
                            <th x-text="t('leases_tbl_tenant')">Arrendatario</th>
                            <th x-text="t('leases_tbl_rent')">Canon Mensual</th>
                            <th x-text="t('leases_tbl_period')">Vigencia</th>
                            <th x-text="t('leases_tbl_late')">Cláusula de Mora</th>
                            <th x-text="t('leases_tbl_status')">Estado</th>
                            <th class="text-end pe-4" x-text="t('leases_tbl_actions')">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leases as $l)
                            <tr class="clickable-row" onclick="window.location='{{ route('leases.edit', $l) }}'">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="{{ route('leases.edit', $l) }}" class="text-decoration-none">
                                            @if($l->property && $l->property->image_path)
                                                <img src="{{ $l->property->image_url }}" alt="{{ $l->property->name }}" class="rounded-3 shadow-2xs border" style="width: 46px; height: 46px; object-fit: cover;">
                                            @else
                                                <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-muted shrink-0" style="width: 46px; height: 46px;">
                                                    <i class="fa-solid fa-building text-indigo-400"></i>
                                                </div>
                                            @endif
                                        </a>
                                        <div>
                                            <a href="{{ route('leases.edit', $l) }}" class="fw-bold text-dark heading-font d-flex align-items-center flex-wrap gap-1 text-decoration-none hover:text-indigo-600">
                                                {{ $l->property->name ?? '—' }}
                                                @if($l->unit_number)
                                                    <span class="badge rounded-pill border px-2 py-0.5" style="background: #eef2ff; border-color: #c7d2fe !important; color: #000000 !important; font-size: 0.68rem; font-weight: 700;">
                                                        <i class="fa-solid fa-door-closed me-1 text-indigo-600"></i>{{ $l->unit_number }}
                                                    </span>
                                                @endif
                                            </a>
                                            <div class="small text-muted" style="font-size: 0.72rem;">{{ $l->property->city ?? '' }} · ID #{{ $l->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if($l->tenant)
                                        <a href="{{ route('tenants.edit', $l->tenant_id) }}" onclick="event.stopPropagation()" class="fw-semibold text-dark small text-decoration-none hover:text-indigo-600 d-block">
                                            {{ $l->tenant->full_name }}
                                        </a>
                                        <div class="small text-muted" style="font-size: 0.72rem;">{{ $l->tenant->email }}</div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('leases.edit', $l) }}" class="fw-bold text-dark text-decoration-none hover:text-indigo-600">
                                        ${{ number_format($l->monthly_rent, 2) }}
                                    </a>
                                    <div class="small text-muted" style="font-size: 0.72rem;">/ mes</div>
                                </td>

                                <td>
                                    <div class="small text-dark fw-medium">
                                        {{ $l->start_date->format('d/m/Y') }} → {{ $l->end_date->format('d/m/Y') }}
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.72rem;">
                                        {{ (int) now()->diffInDays($l->end_date, false) > 0 ? (int) now()->diffInDays($l->end_date) . ' días restantes' : 'Contrato cumplido' }}
                                    </div>
                                </td>

                                <td>
                                    @if($l->late_fee_type === 'none')
                                        <span class="badge border rounded-pill px-2 py-1 small" style="background: #f8fafc; border: 1px solid #cbd5e1; color: #000000 !important; font-weight: 600;">Sin recargo</span>
                                    @elseif($l->late_fee_type === 'fixed')
                                        <span class="badge border rounded-pill px-2 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 600;">
                                            ${{ $l->late_fee_amount }} fijos / {{ $l->grace_period_days }}d gracia
                                        </span>
                                    @elseif($l->late_fee_type === 'daily')
                                        <span class="badge border rounded-pill px-2 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 600;">
                                            ${{ $l->late_fee_amount }}/día / {{ $l->grace_period_days }}d gracia
                                        </span>
                                    @else
                                        <span class="badge border rounded-pill px-2 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 600;">
                                            {{ $l->late_fee_amount }}% / {{ $l->grace_period_days }}d gracia
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($l->status === 'active')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                                            <i class="fa-solid fa-circle-check me-1 text-emerald-600"></i> <span x-text="t('leases_status_active')">Vigente</span>
                                        </span>
                                    @elseif($l->status === 'expired')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fee2e2; border: 1px solid #fca5a5; color: #000000 !important; font-weight: 700;">
                                            <i class="fa-solid fa-clock-rotate-left me-1 text-rose-600"></i> <span x-text="t('leases_status_expired')">Vencido</span>
                                        </span>
                                    @elseif($l->status === 'draft')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;">
                                            Borrador
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #000000 !important; font-weight: 700;">
                                            <span x-text="t('leases_status_terminated')">Finalizado</span>
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('leases.show', $l) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-dark shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</span>
                                        </a>
                                        <a href="{{ route('leases.edit', $l) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-indigo-600 shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                                        </a>
                                        <form method="POST" action="{{ route('leases.destroy', $l) }}" onsubmit="return confirm('¿Confirmas eliminar este contrato?')" class="d-inline">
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
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-file-contract fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold" x-text="t('leases_empty_title')">No hay contratos registrados aún.</p>
                                    <a href="{{ route('leases.create') }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;" x-text="t('leases_empty_btn')">
                                        Crear Primer Contrato
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($leases->hasPages())
                <div class="p-3 border-top">
                    {{ $leases->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
