<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-circle-plus text-indigo-600 me-2"></i> <span x-text="t('leases_create_title')">Nuevo Contrato de Arrendamiento</span>
                </h2>
                <p class="text-muted small mb-0">Vincular inmueble, arrendatario, términos financieros y política de mora</p>
            </div>
            <a href="{{ route('leases.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('leases.store') }}">
                @csrf

                <div class="row g-4">
                    <!-- Unit and Tenant Association -->
                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark">Inmueble / Propiedad <span class="text-danger">*</span></label>
                        <select name="property_id" class="form-select rounded-3 @error('property_id') is-invalid @enderror" required>
                            <option value="">Selecciona un inmueble...</option>
                            @foreach($properties as $p)
                                <option value="{{ $p->id }}" @selected(old('property_id') == $p->id)>
                                    {{ $p->name }} — ${{ number_format($p->monthly_rent, 2) }}/mes ({{ ucfirst($p->property_type) }})
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark">Arrendatario <span class="text-danger">*</span></label>
                        <select name="tenant_id" class="form-select rounded-3 @error('tenant_id') is-invalid @enderror" required>
                            <option value="">Selecciona un inquilino...</option>
                            @foreach($tenants as $t)
                                <option value="{{ $t->id }}" @selected(old('tenant_id') == $t->id)>
                                    {{ $t->full_name }} ({{ $t->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('tenant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Unidad / Apto # <span class="text-muted fw-normal">(Opcional)</span></label>
                        <input type="text" name="unit_number" value="{{ old('unit_number') }}" class="form-control rounded-3" placeholder="Ej. Apto 101, Suite B">
                    </div>

                    <!-- Contract Term Dates -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Fecha de Inicio <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" class="form-control rounded-3 @error('start_date') is-invalid @enderror" required>
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Fecha de Finalización <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" value="{{ old('end_date', now()->addYear()->format('Y-m-d')) }}" class="form-control rounded-3 @error('end_date') is-invalid @enderror" required>
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Financial Terms -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Canon Mensual ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent', 125) }}" class="form-control rounded-end-3" placeholder="125.00" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Día de Cobro Mensual (1-31) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-calendar-day"></i></span>
                            <input type="number" name="due_day" min="1" max="31" value="{{ old('due_day', 5) }}" class="form-control rounded-end-3" placeholder="5" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Depósito en Garantía ($ USD)</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="security_deposit" value="{{ old('security_deposit', 0) }}" class="form-control rounded-end-3" placeholder="0.00">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Estado del Contrato <span class="text-danger">*</span></label>
                        <select name="status" class="form-select rounded-3">
                            <option value="active" @selected(old('status', 'active') === 'active')>Vigente (Active)</option>
                            <option value="draft" @selected(old('status') === 'draft')>Borrador (Draft)</option>
                            <option value="expired" @selected(old('status') === 'expired')>Vencido (Expired)</option>
                            <option value="terminated" @selected(old('status') === 'terminated')>Finalizado (Terminated)</option>
                        </select>
                    </div>

                    <!-- Late Fee Policy Section -->
                    <div class="col-12">
                        <div class="p-3.5 rounded-3 bg-light border">
                            <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-clock-rotate-left text-amber-600"></i>
                                Política de Recargos por Mora Contractual
                            </h6>
                            <p class="text-muted small mb-3">Estipula cómo se calcularán los recargos cuando los pagos se realicen después de la fecha límite y del periodo de gracia.</p>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark">Tipo de Recargo</label>
                                    <select name="late_fee_type" class="form-select form-select-sm rounded-3">
                                        <option value="daily" @selected(old('late_fee_type', 'daily') === 'daily')>Recargo Diario ($/día tras gracia)</option>
                                        <option value="fixed" @selected(old('late_fee_type') === 'fixed')>Monto Fijo ($)</option>
                                        <option value="percentage" @selected(old('late_fee_type') === 'percentage')>Porcentaje (%)</option>
                                        <option value="none" @selected(old('late_fee_type') === 'none')>Ninguno</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark">Valor del Recargo ($ o %)</label>
                                    <input type="number" step="0.01" name="late_fee_amount" value="{{ old('late_fee_amount', 5) }}" class="form-control form-control-sm rounded-3" placeholder="Ej: 5 o 50">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-dark">Días de Gracia</label>
                                    <input type="number" name="grace_period_days" value="{{ old('grace_period_days', 10) }}" class="form-control form-control-sm rounded-3" min="0" required>
                                </div>

                                <div class="col-12">
                                    <div class="small text-muted bg-white p-2.5 rounded-2 border">
                                        <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                        <strong>Regla de cálculo diario:</strong> Para un canon de <strong>$125 USD</strong> con vencimiento el <strong>día 5</strong> y <strong>10 días de gracia</strong> (hasta el día 15), si el inquilino paga el día 16 acumulará <strong>$5 USD</strong> (total $130), el día 17 acumulará <strong>$10 USD</strong> (total $135), y así sucesivamente.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('leases.index') }}" class="btn btn-light border px-4 rounded-3">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1"></i> Crear Contrato
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
