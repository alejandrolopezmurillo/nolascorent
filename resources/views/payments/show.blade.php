<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-receipt text-emerald-600 me-2"></i> <span x-text="t('payments_show_title')">Comprobante de Pago</span> #{{ $payment->id }}
                </h2>
                <p class="text-muted small mb-0">{{ $payment->lease->property->name ?? 'Inmueble' }} · {{ $payment->lease->tenant->full_name ?? 'Inquilino' }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @if($payment->status !== 'paid')
                    <form method="POST" action="{{ route('payments.sendReminder', $payment) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-warning rounded-pill px-3 shadow-2xs fw-semibold">
                            <i class="fa-solid fa-bell me-1"></i> <span x-text="currentLang === 'es' ? 'Enviar Recordatorio al Inquilino' : 'Send Reminder to Tenant'">Enviar Recordatorio al Inquilino</span>
                        </button>
                    </form>
                @endif
                @if(in_array($payment->status, ['paid', 'partial'], true))
                    <form method="POST" action="{{ route('payments.sendReceipt', $payment) }}" class="d-inline" onsubmit="return confirm('¿Enviar la factura al inquilino por correo y WhatsApp? / Send the receipt to the tenant by email and WhatsApp?')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-2xs fw-semibold">
                            <i class="fa-regular fa-paper-plane me-1"></i> <span x-text="currentLang === 'es' ? 'Enviar factura' : 'Send receipt'">Enviar factura</span>
                        </button>
                    </form>
                @endif
                <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs fw-semibold" style="background: #12343b; border-color: #12343b;">
                    <i class="fa-solid fa-file-pdf me-1"></i> <span x-text="currentLang === 'es' ? 'Descargar Recibo PDF (QR)' : 'Download PDF Receipt (QR)'">Descargar Recibo PDF (QR)</span>
                </a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <i class="fa-solid fa-print me-1"></i> <span x-text="currentLang === 'es' ? 'Imprimir' : 'Print'">Imprimir</span>
                </button>
                <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-light border rounded-pill px-3 text-dark">
                    <i class="fa-solid fa-pen-to-square me-1"></i> <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                </a>
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-warning alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <!-- Official Voucher Card -->
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <!-- Voucher Header -->
            <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4 flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-emerald-50 text-emerald-600 d-flex align-items-center justify-content-center fs-3">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div>
                        <h4 class="heading-font fw-bold text-dark mb-0">{{ mb_strtoupper($payment->lease->property->user?->brandName('Nolascorent Enterprise') ?? 'Nolascorent Enterprise') }}</h4>
                        <span class="text-muted small" x-text="currentLang === 'es' ? 'Recibo oficial de pago' : 'Official payment receipt'">Recibo oficial de pago</span>
                    </div>
                </div>

                <div class="text-md-end">
                    <x-status-chip kind="payment" :value="$payment->status" />
                    <div class="text-muted small mt-1 font-monospace">Ref: VCH-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>

            <!-- Meta Data Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border h-100">
                        <div class="text-muted small mb-1" x-text="currentLang === 'es' ? 'Inmueble y contrato' : 'Property and lease'">Inmueble y contrato</div>
                        <h6 class="fw-bold text-dark mb-1">{{ $payment->lease->property->name ?? 'Propiedad' }}</h6>
                        <p class="text-muted small mb-2">{{ $payment->lease->property->address }}, {{ $payment->lease->property->city }}</p>
                        <span class="badge bg-white text-indigo-700 border small"><span x-text="currentLang === 'es' ? 'Contrato' : 'Lease'">Contrato</span> #{{ $payment->lease_id }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border h-100">
                        <div class="text-muted small mb-1" x-text="currentLang === 'es' ? 'Inquilino' : 'Tenant'">Inquilino</div>
                        <h6 class="fw-bold text-dark mb-1">{{ $payment->lease->tenant->full_name ?? 'Inquilino' }}</h6>
                        <p class="text-muted small mb-1">{{ $payment->lease->tenant->email ?? '' }}</p>
                        <p class="text-muted small mb-0">{{ $payment->lease->tenant->phone ?? '' }}</p>
                    </div>
                </div>
            </div>

            <!-- Financial Settlement Breakdown Table -->
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr class="small text-muted text-uppercase">
                            <th x-text="currentLang === 'es' ? 'Concepto' : 'Item'">Concepto</th>
                            <th x-text="currentLang === 'es' ? 'Vencimiento' : 'Due date'">Vencimiento</th>
                            <th x-text="currentLang === 'es' ? 'Último pago' : 'Last payment'">Último pago</th>
                            <th x-text="currentLang === 'es' ? 'Método' : 'Method'">Método</th>
                            <th class="text-end" x-text="currentLang === 'es' ? 'Importe' : 'Amount'">Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong class="text-dark" x-text="currentLang === 'es' ? 'Renta mensual' : 'Monthly rent'">Renta mensual</strong>
                                <div class="text-muted small" style="font-size: 0.72rem;"><span x-text="currentLang === 'es' ? 'Contrato' : 'Lease'">Contrato</span> #{{ $payment->lease_id }}</div>
                            </td>
                            <td>{{ $payment->due_date->format('m/d/Y') }}</td>
                            <td>{!! $payment->payment_date ? e($payment->payment_date->format('m/d/Y')) : '<span x-text="currentLang === \'es\' ? \'Pendiente\' : \'Pending\'">Pendiente</span>' !!}</td>
                            <td>{{ $payment->installments->last()?->methodLabel() ?? ($payment->method ?: '—') }}</td>
                            <td class="text-end fw-bold text-dark">${{ number_format($payment->amount, 2) }}</td>
                        </tr>
                        @if($payment->late_fee_applied > 0)
                            <tr>
                                <td colspan="4">
                                    <div class="text-danger fw-semibold">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i> <span x-text="currentLang === 'es' ? 'Recargo por mora' : 'Late fee'">Recargo por mora</span>
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-danger">${{ number_format($payment->late_fee_applied, 2) }}</td>
                            </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="4" class="text-end fw-bold text-dark" x-text="currentLang === 'es' ? 'Total del mes' : 'Month total'">Total del mes</td>
                            <td class="text-end fw-bold fs-6 text-dark">${{ number_format($payment->totalAmount(), 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-semibold text-dark" x-text="currentLang === 'es' ? 'Recibido' : 'Received'">Recibido</td>
                            <td class="text-end fw-bold text-emerald-600">${{ number_format($payment->amountPaid(), 2) }}</td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="4" class="text-end fw-bold fs-6 text-dark" x-text="currentLang === 'es' ? 'Saldo pendiente' : 'Balance due'">Saldo pendiente</td>
                            <td class="text-end fw-bold fs-5 {{ $payment->balanceDue() > 0 ? 'text-danger' : 'text-emerald-600' }}">${{ number_format($payment->balanceDue(), 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Payments received toward this charge -->
            <div class="nr-installments mb-4" id="abonos" x-data="{ adding: {{ $errors->any() || $payment->balanceDue() > 0 ? 'true' : 'false' }} }">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div>
                        <div class="fw-bold text-dark"><i class="fa-solid fa-coins text-emerald-600 me-1"></i> <span x-text="currentLang === 'es' ? 'Pagos recibidos' : 'Payments received'">Pagos recibidos</span> · {{ $payment->installments->count() }}</div>
                        <div class="small text-muted" x-text="currentLang === 'es' ? 'Registre cada pago por separado; se suman al total del mes.' : 'Record each payment separately; they add up toward the month total.'">Registre cada pago por separado; se suman al total del mes.</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-success rounded-pill px-3" @click="adding = ! adding">
                        <i class="fa-solid fa-plus me-1"></i><span x-text="currentLang === 'es' ? 'Agregar pago' : 'Add payment'">Agregar pago</span>
                    </button>
                </div>

                @if($payment->installments->isNotEmpty())
                    <div class="table-responsive mb-2">
                        <table class="nr-installment-list bg-white rounded-3">
                            <thead>
                                <tr>
                                    <th x-text="currentLang === 'es' ? 'Fecha' : 'Date'">Fecha</th>
                                    <th x-text="currentLang === 'es' ? 'Método' : 'Method'">Método</th>
                                    <th class="d-none d-md-table-cell" x-text="currentLang === 'es' ? 'Referencia' : 'Reference'">Referencia</th>
                                    <th class="text-end" x-text="currentLang === 'es' ? 'Monto' : 'Amount'">Monto</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payment->installments as $installment)
                                    <tr>
                                        <td>{{ $installment->paid_on->format('m/d/Y') }}</td>
                                        @php
                                            $methodNames = \App\Models\PaymentInstallment::METHODS[$installment->method] ?? null;
                                        @endphp
                                        <td>
                                            @if($methodNames)
                                                <span x-text="currentLang === 'es' ? '{{ $methodNames['es'] }}' : '{{ $methodNames['en'] }}'">{{ $methodNames['es'] }}</span>
                                            @else
                                                {{ $installment->method ?: '—' }}
                                            @endif
                                            @if($installment->reference)
                                                <div class="d-md-none text-muted small">{{ $installment->reference }}</div>
                                            @endif
                                        </td>
                                        <td class="text-muted d-none d-md-table-cell">{{ $installment->reference ?: '—' }}</td>
                                        <td class="text-end fw-bold text-dark">${{ number_format($installment->amount, 2) }}</td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ route('payments.installments.destroy', [$payment, $installment]) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este pago? / Delete this payment?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="nr-icon-btn is-danger" :title="currentLang === 'es' ? 'Eliminar' : 'Delete'" aria-label="Eliminar"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif($payment->status === 'paid')
                    <div class="small text-muted mb-2" x-text="currentLang === 'es' ? 'Marcado como pagado completo antes de registrar pagos por separado.' : 'Marked paid in full before payments were recorded separately.'">Marcado como pagado completo antes de registrar pagos por separado.</div>
                @else
                    <div class="small text-muted mb-2" x-text="currentLang === 'es' ? 'Aún no se ha recibido ningún pago.' : 'No payment received yet.'">Aún no se ha recibido ningún pago.</div>
                @endif

                <form method="POST" action="{{ route('payments.installments.store', $payment) }}" class="nr-installment-row mb-0" x-show="adding" x-cloak>
                    @csrf
                    <div class="nr-installment-field">
                        <label class="form-label small text-muted mb-1" for="installment_amount" x-text="currentLang === 'es' ? 'Monto' : 'Amount'">Monto</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">$</span>
                            <input id="installment_amount" type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount', $payment->balanceDue() > 0 ? number_format($payment->balanceDue(), 2, '.', '') : '') }}" class="form-control @error('amount') is-invalid @enderror" required>
                        </div>
                        @error('amount')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="nr-installment-field">
                        <label class="form-label small text-muted mb-1" for="installment_paid_on" x-text="currentLang === 'es' ? 'Fecha' : 'Date'">Fecha</label>
                        <input id="installment_paid_on" type="date" name="paid_on" value="{{ old('paid_on', now()->format('Y-m-d')) }}" class="form-control form-control-sm">
                    </div>
                    <div class="nr-installment-field">
                        <label class="form-label small text-muted mb-1" for="installment_method" x-text="currentLang === 'es' ? 'Método' : 'Method'">Método</label>
                        <select id="installment_method" name="method" class="form-select form-select-sm">
                            @foreach(\App\Models\PaymentInstallment::METHODS as $methodKey => $methodLabels)
                                <option value="{{ $methodKey }}" @selected(old('method', 'check') === $methodKey) x-text="currentLang === 'es' ? '{{ $methodLabels['es'] }}' : '{{ $methodLabels['en'] }}'">{{ $methodLabels['es'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="nr-installment-field is-wide">
                        <label class="form-label small text-muted mb-1" for="installment_reference" x-text="currentLang === 'es' ? 'Referencia (n.º de cheque, confirmación…)' : 'Reference (check #, confirmation…)'">Referencia</label>
                        <input id="installment_reference" type="text" name="reference" maxlength="255" value="{{ old('reference') }}" class="form-control form-control-sm">
                    </div>
                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 align-self-end">
                        <i class="fa-solid fa-check me-1"></i><span x-text="currentLang === 'es' ? 'Guardar pago' : 'Save payment'">Guardar pago</span>
                    </button>
                </form>
            </div>

            <!-- Lease Policy Summary -->
            @php
                $feeTypes = ['daily' => ['diaria', 'daily'], 'fixed' => ['fija', 'fixed'], 'percentage' => ['porcentaje', 'percentage'], 'none' => ['sin mora', 'none']];
                [$feeTypeEs, $feeTypeEn] = $feeTypes[$payment->lease->late_fee_type] ?? [$payment->lease->late_fee_type, $payment->lease->late_fee_type];
                $feeAmount = '$'.number_format((float) $payment->lease->late_fee_amount, 2);
                $graceDays = (int) $payment->lease->grace_period_days;
                $leaseDueDay = $payment->lease->due_day ?? 5;
            @endphp
            <div class="p-3 bg-slate-50 rounded-3 border mb-4 small d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="fw-bold text-dark d-flex align-items-center gap-1.5">
                        <i class="fa-solid fa-scale-balanced text-indigo-600"></i>
                        <span x-text="currentLang === 'es' ? 'Mora del contrato #{{ $payment->lease_id }}' : 'Lease #{{ $payment->lease_id }} late fee'">Mora del contrato #{{ $payment->lease_id }}</span>
                    </span>
                    <span class="text-muted" x-text="currentLang === 'es'
                        ? 'Tipo: {{ $feeTypeEs }} · Tarifa: {{ $feeAmount }} · Gracia: {{ $graceDays }} días · Vence el día {{ $leaseDueDay }} de cada mes'
                        : 'Type: {{ $feeTypeEn }} · Rate: {{ $feeAmount }} · Grace: {{ $graceDays }} days · Due on day {{ $leaseDueDay }} of each month'">Tipo: {{ $feeTypeEs }} · Tarifa: {{ $feeAmount }} · Gracia: {{ $graceDays }} días · Vence el día {{ $leaseDueDay }} de cada mes</span>
                </div>
                <div>
                    @if($payment->late_fee_applied > 0)
                        <span class="nr-chip is-bad"><span x-text="currentLang === 'es' ? 'Mora aplicada' : 'Late fee'">Mora aplicada</span>: +${{ number_format($payment->late_fee_applied, 2) }}</span>
                    @else
                        <span class="nr-chip is-ok" x-text="currentLang === 'es' ? 'Sin mora' : 'No late fee'">Sin mora</span>
                    @endif
                </div>
            </div>

            <!-- Scannable QR Code Verification Box -->
            <div class="p-3.5 rounded-4 border bg-light bg-opacity-50 mb-4">
                <div class="row align-items-center g-3">
                    <div class="col-auto text-center">
                        <div class="p-2 bg-white rounded-3 border shadow-2xs d-inline-block">
                            <img src="{{ $qrDataUri }}" alt="QR Code" width="125" height="125" class="d-block">
                        </div>
                    </div>
                    <div class="col">
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <span class="nr-chip is-ok"><span x-text="currentLang === 'es' ? 'Recibo verificable' : 'Verifiable receipt'">Recibo verificable</span></span>
                            <span class="text-muted small font-monospace" style="font-size: 0.72rem;">Ref: {{ $payment->receiptReference() }}</span>
                        </div>
                        <h6 class="heading-font fw-bold text-dark mb-1" x-text="currentLang === 'es' ? 'Escanee el código para comprobar el recibo' : 'Scan the code to check the receipt'">Escanee el código para comprobar el recibo</h6>
                        <p class="text-muted small mb-2" style="font-size: 0.82rem;" x-text="currentLang === 'es' ? 'Con la cámara de cualquier celular se abre la página que confirma que este pago es auténtico.' : 'Any phone camera opens the page that confirms this payment is genuine.'">
                            Con la cámara de cualquier celular se abre la página que confirma que este pago es auténtico.
                        </p>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <a href="{{ $verificationUrl }}" target="_blank" class="btn btn-xs btn-outline-dark rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> <span x-text="currentLang === 'es' ? 'Abrir validación' : 'Open verification'">Abrir validación</span>
                            </a>
                            <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="btn btn-xs btn-outline-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-download me-1"></i> <span x-text="currentLang === 'es' ? 'Descargar PDF' : 'Download PDF'">Descargar PDF</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top text-muted small">
                <span><span x-text="currentLang === 'es' ? 'Registrado el' : 'Recorded on'">Registrado el</span> {{ $payment->created_at->format('m/d/Y H:i') }}</span>
                <a href="{{ route('leases.show', $payment->lease_id) }}" class="text-indigo-600 fw-semibold text-decoration-none" x-text="currentLang === 'es' ? 'Ver contrato →' : 'View lease →'">
                    Ver contrato →
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
