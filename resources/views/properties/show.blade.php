<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-building text-indigo-600 me-2"></i> {{ $property->name }}
                </h2>
                <p class="text-muted small mb-0">{{ $property->address }}, {{ $property->city }}, {{ $property->state }} {{ $property->zip }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;">
                    <i class="fa-solid fa-pen-to-square me-1"></i> <span x-text="t('props_edit_title')">Editar Propiedad</span>
                </a>
                <a href="{{ route('properties.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="t('props_btn_back_catalog')">Volver al Catálogo</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Main Property Hero Card -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden mb-6">
            <div class="row g-0">
                <!-- Property Image (Real Uploaded Image or Clean Architectural Placeholder) -->
                <div class="col-lg-5 col-md-6 position-relative bg-slate-900" style="min-height: 280px;">
                    @if($property->image_path)
                        <img src="{{ $property->image_url }}" alt="{{ $property->name }}" class="w-100 h-100 object-fit-cover" style="min-height: 280px;">
                        <span class="badge position-absolute top-0 start-0 m-3 px-3 py-1.5 rounded-pill shadow-sm text-uppercase fw-bold"
                              style="{{ $property->status === 'available' ? 'background: #10b981; color: white;' : 'background: #334155; color: white;' }}">
                            {{ $property->status === 'available' ? 'Disponible' : ($property->status === 'occupied' ? 'Ocupada' : 'Mantenimiento') }}
                        </span>
                    @else
                        <!-- Modern Architectural Vector Placeholder (No Demo Stock Images) -->
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4 text-center bg-linear-to-br from-slate-800 to-indigo-950 text-white" style="min-height: 280px;">
                            <div class="w-16 h-16 rounded-full bg-white bg-opacity-10 d-flex align-items-center justify-content-center mb-3">
                                <i class="fa-solid fa-city text-indigo-300 fs-3"></i>
                            </div>
                            <h6 class="heading-font fw-bold mb-1">{{ $property->name }}</h6>
                            <p class="small text-slate-300 mb-3" style="font-size: 0.8rem;" x-text="t('props_show_no_photo')">Sin fotografía cargada aún</p>
                            <a href="{{ route('properties.edit', $property) }}" class="btn btn-sm btn-outline-light rounded-pill px-3" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-camera me-1"></i> <span x-text="t('props_show_upload_btn')">Subir Foto Real</span>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Property Key Specifications -->
                <div class="col-lg-7 col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-pill px-3 py-1 text-uppercase fw-bold" style="font-size: 0.72rem;">
                                <span x-text="t('props_type_' + '{{ $property->property_type }}') || '{{ ucfirst($property->property_type) }}'">{{ ucfirst($property->property_type) }}</span>
                            </span>
                            <div class="heading-font fw-bold fs-4 text-indigo-600">
                                ${{ number_format($property->monthly_rent, 2) }}<span class="fs-6 fw-normal text-muted" x-text="currentLang === 'es' ? '/mes' : '/mo'">/mes</span>
                            </div>
                        </div>

                        <h3 class="heading-font fw-bold text-dark mb-2">{{ $property->name }}</h3>
                        <p class="text-muted small mb-3">
                            <i class="fa-solid fa-location-dot text-indigo-500 me-1"></i> {{ $property->address }}, {{ $property->city }}, {{ $property->state }} {{ $property->zip }}
                        </p>

                        @if($property->description)
                            <p class="text-slate-600 small mb-4" style="line-height: 1.6;">
                                {{ $property->description }}
                            </p>
                        @endif

                        <div class="row g-2 pt-3 border-top text-center">
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
                                    <div class="small text-muted" style="font-size: 0.75rem;"><i class="fa-solid fa-bed text-indigo-600 me-1"></i> <span x-text="t('props_lbl_bedrooms')">Habitaciones</span></div>
                                    <div class="fw-bold text-dark fs-6">{{ $property->bedrooms ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
                                    <div class="small text-muted" style="font-size: 0.75rem;"><i class="fa-solid fa-bath text-indigo-600 me-1"></i> <span x-text="t('props_lbl_bathrooms')">Baños</span></div>
                                    <div class="fw-bold text-dark fs-6">{{ $property->bathrooms ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3 bg-light">
                                    <div class="small text-muted" style="font-size: 0.75rem;"><i class="fa-solid fa-signal text-indigo-600 me-1"></i> <span x-text="t('props_lbl_status')">Estado</span></div>
                                    <div class="fw-bold text-dark fs-6 text-capitalize">
                                        <span x-text="t('props_status_' + ('{{ $property->status }}' === 'available' ? 'avail' : ('{{ $property->status }}' === 'occupied' ? 'occ' : 'maint')))">{{ $property->status }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leases & Maintenance Columns -->
        <div class="row g-4">
            <!-- Active & Historical Leases -->
            <div class="col-lg-6">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-file-contract text-emerald-600"></i> <span x-text="t('props_show_leases_title')">Contratos de Arrendamiento</span>
                        </h5>
                        <a href="{{ route('leases.create') }}" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0.5" style="font-size: 0.75rem;">
                            <span x-text="t('act_add_lease')">+ Contrato</span>
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($property->leases as $lease)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-bold text-dark small">
                                        <i class="fa-solid fa-user me-1 text-slate-400"></i> {{ $lease->tenant->full_name ?? 'Inquilino' }}
                                    </span>
                                    <span class="badge rounded-pill small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700; font-size: 0.68rem;">
                                        {{ ucfirst($lease->status) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small pt-1">
                                    <span>${{ number_format($lease->monthly_rent, 2) }}/mo</span>
                                    <span>{{ $lease->start_date ? $lease->start_date->format('d/m/Y') : '' }} → {{ $lease->end_date ? $lease->end_date->format('d/m/Y') : '' }}</span>
                                    <a href="{{ route('leases.show', $lease) }}" class="text-indigo-600 fw-semibold text-decoration-none" style="font-size: 0.75rem;" x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-regular fa-folder-open fa-2x mb-2 text-slate-300"></i>
                                <p class="mb-0" x-text="t('props_show_no_leases')">No hay contratos registrados para esta propiedad.</p>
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
                            <i class="fa-solid fa-screwdriver-wrench text-amber-600"></i> <span x-text="t('props_show_maint_title')">Solicitudes de Mantenimiento</span>
                        </h5>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($property->maintenanceRequests as $req)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-bold text-dark small">{{ $req->title }}</span>
                                    <span class="badge bg-amber-100 text-amber-800 rounded-pill" style="font-size: 0.68rem;">
                                        {{ ucfirst($req->priority) }} · {{ ucfirst($req->status) }}
                                    </span>
                                </div>
                                <p class="text-muted small mb-0">{{ $req->description }}</p>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-solid fa-clipboard-check fa-2x mb-2 text-emerald-300"></i>
                                <p class="mb-0" x-text="t('props_show_no_maint')">No hay tickets de mantenimiento pendientes.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
