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
                @else
                    <form method="POST" action="{{ route('payments.sendReceipt', $payment) }}" class="d-inline" onsubmit="return confirm('¿Enviar la factura al inquilino por correo y WhatsApp? / Send the receipt to the tenant by email and WhatsApp?')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-2xs fw-semibold">
                            <i class="fa-regular fa-paper-plane me-1"></i> <span x-text="currentLang === 'es' ? 'Enviar factura' : 'Send receipt'">Enviar factura</span>
                        </button>
                    </form>
                @endif
                <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs fw-semibold" style="background: #4f46e5; border-color: #4f46e5;">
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
                        <h4 class="heading-font fw-bold text-dark mb-0">NOLASCORENT ENTERPRISE</h4>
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
                        <div class="text-muted small mb-1">Inmueble y Contrato:</div>
                        <h6 class="fw-bold text-dark mb-1">{{ $payment->lease->property->name ?? 'Propiedad' }}</h6>
                        <p class="text-muted small mb-2">{{ $payment->lease->property->address }}, {{ $payment->lease->property->city }}</p>
                        <span class="badge bg-white text-indigo-700 border small">Contrato #{{ $payment->lease_id }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border h-100">
                        <div class="text-muted small mb-1">Arrendatario / Titular:</div>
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
                            <th>Concepto</th>
                            <th>Fecha Vencimiento</th>
                            <th>Fecha Efectiva Pago</th>
                            <th>Método</th>
                            <th class="text-end">Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong class="text-dark">Renta Mensual</strong>
                                <div class="text-muted small" style="font-size: 0.72rem;">Período correspondiente al contrato #{{ $payment->lease_id }}</div>
                            </td>
                            <td>{{ $payment->due_date->format('m/d/Y') }}</td>
                            <td>{{ $payment->payment_date ? $payment->payment_date->format('m/d/Y') : 'Pendiente' }}</td>
                            <td>{{ $payment->method ?? 'Transferencia' }}</td>
                            <td class="text-end fw-bold text-dark">${{ number_format($payment->amount, 2) }}</td>
                        </tr>
                        @if($payment->late_fee_applied > 0)
                            <tr>
                                <td colspan="4">
                                    <div class="text-danger fw-semibold">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i> Recargo por Mora Contractual Liquidada
                                    </div>
                                    <div class="text-muted small" style="font-size: 0.72rem;">
                                        Aplicado automáticamente según cláusula del Contrato #{{ $payment->lease_id }}:
                                        @if($payment->lease->late_fee_type === 'daily')
                                            Mora diaria de ${{ number_format($payment->lease->late_fee_amount, 2) }} USD tras {{ $payment->lease->grace_period_days }} días de gracia
                                        @elseif($payment->lease->late_fee_type === 'fixed')
                                            Monto fijo de ${{ number_format($payment->lease->late_fee_amount, 2) }} USD tras {{ $payment->lease->grace_period_days }} días de gracia
                                        @elseif($payment->lease->late_fee_type === 'percentage')
                                            {{ $payment->lease->late_fee_amount }}% tras {{ $payment->lease->grace_period_days }} días de gracia
                                        @endif
                                        (Vence el día {{ $payment->lease->due_day ?? 5 }} de cada mes).
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-danger">${{ number_format($payment->late_fee_applied, 2) }}</td>
                            </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="4" class="text-end fw-bold fs-6 text-dark">Total Liquidado:</td>
                            <td class="text-end fw-bold fs-5 text-emerald-600">${{ number_format($payment->amount + $payment->late_fee_applied, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Lease Policy Summary -->
            <div class="p-3 bg-slate-50 rounded-3 border mb-4 small d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="fw-bold text-dark d-flex align-items-center gap-1.5">
                        <i class="fa-solid fa-scale-balanced text-indigo-600"></i>
                        Cláusula de Mora del Contrato Vinculado (#{{ $payment->lease_id }})
                    </span>
                    <span class="text-muted">
                        Tipo: <strong>{{ ucfirst($payment->lease->late_fee_type) }}</strong> ·
                        Tarifa: <strong>${{ number_format($payment->lease->late_fee_amount, 2) }}{{ $payment->lease->late_fee_type === 'daily' ? '/día' : '' }}</strong> ·
                        Tolerancia: <strong>{{ $payment->lease->grace_period_days }} días de gracia</strong> ·
                        Día mensual de vencimiento: <strong>Día {{ $payment->lease->due_day ?? 5 }}</strong>
                    </span>
                </div>
                <div>
                    <span class="nr-chip {{ $payment->late_fee_applied > 0 ? 'is-bad' : 'is-ok' }}">
                        {{ $payment->late_fee_applied > 0 ? 'Mora aplicada: +$' . number_format($payment->late_fee_applied, 2) : 'Sin mora' }}
                    </span>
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
                                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Abrir Validación Digital
                            </a>
                            <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="btn btn-xs btn-outline-primary rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-download me-1"></i> Descargar PDF Oficial
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top text-muted small">
                <span>Registrado en sistema el {{ $payment->created_at->format('m/d/Y H:i') }}</span>
                <a href="{{ route('leases.show', $payment->lease_id) }}" class="text-indigo-600 fw-semibold text-decoration-none">
                    Ver contrato completo →
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
