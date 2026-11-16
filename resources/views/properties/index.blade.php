<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-city text-indigo-600 me-2"></i> <span x-text="t('props_title')">Propiedades</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('props_subtitle')">Gestión de inmuebles, fotografías reales y asignaciones de contratos</p>
            </div>
            <a href="{{ route('properties.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs" style="background: #4f46e5; border-color: #4f46e5;">
                <i class="fa-solid fa-plus me-1"></i> <span x-text="t('props_btn_new')">Nueva Propiedad</span>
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

        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 nr-stack">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" style="width: 70px;" x-text="t('props_tbl_photo')">Foto</th>
                            <th x-text="t('props_tbl_name')">Propiedad</th>
                            <th x-text="t('props_tbl_location')">Ubicación</th>
                            <th x-text="t('props_tbl_type')">Tipo</th>
                            <th x-text="t('props_tbl_rent')">Renta</th>
                            <th x-text="t('props_tbl_status')">Estado</th>
                            <th class="text-end pe-4" x-text="t('props_tbl_actions')">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($properties as $p)
                            <tr class="clickable-row nr-has-subrow" onclick="window.location='{{ route('properties.edit', $p) }}'">
                                <td class="ps-4">
                                    <a href="{{ route('properties.edit', $p) }}" class="d-inline-block">
                                        @if($p->image_path)
                                            <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="rounded-3 shadow-2xs border" style="width: 52px; height: 52px; object-fit: cover;">
                                        @else
                                            <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 52px; height: 52px;">
                                                <i class="fa-solid fa-building fs-5 text-indigo-400"></i>
                                            </div>
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('properties.edit', $p) }}" class="fw-bold text-dark heading-font text-decoration-none hover:text-indigo-600 d-block">
                                        {{ $p->name }}
                                    </a>
                                    <div class="small text-muted">ID #{{ $p->id }} • {{ $p->bedrooms ?? 0 }} <span x-text="t('kpi_occ_short') ? 'hab.' : 'hab.'">hab.</span> · {{ $p->bathrooms ?? 0 }} <span x-text="currentLang === 'es' ? 'baños' : 'baths'">baños</span></div>
                                </td>
                                <td>
                                    <div class="small text-dark">{{ $p->address }}</div>
                                    <div class="small text-muted">{{ $p->city }}, {{ $p->state }} {{ $p->zip }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill px-2.5 py-1 text-uppercase" style="background: #eef2ff; border: 1px solid #c7d2fe; color: #000000 !important; font-size: 0.7rem; font-weight: 700;">
                                        <span x-text="t('props_type_' + '{{ $p->property_type }}') || '{{ ucfirst($p->property_type) }}'">{{ ucfirst($p->property_type) }}</span>
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('properties.edit', $p) }}" class="fw-bold text-dark heading-font text-decoration-none hover:text-indigo-600">
                                        ${{ number_format($p->monthly_rent, 2) }}
                                    </a>
                                    <div class="small text-muted" style="font-size: 0.72rem;" x-text="currentLang === 'es' ? 'mensual' : 'monthly'">mensual</div>
                                </td>
                                <td>
                                    <x-status-chip kind="property" :value="$p->status" />
                                </td>
                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('properties.show', $p) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Ver' : 'View'" aria-label="Ver"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                                        <a href="{{ route('properties.edit', $p) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Editar' : 'Edit'" aria-label="Editar"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                        <form method="POST" action="{{ route('properties.destroy', $p) }}" onsubmit="return confirm('¿Confirmas eliminar esta propiedad? / Confirm deletion?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nr-icon-btn is-danger" :title="currentLang === 'es' ? 'Eliminar' : 'Delete'" aria-label="Eliminar"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <tr class="nr-subrow">
                                <td colspan="7" class="ps-4 pe-4 pt-0 pb-3">
                                    <div class="nr-subrow-box">
                                        <div class="nr-subrow-head">
                                            <span><i class="fa-solid fa-users me-1"></i><span x-text="currentLang === 'es' ? 'Inquilinos' : 'Tenants'">Inquilinos</span> · {{ $p->leases->count() }}</span>
                                            <a href="{{ route('leases.create', ['property_id' => $p->id]) }}" class="nr-subrow-add"><i class="fa-solid fa-plus me-1"></i><span x-text="currentLang === 'es' ? 'Agregar inquilino' : 'Add tenant'">Agregar inquilino</span></a>
                                        </div>
                                        @forelse($p->leases as $lease)
                                            <a href="{{ $lease->tenant ? route('tenants.show', $lease->tenant) : route('leases.show', $lease) }}" class="nr-subrow-item">
                                                <i class="fa-solid fa-turn-up fa-rotate-90 text-slate-300 small"></i>
                                                @if($lease->unit_number)
                                                    <span class="nr-chip">{{ $lease->unit_number }}</span>
                                                @endif
                                                <span class="fw-semibold text-dark">{{ $lease->tenant->full_name ?? '—' }}</span>
                                                <span class="nr-subrow-meta">
                                                    <span class="text-muted small">${{ number_format($lease->monthly_rent, 2) }}</span>
                                                    <x-status-chip kind="lease" :value="$lease->status" />
                                                </span>
                                            </a>
                                        @empty
                                            <div class="text-muted small ps-1" x-text="currentLang === 'es' ? 'Sin inquilinos asignados' : 'No tenants assigned'">Sin inquilinos asignados</div>
                                        @endforelse
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-city fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold" x-text="t('props_empty_title')">No tienes propiedades registradas aún.</p>
                                    <a href="{{ route('properties.create') }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;" x-text="t('props_empty_btn')">
                                        Registrar Primera Propiedad
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($properties->hasPages())
                <div class="p-3 border-top">
                    {{ $properties->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
