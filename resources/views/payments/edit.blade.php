<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-invoice-dollar text-emerald-600 me-2"></i> <span x-text="t('payments_edit_title')">Editar Pago</span> #{{ $payment->id }}
                </h2>
                <p class="text-muted small mb-0">{{ $payment->lease->property->name ?? 'Inmueble' }} · {{ $payment->lease->tenant->full_name ?? 'Inquilino' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <i class="fa-solid fa-receipt me-1"></i> <span x-text="t('payments_show_title')">Ver Comprobante</span>
                </a>
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('payments.update', $payment) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Contrato' : 'Lease'">Contrato</span> <span class="text-danger">*</span></label>
                        <select name="lease_id" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
                            @foreach($leases as $l)
                                <option value="{{ $l->id }}" @selected(old('lease_id', $payment->lease_id) == $l->id)>
                                    #{{ $l->id }} — {{ $l->property->name }} ({{ $l->tenant->full_name }})
                                </option>
                            @endforeach
                        </select>
                        @error('lease_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Renta del mes ($ USD)' : 'Monthly rent ($ USD)'">Renta del mes ($ USD)</span> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="amount" value="{{ old('amount', $payment->amount) }}" class="form-control rounded-end-3 @error('amount') is-invalid @enderror" required>
                        </div>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Estado' : 'Status'">Estado</span> <span class="text-danger">*</span></label>
                        @if($payment->installments->isNotEmpty())
                            <div class="small text-muted mb-1">
                                <span x-text="currentLang === 'es' ? 'Este cobro tiene pagos registrados; el estado se calcula con ellos.' : 'This charge has recorded payments; the status follows them.'">Este cobro tiene pagos registrados; el estado se calcula con ellos.</span>
                                <a href="{{ route('payments.show', $payment) }}#abonos" x-text="currentLang === 'es' ? 'Ver pagos' : 'View payments'">Ver pagos</a>
                            </div>
                        @endif
                        <select name="status" class="form-select rounded-3">
                            <option value="pending" @selected(old('status', $payment->status) === 'pending') x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Pending' : 'Pendiente'">Pendiente</option>
                            <option value="paid" @selected(old('status', $payment->status) === 'paid') x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Paid' : 'Pagado'">Pagado</option>
                            <option value="partial" @selected(old('status', $payment->status) === 'partial') x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Partial payment' : 'Abono parcial'">Abono parcial</option>
                            <option value="overdue" @selected(old('status', $payment->status) === 'overdue') x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Overdue' : 'Vencido'">Vencido</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Vencimiento' : 'Due date'">Vencimiento</span> <span class="text-danger">*</span></label>
                        <input type="date" name="due_date" value="{{ old('due_date', $payment->due_date->format('Y-m-d')) }}" class="form-control rounded-3 @error('due_date') is-invalid @enderror" required>
                        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Fecha de pago' : 'Payment date'">Fecha de pago</label>
                        <input type="date" name="payment_date" value="{{ old('payment_date', $payment->payment_date?->format('Y-m-d')) }}" class="form-control rounded-3 @error('payment_date') is-invalid @enderror">
                        @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Método de pago' : 'Payment method'">Método de pago</label>
                        <input name="method" value="{{ old('method', $payment->method) }}" placeholder="Transferencia ACH, Efectivo, Tarjeta..." class="form-control rounded-3">
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Notas' : 'Notes'">Notas</label>
                        <textarea name="notes" rows="3" class="form-control rounded-3">{{ old('notes', $payment->notes) }}</textarea>
                    </div>

                    <!-- Late Fee Clause & Applied Info -->
                    <div class="col-12">
                        <div class="p-3.5 rounded-3 border bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <span class="fw-bold text-dark small d-flex align-items-center gap-1.5">
                                    <i class="fa-solid fa-clock-rotate-left text-amber-600"></i>
                                    <x-tr es="Cláusula de Mora del Contrato Asignado" en="Lease late fee terms" />
                                </span>
                                <div class="text-muted small mt-1">
                                    <x-tr es="Tipo:" en="Type:" /> <strong>{{ ucfirst($payment->lease->late_fee_type) }}</strong> ·
                                    <x-tr es="Monto:" en="Amount:" /> <strong>${{ number_format($payment->lease->late_fee_amount, 2) }}@if($payment->lease->late_fee_type === 'daily')<x-tr es="/día" en="/day" />@endif</strong> ·
                                    <x-tr es="Gracia:" en="Grace:" /> <strong>{{ $payment->lease->grace_period_days }} <x-tr es="días" en="days" /></strong> ·
                                    <x-tr es="Día de cobro:" en="Due day:" /> <strong><x-tr es="Día" en="Day" /> {{ $payment->lease->due_day ?? 5 }} <x-tr es="de cada mes" en="of each month" /></strong>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="text-muted small d-block"><x-tr es="Mora actual liquidada:" en="Current late fee:" /></span>
                                <span class="badge fs-6 {{ $payment->late_fee_applied > 0 ? 'bg-danger text-white' : 'bg-success text-white' }} px-2.5 py-1">
                                    +${{ number_format($payment->late_fee_applied, 2) }} USD
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('payments.index') }}" class="btn btn-light border px-4 rounded-3" x-text="currentLang === 'es' ? 'Cancelar' : 'Cancel'">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #12343b; border-color: #12343b;">
                        <i class="fa-solid fa-check me-1"></i> <span x-text="currentLang === 'es' ? 'Guardar cambios' : 'Save changes'">Guardar cambios</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
