<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validación de Recibo / Receipt Verification - {{ $payment->receiptReference() }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 15px;
        }
        .cert-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.4);
            max-width: 580px;
            width: 100%;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .cert-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
            color: #ffffff;
            padding: 30px 24px;
            text-align: center;
            position: relative;
        }
        .cert-seal {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #10b981;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
            margin-bottom: 12px;
        }
        .info-pill {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
        }
    </style>
</head>
<body>

    <div class="cert-card">
        <!-- Verification Header -->
        <div class="cert-header">
            <div class="cert-seal">
                <i class="fa-solid fa-check"></i>
            </div>
            <h4 class="fw-bold mb-1">Recibo Auténtico y Verificado</h4>
            <p class="text-indigo-200 small mb-0" style="font-size: 0.85rem;">
                Official Digital Receipt Verified by NolascoRent Enterprise
            </p>
        </div>

        <div class="p-4 p-md-5">
            <!-- Reference & Status Badge -->
            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                <div>
                    <span class="text-muted small d-block">Folio / Reference No:</span>
                    <strong class="fs-5 text-dark font-monospace">{{ $payment->receiptReference() }}</strong>
                </div>
                <div>
                    @if($payment->status === 'paid')
                        <span class="badge rounded-pill px-3 py-1.5" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.82rem; font-weight: 700;">
                            <i class="fa-solid fa-circle-check me-1"></i> PAGADO / PAID
                        </span>
                    @elseif($payment->status === 'overdue')
                        <span class="badge rounded-pill px-3 py-1.5" style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.82rem; font-weight: 700;">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i> VENCIDO / OVERDUE
                        </span>
                    @else
                        <span class="badge rounded-pill px-3 py-1.5" style="background: #fef3c7; border: 1px solid #fde68a; color: #92400e; font-size: 0.82rem; font-weight: 700;">
                            <i class="fa-solid fa-hourglass-start me-1"></i> PENDIENTE / PENDING
                        </span>
                    @endif
                </div>
            </div>

            <!-- Total Amount Card -->
            <div class="rounded-4 p-3 text-center mb-4" style="background: linear-gradient(135deg, #eef2ff 0%, #f5f3ff 100%); border: 1px solid #c7d2fe;">
                <span class="text-uppercase fw-semibold text-muted small" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    Monto Conciliado / Total Amount
                </span>
                <div class="fs-2 fw-bold text-indigo-700 my-1">
                    ${{ number_format($payment->totalAmount(), 2) }} <span class="fs-6 fw-normal text-muted">USD</span>
                </div>
                <div class="small text-slate-500" style="font-size: 0.75rem;">
                    Renta: ${{ number_format($payment->amount, 2) }}
                    @if($payment->late_fee_applied > 0)
                        + Mora: ${{ number_format($payment->late_fee_applied, 2) }}
                    @endif
                </div>
            </div>

            <!-- Key Details Grid -->
            <div class="row g-2 mb-4">
                <div class="col-12">
                    <div class="info-pill">
                        <span class="text-muted small d-block" style="font-size: 0.75rem;">Inmueble / Property:</span>
                        <strong class="text-dark">{{ $payment->lease->property->name }}</strong>
                        @if($payment->lease->unit_number)
                            <span class="badge bg-indigo-50 text-indigo-700 border border-indigo-200 ms-1">{{ $payment->lease->unit_number }}</span>
                        @endif
                        <div class="text-muted small" style="font-size: 0.72rem;">
                            {{ $payment->lease->property->address }}, {{ $payment->lease->property->city }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-pill h-100">
                        <span class="text-muted small d-block" style="font-size: 0.75rem;">Arrendatario / Tenant:</span>
                        <strong class="text-dark">{{ $payment->lease->tenant->full_name }}</strong>
                        <div class="text-muted small" style="font-size: 0.72rem;">{{ $payment->lease->tenant->email }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-pill h-100">
                        <span class="text-muted small d-block" style="font-size: 0.75rem;">Fecha de Pago / Payment Date:</span>
                        <strong class="text-dark">{{ $payment->payment_date ? $payment->payment_date->format('d/m/Y') : 'Pendiente' }}</strong>
                        <div class="text-muted small" style="font-size: 0.72rem;">Vencimiento: {{ $payment->due_date->format('d/m/Y') }}</div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-pill">
                        <span class="text-muted small d-block" style="font-size: 0.75rem;">Firma Criptográfica / Digital Hash:</span>
                        <code class="small text-slate-700 font-monospace" style="font-size: 0.78rem;">{{ $payment->verificationHash() }}</code>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-grid gap-2">
                <a href="{{ route('payments.receipt', ['payment' => $payment, 'sig' => $payment->verificationHash()]) }}" target="_blank" class="btn btn-primary rounded-pill py-2.5 fw-semibold shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                    <i class="fa-solid fa-file-pdf me-2"></i> Descargar Recibo Oficial en PDF
                </a>
                @if($payment->lease->tenant && $payment->lease->tenant->portal_token)
                    <a href="{{ route('tenant.portal', $payment->lease->tenant->portal_token) }}" class="btn btn-outline-secondary rounded-pill py-2 text-decoration-none small">
                        <i class="fa-solid fa-arrow-left me-1"></i> Ir al Portal del Inquilino
                    </a>
                @endif
            </div>

            <div class="text-center mt-4 text-muted small" style="font-size: 0.72rem;">
                NolascoRent Enterprise · Verificación electrónica en tiempo real.
            </div>
        </div>
    </div>

</body>
</html>
