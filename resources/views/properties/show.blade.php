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

        @php
            $isMultifamily = $property->property_type === 'multifamily';
            $activeLeases = $property->leases->where('status', 'active');
            $totalMonthlyRent = $isMultifamily && $activeLeases->isNotEmpty() ? $activeLeases->sum('monthly_rent') : $property->monthly_rent;
        @endphp

        @if($isMultifamily)
            <!-- Multifamily Dedicated Command Banner -->
            <div class="rounded-4 border shadow-2xs p-4 mb-4" style="background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 100%); border-color: #c7d2fe !important;">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-12 h-12 rounded-3 bg-indigo-600 text-white d-flex align-items-center justify-content-center shrink-0 shadow-sm" style="width: 48px; height: 48px;">
                            <i class="fa-solid fa-hotel fs-5"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h5 class="heading-font fw-bold text-dark mb-0">
                                    Gestión Multifamiliar: Unidades y Contratos Independientes
                                </h5>
                                <span class="badge rounded-pill bg-indigo-100 text-indigo-800 border border-indigo-300" style="font-size: 0.72rem;">
                                    {{ $activeLeases->count() }} {{ $activeLeases->count() === 1 ? 'Contrato Activo' : 'Contratos Activos' }}
                                </span>
                            </div>
                            <p class="text-muted small mb-0">
                                Esta propiedad admite múltiples inquilinos, cada uno con su contrato, unidad/apartamento, canon de renta y acceso digital al portal independiente.
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary rounded-pill px-3 py-2 fw-semibold shadow-2xs d-inline-flex align-items-center gap-2 shrink-0"
                            style="background: #4f46e5; border-color: #4f46e5;"
                            data-bs-toggle="modal" data-bs-target="#addMultifamilyLeaseModal">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>+ Agregar Inquilino y Contrato</span>
                    </button>
                </div>
            </div>
        @endif

        <!-- Leases & Maintenance Columns -->
        <div class="row g-4">
            <!-- Active & Historical Leases -->
            <div class="col-lg-6">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-file-contract text-emerald-600"></i> <span x-text="t('props_show_leases_title')">Contratos de Arrendamiento</span>
                            <span class="badge bg-light text-dark border rounded-pill" style="font-size: 0.7rem;">{{ $property->leases->count() }}</span>
                        </h5>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                                style="font-size: 0.75rem;"
                                data-bs-toggle="modal" data-bs-target="#addMultifamilyLeaseModal">
                            <i class="fa-solid fa-plus"></i> <span>+ Contrato</span>
                        </button>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($property->leases as $lease)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div>
                                        @if($lease->unit_number)
                                            <span class="badge rounded-pill bg-indigo-100 text-indigo-900 border border-indigo-200 me-1.5 fw-bold" style="font-size: 0.72rem; color: #000000 !important;">
                                                <i class="fa-solid fa-door-closed me-1 text-indigo-600"></i>{{ $lease->unit_number }}
                                            </span>
                                        @endif
                                        <span class="fw-bold text-dark small">
                                            <i class="fa-solid fa-user me-1 text-slate-400"></i> {{ $lease->tenant->full_name ?? 'Inquilino' }}
                                        </span>
                                        @if($lease->tenant && $lease->tenant->portal_code)
                                            <span class="badge bg-slate-100 text-slate-700 border rounded-pill ms-1" style="font-size: 0.65rem;" title="Código de Acceso al Portal">
                                                Portal: {{ $lease->tenant->portal_code }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="badge rounded-pill small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700; font-size: 0.68rem;">
                                        {{ ucfirst($lease->status) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small pt-2 border-top mt-2">
                                    <span class="fw-bold text-dark">${{ number_format($lease->monthly_rent, 2) }}/mo</span>
                                    <span><i class="fa-regular fa-calendar me-1"></i>{{ $lease->start_date ? $lease->start_date->format('d/m/Y') : '' }} → {{ $lease->end_date ? $lease->end_date->format('d/m/Y') : '' }}</span>
                                    <div class="d-flex gap-1.5">
                                        <a href="{{ route('leases.show', $lease) }}" class="btn btn-xs btn-outline-dark rounded-pill px-2 py-0.5" style="font-size: 0.72rem;" x-text="currentLang === 'es' ? 'Ver Contrato' : 'View Lease'">Ver</a>
                                        <a href="{{ route('payments.create', ['lease_id' => $lease->id]) }}" class="btn btn-xs btn-outline-success rounded-pill px-2 py-0.5" style="font-size: 0.72rem;"><i class="fa-solid fa-money-bill-transfer me-1"></i>Pago</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-regular fa-folder-open fa-2x mb-2 text-slate-300"></i>
                                <p class="mb-2" x-text="t('props_show_no_leases')">No hay contratos registrados para esta propiedad.</p>
                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5; font-size: 0.75rem;"
                                        data-bs-toggle="modal" data-bs-target="#addMultifamilyLeaseModal">
                                    + Registrar Primer Contrato
                                </button>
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

    <!-- Modal: Agregar Inquilino y Contrato (Multifamiliar / Unidades) -->
    <div class="modal fade" id="addMultifamilyLeaseModal" tabindex="-1" aria-labelledby="addMultifamilyLeaseModalLabel" aria-hidden="true" x-data="{ tenantMode: 'existing', lateFeeType: 'daily' }">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header p-4 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center text-indigo-300">
                            <i class="fa-solid fa-file-signature fs-5"></i>
                        </div>
                        <div>
                            <h5 class="heading-font fw-bold mb-0 text-white" id="addMultifamilyLeaseModalLabel">
                                {{ $isMultifamily ? 'Asignar Inquilino y Contrato por Unidad' : 'Registrar Nuevo Contrato de Arrendamiento' }}
                            </h5>
                            <p class="small text-indigo-200 mb-0">
                                Inmueble: <strong>{{ $property->name }}</strong> ({{ $property->city }})
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('leases.store') }}" method="POST" class="p-4 bg-light bg-opacity-25">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $property->id }}">
                    <input type="hidden" name="redirect_to" value="property">
                    <input type="hidden" name="status" value="active">
                    <input type="hidden" name="tenant_mode" :value="tenantMode">

                    <!-- Step 1: Unit Identifier -->
                    <div class="mb-4 p-3 rounded-3 border bg-white shadow-2xs">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-door-open text-indigo-600 me-1"></i> Unidad / Apartamento / Espacio
                            <span class="text-muted fw-normal">(Recomendado para multifamiliar)</span>
                        </label>
                        <input type="text" name="unit_number" class="form-control rounded-3"
                               placeholder="Ej: Apto 101, Piso 2, Unidad B, Suite 3">
                        <div class="form-text small text-muted">
                            Permite identificar con precisión qué departamento o espacio ocupa este inquilino dentro de la propiedad.
                        </div>
                    </div>

                    <!-- Step 2: Tenant Selection / Registration -->
                    <div class="mb-4 p-3 rounded-3 border bg-white shadow-2xs">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <label class="form-label small fw-bold text-dark mb-0">
                                <i class="fa-solid fa-user-check text-indigo-600 me-1"></i> Arrendatario Asignado
                            </label>
                            <div class="btn-group btn-group-sm p-0.5 bg-slate-100 rounded-pill border">
                                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                        :class="tenantMode === 'existing' ? 'btn-primary shadow-2xs' : 'btn-light border text-muted'"
                                        @click="tenantMode = 'existing'">
                                    <i class="fa-solid fa-users me-1"></i> Inquilino Registrado
                                </button>
                                <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                        :class="tenantMode === 'new' ? 'btn-primary shadow-2xs' : 'btn-light border text-muted'"
                                        @click="tenantMode = 'new'">
                                    <i class="fa-solid fa-user-plus me-1"></i> + Nuevo Inquilino
                                </button>
                            </div>
                        </div>

                        <!-- Existing Tenant Dropdown -->
                        <div x-show="tenantMode === 'existing'">
                            <label class="form-label small text-muted mb-1">Seleccionar Inquilino del Portafolio *</label>
                            <select name="tenant_id" class="form-select rounded-3" :required="tenantMode === 'existing'">
                                <option value="">Seleccione un arrendatario...</option>
                                @foreach($tenants as $t)
                                    <option value="{{ $t->id }}">
                                        {{ $t->full_name }} — {{ $t->email }} {{ $t->phone ? '('.$t->phone.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Inline New Tenant Form -->
                        <div x-show="tenantMode === 'new'" style="display: none;">
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">Nombre *</label>
                                    <input type="text" name="new_first_name" class="form-control rounded-3" placeholder="Ej. Juan" :required="tenantMode === 'new'">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">Apellido *</label>
                                    <input type="text" name="new_last_name" class="form-control rounded-3" placeholder="Ej. Pérez" :required="tenantMode === 'new'">
                                </div>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">Correo Electrónico *</label>
                                    <input type="email" name="new_email" class="form-control rounded-3" placeholder="inquilino@ejemplo.com" :required="tenantMode === 'new'">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">Teléfono</label>
                                    <input type="text" name="new_phone" class="form-control rounded-3" placeholder="+57 300 1234567">
                                </div>
                            </div>
                            <div>
                                <label class="form-label small text-muted mb-1">Código de Portal (Opcional)</label>
                                <input type="text" name="new_portal_code" class="form-control rounded-3" placeholder="Ej. 101 (Se autogenera si se deja vacío)">
                                <div class="form-text small text-muted">Permite al inquilino ingresar a su portal digital privado.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Contract Terms -->
                    <div class="mb-4 p-3 rounded-3 border bg-white shadow-2xs">
                        <label class="form-label small fw-bold text-dark mb-2">
                            <i class="fa-solid fa-file-invoice-dollar text-indigo-600 me-1"></i> Términos Financieros y Fechas del Contrato
                        </label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">Canon Mensual ($) *</label>
                                <input type="number" step="0.01" min="0" name="monthly_rent" required class="form-control rounded-3 fw-bold"
                                       value="{{ $isMultifamily ? '125.00' : $property->monthly_rent }}" placeholder="125.00">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">Día de Cobro Mensual (1-31) *</label>
                                <input type="number" min="1" max="31" name="due_day" value="5" required class="form-control rounded-3 text-center fw-bold">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">Depósito de Garantía ($)</label>
                                <input type="number" step="0.01" min="0" name="security_deposit" value="0.00" class="form-control rounded-3" placeholder="0.00">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted mb-1">Fecha de Inicio *</label>
                                <input type="date" name="start_date" value="{{ now()->format('Y-m-d') }}" required class="form-control rounded-3">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted mb-1">Fecha de Finalización *</label>
                                <input type="date" name="end_date" value="{{ now()->addYear()->format('Y-m-d') }}" required class="form-control rounded-3">
                            </div>
                        </div>

                        <!-- Late Fee Terms -->
                        <div class="row g-3 mt-1 pt-2 border-top">
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">Cláusula de Mora</label>
                                <select name="late_fee_type" x-model="lateFeeType" class="form-select rounded-3">
                                    <option value="daily">Recargo Diario ($/día)</option>
                                    <option value="fixed">Monto Fijo ($)</option>
                                    <option value="percentage">Porcentaje (%)</option>
                                    <option value="none">Sin recargo</option>
                                </select>
                            </div>
                            <div class="col-md-4" x-show="lateFeeType !== 'none'" style="display: none;">
                                <label class="form-label small text-muted mb-1">Valor de Recargo ($ o %)</label>
                                <input type="number" step="0.01" min="0" name="late_fee_amount" value="5" class="form-control rounded-3">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-muted mb-1">Días de Gracia</label>
                                <input type="number" min="0" name="grace_period_days" value="0" required class="form-control rounded-3">
                            </div>
                            <div class="col-12" x-show="lateFeeType === 'daily'">
                                <div class="small text-muted bg-slate-50 p-2.5 rounded-2 border">
                                    <i class="fa-solid fa-clock text-amber-600 me-1"></i>
                                    <strong>Mora diaria en vencimiento:</strong> En la fecha de corte mensual (día 5) se aplicará automáticamente el recargo diario ($130 total con $5 USD de mora), acumulando $5 USD por cada día de retraso.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div class="d-flex justify-content-end align-items-center gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                            <i class="fa-solid fa-check me-1.5"></i> Crear Contrato y Asignar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
