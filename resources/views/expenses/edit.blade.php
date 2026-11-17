<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-pen-to-square text-rose-600 me-2"></i> <x-tr es="Editar Gasto Operativo #" en="Edit expense #" />{{ $expense->id }}
                </h2>
                <p class="text-muted small mb-0"><x-tr es="Actualiza los datos del comprobante, categoría o asignación de propiedad" en="Update the receipt, category or property of this expense" /></p>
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
                        <h4 class="heading-font fw-bold text-white mb-0"><x-tr es="Gasto #" en="Expense #" />{{ $expense->id }}</h4>
                        <p class="small text-white-50 mb-0"><x-tr es="Propiedad:" en="Property:" /> {{ $expense->property->name ?? '—' }} · {{ $expense->expense_date ? $expense->expense_date->format('m/d/Y') : '' }}</p>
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
                            <i class="fa-solid fa-building text-indigo-600 me-1"></i> <x-tr es="Propiedad Asociada *" en="Property *" />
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
                            <i class="fa-solid fa-tags text-indigo-600 me-1"></i> <x-tr es="Categoría del Gasto *" en="Expense category *" />
                        </label>
                        <select name="category" class="form-select rounded-3" required>
                            @foreach($categories as $catKey => $catData)
                                <option value="{{ $catKey }}" @selected(old('category', $expense->category) === $catKey) x-text="(((typeof currentLang !== 'undefined' &amp;&amp; currentLang) || (typeof lang !== 'undefined' &amp;&amp; lang) || 'es') === 'en') ? '{{ $catData['label_en'] }}' : '{{ $catData['label'] }}'">{{ $catData['label'] }}</option>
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
                            <i class="fa-regular fa-calendar text-indigo-600 me-1"></i> <x-tr es="Fecha del Gasto *" en="Expense date *" />
                        </label>
                        <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date ? $expense->expense_date->format('Y-m-d') : '') }}" class="form-control rounded-3" required>
                    </div>

                    <!-- Proveedor / Beneficiario -->
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-store text-slate-500 me-1"></i> Proveedor / Empresa / Prestador del Servicio
                        </label>
                        <input type="text" name="vendor" value="{{ old('vendor', $expense->vendor) }}" class="form-control rounded-3" placeholder="Ej: Home Depot, Contratista Electricidad, Compañía de Gas..." :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'E.g. Home Depot, electrician, gas company…' : 'Ej: Home Depot, Contratista Electricidad, Compañía de Gas...'">
                    </div>

                    <!-- Descripción -->
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-align-left text-slate-500 me-1"></i> <x-tr es="Descripción del Egreso" en="Description" />
                        </label>
                        <textarea name="description" rows="3" class="form-control rounded-3" placeholder="Detalles de la compra, factura o servicio técnico ejecutado..." :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Details of the purchase, invoice or service…' : 'Detalles de la compra, factura o servicio técnico ejecutado...'">{{ old('description', $expense->description) }}</textarea>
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
                                        <span class="fw-bold small text-dark d-block"><x-tr es="Comprobante guardado actualmente" en="Current receipt" /></span>
                                        <span class="text-muted small"><x-tr es="Haz clic en ver para consultarlo" en="Click view to open it" /></span>
                                    </div>
                                </div>
                                <a href="{{ route('expenses.receipt', $expense) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-2xs">
                                    <i class="fa-solid fa-eye me-1"></i> <x-tr es="Ver Comprobante" en="View receipt" />
                                </a>
                            </div>
                        @endif
                        <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png,.webp" class="form-control rounded-3">
                        <span class="form-text small text-muted"><x-tr es="Deja vacío si deseas conservar el comprobante actual. Formatos admitidos: PDF, JPG, PNG (máx. 10MB)." en="Leave empty to keep the current receipt. Formats: PDF, JPG, PNG (max 10 MB)." /></span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('expenses.index') }}" class="btn btn-light rounded-pill px-4">
                        <x-tr es="Cancelar" en="Cancel" />
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: #12343b; border-color: #12343b;">
                        <i class="fa-solid fa-check me-1.5"></i> <x-tr es="Actualizar Gasto" en="Update expense" />
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
