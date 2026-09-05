<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-pen-to-square text-rose-600 me-2"></i> Editar Gasto Operativo #{{ $expense->id }}
                </h2>
                <p class="text-muted small mb-0">Actualiza los datos del comprobante, categoría o asignación de propiedad</p>
            </div>
            <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-2xs">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver al Listado' : 'Back to Expenses'">Volver al Listado</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="p-4 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #be123c 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center text-white fs-4">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <h4 class="heading-font fw-bold text-white mb-0">Gasto #{{ $expense->id }}</h4>
                        <p class="small text-white-50 mb-0">Propiedad: {{ $expense->property->name ?? '—' }} · {{ $expense->expense_date ? $expense->expense_date->format('d/m/Y') : '' }}</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('expenses.update', $expense) }}" enctype="multipart/form-data" class="p-4 p-md-5">
                @csrf
                @method('PUT')

                <div class="row g-4 mb-4">
                    <!-- Propiedad -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-building text-indigo-600 me-1"></i> Propiedad Asociada *
                        </label>
                        <select name="property_id" class="form-select rounded-3" required>
                            @foreach($properties as $prop)
                                <option value="{{ $prop->id }}" @selected(old('property_id', $expense->property_id) == $prop->id)>
                                    {{ $prop->name }} ({{ $prop->address }}, {{ $prop->city }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Categoría -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-tags text-indigo-600 me-1"></i> Categoría del Gasto *
                        </label>
                        <select name="category" class="form-select rounded-3" required>
                            @foreach($categories as $catKey => $catData)
                                <option value="{{ $catKey }}" @selected(old('category', $expense->category) === $catKey)>
                                    {{ $catData['label'] }} / {{ $catData['label_en'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Importe / Monto -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-dollar-sign text-emerald-600 me-1"></i> Monto / Importe (USD) *
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-dark fw-bold">$</span>
                            <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount', $expense->amount) }}" class="form-control rounded-end-3" required placeholder="0.00">
                        </div>
                    </div>

                    <!-- Fecha de Facturación -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-regular fa-calendar text-indigo-600 me-1"></i> Fecha del Gasto *
                        </label>
                        <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date ? $expense->expense_date->format('Y-m-d') : '') }}" class="form-control rounded-3" required>
                    </div>

                    <!-- Proveedor / Beneficiario -->
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-store text-slate-500 me-1"></i> Proveedor / Empresa / Prestador del Servicio
                        </label>
                        <input type="text" name="vendor" value="{{ old('vendor', $expense->vendor) }}" class="form-control rounded-3" placeholder="Ej: Home Depot, Contratista Electricidad, Compañía de Gas...">
                    </div>

                    <!-- Descripción -->
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-align-left text-slate-500 me-1"></i> Descripción del Egreso
                        </label>
                        <textarea name="description" rows="3" class="form-control rounded-3" placeholder="Detalles de la compra, factura o servicio técnico ejecutado...">{{ old('description', $expense->description) }}</textarea>
                    </div>

                    <!-- Comprobante / Recibo Adjunto -->
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-paperclip text-slate-500 me-1"></i> Comprobante / Factura (PDF, Imagen)
                        </label>
                        @if($expense->receipt_path)
                            <div class="p-3 bg-light rounded-3 border mb-2 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-file-invoice text-indigo-600 fs-5"></i>
                                    <div>
                                        <span class="fw-bold small text-dark d-block">Comprobante guardado actualmente</span>
                                        <span class="text-muted small">Haz clic en ver para consultarlo</span>
                                    </div>
                                </div>
                                <a href="{{ route('expenses.receipt', $expense) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-2xs">
                                    <i class="fa-solid fa-eye me-1"></i> Ver Comprobante
                                </a>
                            </div>
                        @endif
                        <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control rounded-3">
                        <span class="form-text small text-muted">Deja vacío si deseas conservar el comprobante actual. Formatos admitidos: PDF, JPG, PNG (máx. 10MB).</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('expenses.index') }}" class="btn btn-light rounded-pill px-4">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1.5"></i> Actualizar Gasto
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
