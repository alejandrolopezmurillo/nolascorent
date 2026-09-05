<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-receipt text-rose-600 me-2"></i> <span x-text="t('expenses_title')">Control de Gastos</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('expenses_subtitle')">
                    Registro de egresos operativos, reparaciones, servicios e impuestos por propiedad
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs fw-semibold"
                        style="background: #4f46e5; border-color: #4f46e5;"
                        data-bs-toggle="modal" data-bs-target="#createExpenseModal">
                    <i class="fa-solid fa-plus me-1"></i> <span x-text="t('expenses_btn_new')">+ Registrar Gasto</span>
                </button>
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

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Expense KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-rose-50 text-rose-600 d-flex align-items-center justify-content-center fs-4 shadow-2xs" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('expenses_stat_total')">Gastos Históricos</div>
                        <div class="heading-font fw-bold fs-4 text-rose-600">${{ number_format($totalAllTime ?? 0, 2) }}</div>
                        <div class="small text-muted" style="font-size: 0.70rem;">Total acumulado de todas las propiedades</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-indigo-50 text-indigo-600 d-flex align-items-center justify-content-center fs-4 shadow-2xs" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('expenses_stat_month')">Gastos de Este Mes</div>
                        <div class="heading-font fw-bold fs-4 text-indigo-600">${{ number_format($totalThisMonth ?? 0, 2) }}</div>
                        <div class="small text-muted" style="font-size: 0.70rem;">Egresos facturados en {{ now()->translatedFormat('F Y') }}</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-amber-50 text-amber-600 d-flex align-items-center justify-content-center fs-4 shadow-2xs" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-filter-circle-dollar"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('expenses_stat_filtered')">Total Filtrado</div>
                        <div class="heading-font fw-bold fs-4 text-amber-600">${{ number_format($filteredTotal ?? 0, 2) }}</div>
                        <div class="small text-muted" style="font-size: 0.70rem;">
                            {{ $expenses->total() }} {{ $expenses->total() === 1 ? 'registro según criterios' : 'registros según criterios' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="bg-white rounded-4 border p-3.5 shadow-2xs mb-4">
            <form method="GET" action="{{ route('expenses.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label small text-muted mb-1" x-text="t('expenses_tbl_property')">Propiedad</label>
                    <select name="property_id" class="form-select form-select-sm rounded-3">
                        <option value="" x-text="t('expenses_filter_all_properties')">Todas las propiedades</option>
                        @foreach($properties as $prop)
                            <option value="{{ $prop->id }}" {{ request('property_id') == $prop->id ? 'selected' : '' }}>
                                {{ $prop->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label small text-muted mb-1" x-text="t('expenses_tbl_category')">Categoría</label>
                    <select name="category" class="form-select form-select-sm rounded-3">
                        <option value="" x-text="t('expenses_filter_all_categories')">Todas las categorías</option>
                        @foreach($categories as $catKey => $catData)
                            <option value="{{ $catKey }}" {{ request('category') == $catKey ? 'selected' : '' }}>
                                {{ $catData['label'] }} / {{ $catData['label_en'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label small text-muted mb-1">Desde</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control form-control-sm rounded-3">
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label small text-muted mb-1">Hasta</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control form-control-sm rounded-3">
                </div>

                <div class="col-lg-2 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill w-100 fw-semibold" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> <span x-text="t('expenses_filter_apply')">Filtrar</span>
                    </button>
                    @if(request()->hasAny(['property_id', 'category', 'start_date', 'end_date']))
                        <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill" title="Limpiar Filtros">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Expenses Ledger Table -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('expenses_tbl_property')">Propiedad</th>
                            <th x-text="t('expenses_tbl_category')">Categoría</th>
                            <th x-text="t('expenses_tbl_date')">Fecha</th>
                            <th x-text="t('expenses_tbl_desc')">Descripción / Proveedor</th>
                            <th class="text-end" x-text="t('expenses_tbl_amount')">Monto</th>
                            <th class="text-center" x-text="t('expenses_tbl_receipt')">Comprobante</th>
                            <th class="text-end pe-4" x-text="t('expenses_tbl_actions')">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $exp)
                            @php
                                $catMeta = $exp->categoryMeta();
                            @endphp
                            <tr class="clickable-row" onclick="window.location='{{ route('expenses.edit', $exp) }}'">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="{{ route('expenses.edit', $exp) }}" class="text-decoration-none">
                                            <div class="w-10 h-10 rounded-3 bg-indigo-50 text-indigo-600 d-flex align-items-center justify-content-center fw-bold shrink-0">
                                                <i class="fa-solid fa-building"></i>
                                            </div>
                                        </a>
                                        <div>
                                            <a href="{{ route('expenses.edit', $exp) }}" class="fw-bold text-dark text-decoration-none hover:text-indigo-600 heading-font d-block">
                                                {{ $exp->property->name }}
                                            </a>
                                            <div class="small text-muted" style="font-size: 0.72rem;">{{ $exp->property->city }}, {{ $exp->property->state }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge rounded-pill px-2.5 py-1 fw-semibold d-inline-flex align-items-center gap-1.5 border {{ $catMeta['color'] }}"
                                          style="font-size: 0.72rem;">
                                        <i class="fa-solid {{ $catMeta['icon'] }}"></i>
                                        <span x-text="currentLang === 'es' ? '{{ $catMeta['label'] }}' : '{{ $catMeta['label_en'] }}'">
                                            {{ $catMeta['label'] }}
                                        </span>
                                    </span>
                                </td>

                                <td>
                                    <div class="small text-dark fw-medium">
                                        {{ $exp->expense_date ? $exp->expense_date->format('d/m/Y') : '—' }}
                                    </div>
                                </td>

                                <td>
                                    <a href="{{ route('expenses.edit', $exp) }}" class="fw-semibold text-dark small text-decoration-none hover:text-indigo-600 d-block">
                                        {{ $exp->description ?: 'Sin descripción' }}
                                    </a>
                                    @if($exp->vendor)
                                        <div class="text-muted small" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-store me-1 text-slate-400"></i>{{ $exp->vendor }}
                                        </div>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('expenses.edit', $exp) }}" class="fw-bold text-rose-600 text-decoration-none hover:underline">
                                        -${{ number_format($exp->amount, 2) }}
                                    </a>
                                </td>

                                <td class="text-center" onclick="event.stopPropagation()">
                                    @if($exp->receipt_path)
                                        <a href="{{ route('expenses.receipt', $exp) }}" target="_blank"
                                           class="btn btn-xs btn-outline-indigo rounded-pill px-2.5 py-1 text-indigo-600 border-indigo-200 hover:bg-indigo-50"
                                           style="font-size: 0.72rem;" title="Ver comprobante adjunto">
                                            <i class="fa-solid fa-paperclip me-1"></i> Recibo
                                        </a>
                                    @else
                                        <span class="text-slate-300 small" style="font-size: 0.72rem;">Sin adjunto</span>
                                    @endif
                                </td>

                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('expenses.edit', $exp) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-indigo-600 shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                                        </a>
                                        <form method="POST" action="{{ route('expenses.destroy', $exp) }}" onsubmit="return confirm('¿Confirmas eliminar este gasto de ${{ number_format($exp->amount, 2) }}?')" class="d-inline">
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
                                    <i class="fa-solid fa-receipt fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold" x-text="t('expenses_empty_title')">No hay gastos registrados.</p>
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold"
                                            style="background: #4f46e5; border-color: #4f46e5;"
                                            data-bs-toggle="modal" data-bs-target="#createExpenseModal">
                                        <span x-text="t('expenses_empty_btn')">Registrar Primer Gasto</span>
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($expenses->hasPages())
                <div class="p-3 border-top">
                    {{ $expenses->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal: Registrar Gasto Global -->
    <div class="modal fade" id="createExpenseModal" tabindex="-1" aria-labelledby="createExpenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header p-4 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center text-indigo-200">
                            <i class="fa-solid fa-receipt fs-5"></i>
                        </div>
                        <div>
                            <h5 class="heading-font fw-bold mb-0 text-white" id="createExpenseModalLabel">
                                Registrar Gasto Operativo
                            </h5>
                            <p class="small text-indigo-200 mb-0">
                                Asigna el gasto a una propiedad y sube factura o comprobante
                            </p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data" class="p-4 bg-light bg-opacity-25">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">
                                Inmueble / Propiedad *
                            </label>
                            <select name="property_id" required class="form-select rounded-3">
                                <option value="">Seleccione el inmueble...</option>
                                @foreach($properties as $p)
                                    <option value="{{ $p->id }}" {{ request('property_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} — {{ $p->address }}, {{ $p->city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-dark mb-1">
                                Categoría del Gasto *
                            </label>
                            <select name="category" required class="form-select rounded-3">
                                @foreach($categories as $catKey => $catData)
                                    <option value="{{ $catKey }}" {{ request('category') == $catKey ? 'selected' : '' }}>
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
                                Proveedor / Empresa (Opcional)
                            </label>
                            <input type="text" name="vendor" class="form-control rounded-3" placeholder="Ej: Pinturas Comex, Plomería...">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">
                                Descripción o Detalle
                            </label>
                            <textarea name="description" rows="2" class="form-control rounded-3" placeholder="Ej: Cambio de cerraduras, reparación eléctrica, recibo de agua..."></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark mb-1">
                                <i class="fa-solid fa-paperclip text-indigo-600 me-1"></i> Comprobante o Factura (PDF / Imagen)
                            </label>
                            <input type="file" name="receipt" class="form-control rounded-3" accept=".pdf,.jpg,.jpeg,.png,.webp">
                            <div class="form-text small text-muted">Formatos permitidos: PDF, JPG, PNG, WEBP (Máx. 10MB).</div>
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
