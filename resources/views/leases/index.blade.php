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
                <i class="fa-solid fa-plus me-1"></i> <span x-text="t('leases_btn_new')">Nuevo Contrato</span>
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
        <div class="nr-card mb-4">
            <div class="nr-summary is-3">
                <div>
                    <span class="nr-label" x-text="t('leases_stat_total')">Total Contratos</span>
                    <div class="nr-num">{{ $totalLeasesCount ?? $leases->total() }}</div>
                </div>
                <div>
                    <span class="nr-label" x-text="t('leases_stat_active')">Vigentes</span>
                    <div class="nr-num">{{ $activeLeasesCount ?? 0 }}</div>
                </div>
                <div>
                    <span class="nr-label" x-text="t('leases_stat_expired')">Vencidos / Otros</span>
                    <div class="nr-num">{{ max(0, ($totalLeasesCount ?? 0) - ($activeLeasesCount ?? 0)) }}</div>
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
                <table class="table table-hover align-middle mb-0 nr-stack">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('leases_tbl_property')">Inmueble</th>
                            <th x-text="t('leases_tbl_tenant')">Arrendatario</th>
                            <th x-text="t('leases_tbl_rent')">Renta Mensual</th>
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
                                    <div class="small text-muted" style="font-size: 0.72rem;"><x-tr es="/ mes" en="/ mo" /></div>
                                </td>

                                <td>
                                    <div class="small text-dark fw-medium">
                                        {{ $l->start_date->format('m/d/Y') }} → {{ $l->end_date->format('m/d/Y') }}
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.72rem;">
                                        @if((int) now()->diffInDays($l->end_date, false) > 0)
                                            {{ (int) now()->diffInDays($l->end_date) }} <x-tr es="días restantes" en="days left" />
                                        @else
                                            <x-tr es="Contrato cumplido" en="Lease ended" />
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <x-late-fee-summary :lease="$l" class="small text-muted" style="white-space: normal; display: inline-block; max-width: 190px;" />
                                </td>

                                <td>
                                    <x-status-chip kind="lease" :value="$l->status" />
                                </td>

                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('leases.show', $l) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Ver' : 'View'" aria-label="Ver"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                                        <a href="{{ route('leases.edit', $l) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Editar' : 'Edit'" aria-label="Editar"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                        <form method="POST" action="{{ route('leases.destroy', $l) }}" onsubmit="return confirm('¿Eliminar este contrato? / Delete this lease?')" class="d-inline">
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
