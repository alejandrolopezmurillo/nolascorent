<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-circle-plus text-emerald-600 me-2"></i> <span x-text="t('payments_create_title')">Registrar Nuevo Pago</span>
                </h2>
                <p class="text-muted small mb-0">Emitir o conciliar una cuota de arrendamiento en el libro de pagos</p>
            </div>
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('payments.store') }}">
                @csrf

                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Contrato de Arrendamiento Asignado <span class="text-danger">*</span></label>
                        <select name="lease_id" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
                            <option value="">Selecciona el contrato...</option>
                            @foreach($leases as $l)
                                <option value="{{ $l->id }}" @selected(old('lease_id') == $l->id)>
                                    Contrato #{{ $l->id }} — {{ $l->property->name ?? 'Inmueble' }} ({{ $l->tenant->full_name ?? 'Inquilino' }}) — ${{ number_format($l->monthly_rent, 2) }}/mes
                                </option>
                            @endforeach
                        </select>
                        @error('lease_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Monto / Canon de Renta ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="form-control rounded-end-3 @error('amount') is-invalid @enderror" placeholder="0.00" required>
                        </div>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Estado del Pago <span class="text-danger">*</span></label>
                        <select name="status" class="form-select rounded-3">
                            <option value="pending" @selected(old('status') === 'pending')>Pendiente (Pending)</option>
                            <option value="paid" @selected(old('status') === 'paid')>Pagado / Acreditado (Paid)</option>
                            <option value="partial" @selected(old('status') === 'partial')>Abono Parcial (Partial)</option>
                            <option value="overdue" @selected(old('status') === 'overdue')>Vencido en Mora (Overdue)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Fecha de Vencimiento <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" value="{{ old('due_date', now()->format('Y-m-d')) }}" class="form-control rounded-3 @error('due_date') is-invalid @enderror" required>
                        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Fecha Efectiva de Pago (Opcional)</label>
                        <input type="date" name="payment_date" value="{{ old('payment_date') }}" class="form-control rounded-3 @error('payment_date') is-invalid @enderror">
                        @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Método de Pago</label>
                        <input name="method" value="{{ old('method') }}" placeholder="Transferencia ACH, Efectivo, Tarjeta..." class="form-control rounded-3">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Notas / Referencia Bancaria</label>
                        <textarea name="notes" rows="3" class="form-control rounded-3" placeholder="Número de confirmación, observaciones o condiciones especiales...">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Late fee notice -->
                    <div class="col-12">
                        <div class="p-3 rounded-3 bg-amber-50 border border-amber-200 text-amber-900 small d-flex gap-2 align-items-center">
                            <i class="fa-solid fa-circle-info text-amber-600 fs-5"></i>
                            <span>El sistema calculará y registrará automáticamente cualquier recargo por mora aplicable según la cláusula estipulada en el contrato de arrendamiento.</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('payments.index') }}" class="btn btn-light border px-4 rounded-3">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1"></i> Registrar Pago
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
