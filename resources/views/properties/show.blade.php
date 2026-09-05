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
            $propertyRevenue = (float) $property->leases->flatMap->payments->where('status', 'paid')->sum('amount');
            $propertyExpensesTotal = (float) $property->expenses->sum('amount');
            $propertyNetIncome = $propertyRevenue - $propertyExpensesTotal;
            $expenseCategories = \App\Models\Expense::categories();
        @endphp

        <!-- Financial Summary Cards (Ingresos vs Gastos vs Utilidad Neta) -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="bg-white p-3.5 rounded-4 border shadow-2xs d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Ingresos Cobrados</span>
                        <div class="fs-4 fw-bold text-dark mt-0.5">${{ number_format($propertyRevenue, 2) }}</div>
                        <span class="text-emerald-600 small" style="font-size: 0.72rem;"><i class="fa-solid fa-arrow-down-left me-1"></i>Pagos confirmados</span>
                    </div>
                    <div class="w-12 h-12 rounded-3 bg-emerald-50 text-emerald-600 d-flex align-items-center justify-content-center fs-5 shadow-2xs" style="width: 46px; height: 46px;">
                        <i class="fa-solid fa-money-bill-trend-up"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white p-3.5 rounded-4 border shadow-2xs d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Gastos Operativos</span>
                        <div class="fs-4 fw-bold text-rose-600 mt-0.5">${{ number_format($propertyExpensesTotal, 2) }}</div>
                        <span class="text-rose-500 small" style="font-size: 0.72rem;"><i class="fa-solid fa-receipt me-1"></i>{{ $property->expenses->count() }} {{ $property->expenses->count() === 1 ? 'gasto registrado' : 'gastos registrados' }}</span>
                    </div>
                    <div class="w-12 h-12 rounded-3 bg-rose-50 text-rose-600 d-flex align-items-center justify-content-center fs-5 shadow-2xs" style="width: 46px; height: 46px;">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-white p-3.5 rounded-4 border shadow-2xs d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Flujo Operativo Neto</span>
                        <div class="fs-4 fw-bold mt-0.5 {{ $propertyNetIncome >= 0 ? 'text-indigo-600' : 'text-danger' }}">
                            ${{ number_format($propertyNetIncome, 2) }}
                        </div>
                        <span class="text-muted small" style="font-size: 0.72rem;"><i class="fa-solid fa-scale-balanced me-1"></i>Ingresos - Gastos</span>
                    </div>
                    <div class="w-12 h-12 rounded-3 {{ $propertyNetIncome >= 0 ? 'bg-indigo-50 text-indigo-600' : 'bg-danger bg-opacity-10 text-danger' }} d-flex align-items-center justify-content-center fs-5 shadow-2xs" style="width: 46px; height: 46px;">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                </div>
            </div>
        </div>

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

        <!-- Gastos Operativos del Inmueble -->
        <div class="bg-white rounded-4 border shadow-2xs p-4 mt-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
                <div>
                    <h5 class="heading-font fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-receipt text-indigo-600"></i>
                        <span>Gastos y Egresos Operativos del Inmueble</span>
                        <span class="badge bg-slate-100 text-slate-700 border rounded-pill" style="font-size: 0.72rem;">{{ $property->expenses->count() }}</span>
                    </h5>
                    <p class="text-muted small mb-0">
                        Historial de reparaciones, servicios públicos, impuestos y compras atribuidas exclusivamente a este inmueble.
                    </p>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('expenses.index', ['property_id' => $property->id]) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1.5" style="font-size: 0.78rem;">
                        <i class="fa-solid fa-up-right-from-square me-1"></i> Ver en Libro Mayor
                    </a>
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-semibold shadow-2xs d-inline-flex align-items-center gap-1.5"
                            style="background: #4f46e5; border-color: #4f46e5; font-size: 0.8rem;"
                            data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                        <i class="fa-solid fa-plus"></i>
                        <span>+ Registrar Gasto</span>
                    </button>
                </div>
            </div>

            @if($property->expenses->isEmpty())
                <div class="text-center py-5 border rounded-3 bg-light bg-opacity-40">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 d-inline-flex align-items-center justify-content-center mb-3">
                        <i class="fa-solid fa-receipt fs-4"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Sin gastos registrados para este inmueble</h6>
                    <p class="text-muted small mb-3">Lleva el control de costos operativos, reparaciones, suministros y facturas asociadas.</p>
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-semibold"
                            style="background: #4f46e5; border-color: #4f46e5;"
                            data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                        <i class="fa-solid fa-plus me-1"></i> Registrar Primer Gasto
                    </button>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-slate-50 text-slate-600 text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                            <tr>
                                <th class="py-3 px-3">Fecha</th>
                                <th class="py-3 px-3">Categoría</th>
                                <th class="py-3 px-3">Descripción / Proveedor</th>
                                <th class="py-3 px-3 text-end">Monto</th>
                                <th class="py-3 px-3 text-center">Comprobante</th>
                                <th class="py-3 px-3 text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($property->expenses as $expense)
                                @php
                                    $catMeta = $expense->categoryMeta();
                                @endphp
                                <tr>
                                    <td class="px-3 py-3 small text-dark fw-semibold">
                                        <i class="fa-regular fa-calendar text-slate-400 me-1.5"></i>{{ $expense->expense_date ? $expense->expense_date->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="badge rounded-pill px-2.5 py-1 fw-semibold d-inline-flex align-items-center gap-1.5 border {{ $catMeta['color'] }}"
                                              style="font-size: 0.72rem;">
                                            <i class="fa-solid {{ $catMeta['icon'] }}"></i>
                                            <span x-text="currentLang === 'es' ? '{{ $catMeta['label'] }}' : '{{ $catMeta['label_en'] }}'">
                                                {{ $catMeta['label'] }}
                                            </span>
                                        </span>
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="fw-semibold text-dark small">{{ $expense->description ?: 'Gasto operativo general' }}</div>
                                        @if($expense->vendor)
                                            <div class="text-muted small" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-store me-1 text-slate-400"></i>{{ $expense->vendor }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-end fw-bold text-rose-600">
                                        -${{ number_format($expense->amount, 2) }}
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        @if($expense->receipt_path)
                                            <a href="{{ route('expenses.receipt', $expense) }}" target="_blank"
                                               class="btn btn-xs btn-outline-indigo rounded-pill px-2.5 py-1 text-indigo-600 border-indigo-200 hover:bg-indigo-50"
                                               style="font-size: 0.72rem;" title="Ver comprobante adjunto">
                                                <i class="fa-solid fa-paperclip me-1"></i> Recibo
                                            </a>
                                        @else
                                            <span class="text-slate-300 small" style="font-size: 0.72rem;">Sin adjunto</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-end">
                                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este gasto de ${{ number_format($expense->amount, 2) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="redirect_to" value="property">
                                            <button type="submit" class="btn btn-xs btn-outline-danger rounded-pill px-2 py-1"
                                                    style="font-size: 0.72rem;" title="Eliminar gasto">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal: Agregar Inquilino y Contrato (Multifamiliar / Unidades) -->
    <div class="modal fade" id="addMultifamilyLeaseModal" tabindex="-1" aria-labelledby="addMultifamilyLeaseModalLabel" aria-hidden="true"
         x-data="{
            tenantMode: 'existing',
            lateFeeRules: [
                { type: 'daily', amount: 5, grace_period_days: 0 }
            ],
            addLateFeeRule() {
                this.lateFeeRules.push({ type: 'daily', amount: 5, grace_period_days: 0 });
            },
            removeLateFeeRule(index) {
                if (this.lateFeeRules.length > 1) {
                    this.lateFeeRules.splice(index, 1);
                }
            }
         }">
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

                        <!-- Late Fee Terms (Multi-Rule) -->
                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <label class="form-label small fw-bold text-dark mb-0 d-flex align-items-center gap-1.5">
                                    <i class="fa-solid fa-clock-rotate-left text-amber-600"></i>
                                    <span>Política de Recargos por Mora</span>
                                </label>
                                <button type="button" @click="addLateFeeRule()" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-0.5 small fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Agregar Regla</span>
                                </button>
                            </div>

                            <!-- Hidden fallbacks for legacy sync -->
                            <input type="hidden" name="late_fee_type" :value="lateFeeRules[0]?.type || 'none'">
                            <input type="hidden" name="late_fee_amount" :value="lateFeeRules[0]?.amount || 0">
                            <input type="hidden" name="grace_period_days" :value="lateFeeRules[0]?.grace_period_days || 0">

                            <div class="d-flex flex-column gap-2.5">
                                <template x-for="(rule, index) in lateFeeRules" :key="index">
                                    <div class="p-2.5 rounded-3 bg-white border shadow-2xs">
                                        <div class="d-flex justify-content-between align-items-center mb-1.5 pb-1 border-bottom">
                                            <span class="badge rounded-pill bg-light text-dark border px-2 py-0.5 small fw-semibold" style="font-size: 0.7rem;" x-text="'Regla #' + (index + 1)"></span>
                                            <template x-if="lateFeeRules.length > 1">
                                                <button type="button" @click="removeLateFeeRule(index)" class="btn btn-sm btn-outline-danger border-0 p-0 text-danger" title="Eliminar regla" style="font-size: 0.72rem;">
                                                    <i class="fa-solid fa-trash-can me-1"></i> Quitar
                                                </button>
                                            </template>
                                        </div>

                                        <div class="row g-2">
                                            <div class="col-md-5">
                                                <label class="form-label text-muted mb-1" style="font-size: 0.72rem;">Tipo</label>
                                                <select :name="'late_fee_rules[' + index + '][type]'" x-model="rule.type" class="form-select form-select-sm rounded-3">
                                                    <option value="daily">Recargo Diario ($/día tras gracia)</option>
                                                    <option value="fixed">Monto Fijo ($)</option>
                                                    <option value="percentage">Porcentaje (%)</option>
                                                    <option value="none">Sin recargo</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-muted mb-1" style="font-size: 0.72rem;">Valor ($ o %)</label>
                                                <input type="number" step="0.01" min="0" :name="'late_fee_rules[' + index + '][amount]'" x-model="rule.amount" :disabled="rule.type === 'none'" class="form-control form-control-sm rounded-3">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label text-muted mb-1" style="font-size: 0.72rem;">Días Gracia</label>
                                                <input type="number" min="0" :name="'late_fee_rules[' + index + '][grace_period_days]'" x-model="rule.grace_period_days" required class="form-control form-control-sm rounded-3">
                                            </div>
                                        </div>
                                    </div>
                                </template>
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

    <!-- Modal: Registrar Gasto de la Propiedad -->
    <div class="modal fade" id="addExpenseModal" tabindex="-1" aria-labelledby="addExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header p-4 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center text-indigo-200">
                            <i class="fa-solid fa-receipt fs-5"></i>
                        </div>
                        <div>
                            <h5 class="heading-font fw-bold mb-0 text-white" id="addExpenseModalLabel">
                                Registrar Gasto de Propiedad
                            </h5>
                            <p class="small text-indigo-200 mb-0">
                                Inmueble: <strong>{{ $property->name }}</strong>
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data" class="p-4 bg-light bg-opacity-25">
                    @csrf
                    <input type="hidden" name="property_id" value="{{ $property->id }}">
                    <input type="hidden" name="redirect_to" value="property">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">
                                Categoría del Gasto *
                            </label>
                            <select name="category" required class="form-select rounded-3">
                                @foreach($expenseCategories as $catKey => $catData)
                                    <option value="{{ $catKey }}">
                                        {{ $catData['label'] }} / {{ $catData['label_en'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">
                                Monto ($ USD) *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white">$</span>
                                <input type="number" step="0.01" min="0.01" name="amount" required class="form-control rounded-end-3 fw-bold" placeholder="0.00">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">
                                Fecha del Gasto *
                            </label>
                            <input type="date" name="expense_date" value="{{ now()->format('Y-m-d') }}" required class="form-control rounded-3">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">
                                Proveedor / Técnico (Opcional)
                            </label>
                            <input type="text" name="vendor" class="form-control rounded-3" placeholder="Ej: Fontanería López, CFE, Pinturas...">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">
                                Descripción o Detalle
                            </label>
                            <textarea name="description" rows="2" class="form-control rounded-3" placeholder="Ej: Reparación de fuga en baño, compra de cerradura, pintura de fachada..."></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">
                                <i class="fa-solid fa-paperclip text-indigo-600 me-1"></i> Comprobante o Factura (PDF / Imagen)
                            </label>
                            <input type="file" name="receipt" class="form-control rounded-3" accept=".pdf,.jpg,.jpeg,.png,.webp">
                            <div class="form-text small text-muted">Formatos: PDF, JPG, PNG, WEBP (Máx. 10MB). Se guardará en el almacén digital seguro.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center gap-2 pt-3 mt-3 border-top">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                            <i class="fa-solid fa-check me-1.5"></i> Guardar Gasto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
