@php
    $ownerCompany = trim((string) ($payment->lease->property->user->company_name ?? ''));
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $payment->receiptReference() }} - Recibo de Pago / Payment Receipt</title>
    <style>
        @page {
            margin: 25px 30px;
        }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.45;
            background: #ffffff;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
        }
        .brand-title {
            font-size: 18px;
            font-weight: bold;
            color: #1e1b4b;
            letter-spacing: 0.5px;
            margin: 0;
            text-transform: uppercase;
        }
        .brand-subtitle {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }
        .doc-title-es {
            font-size: 14px;
            font-weight: bold;
            color: #4f46e5;
            margin: 0;
        }
        .doc-title-en {
            font-size: 10.5px;
            color: #64748b;
            font-style: italic;
            margin: 0 0 6px 0;
        }
        .badge-status {
            display: inline-block;
            padding: 4px 12px;
            font-weight: bold;
            font-size: 9.5px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-paid {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .status-overdue {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .status-pending {
            background-color: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        .meta-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .meta-col {
            width: 50%;
            vertical-align: top;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
        .meta-col:first-child {
            margin-right: 8px;
        }
        .meta-heading {
            font-size: 9.5px;
            font-weight: bold;
            color: #4f46e5;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        .item-label {
            font-weight: bold;
            color: #334155;
            font-size: 10px;
        }
        .item-sub {
            color: #64748b;
            font-size: 9px;
            font-style: italic;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 15px;
        }
        .table-data th {
            background: #f1f5f9;
            color: #334155;
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        .table-data td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
            font-size: 10px;
        }
        .table-data .text-right {
            text-align: right;
        }
        .total-row td {
            background: #f8fafc;
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            border-top: 2px solid #cbd5e1;
        }
        .qr-section {
            margin-top: 15px;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
        .qr-table {
            width: 100%;
            border-collapse: collapse;
        }
        .qr-table td {
            vertical-align: middle;
            border: none;
            padding: 0;
        }
        .legal-notice {
            font-size: 8.5px;
            color: #64748b;
            line-height: 1.4;
            margin-top: 16px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }
        .signatures {
            width: 100%;
            margin-top: 35px;
            border-collapse: collapse;
        }
        .signatures td {
            width: 45%;
            border: none;
            text-align: center;
            vertical-align: top;
        }
        .sig-line {
            border-top: 1px solid #94a3b8;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 9.5px;
            font-weight: bold;
            color: #334155;
        }
    </style>
</head>
<body>

    <!-- Header Table -->
    <table class="header-table">
        <tr>
            <td style="width: 60%; vertical-align: top;">
                @if($ownerCompany !== '')
                    <div class="brand-title">{{ $ownerCompany }}</div>
                @else
                    <div class="brand-title">Nolasco<span style="color: #4f46e5;">rent</span> Enterprise</div>
                @endif
                <div class="brand-subtitle">Plataforma de Gestión Inmobiliaria / Real Estate PropTech</div>
                <div style="margin-top: 10px;">
                    <div class="doc-title-es">RECIBO OFICIAL DE RECAUDACIÓN</div>
                    <div class="doc-title-en">OFFICIAL RENT PAYMENT RECEIPT</div>
                </div>
            </td>
            <td style="width: 40%; text-align: right; vertical-align: top;">
                <div style="font-size: 14px; font-weight: bold; color: #1e1b4b; margin-bottom: 4px;">
                    {{ $payment->receiptReference() }}
                </div>
                <div style="margin-bottom: 6px;">
                    @if($payment->status === 'paid')
                        <span class="badge-status status-paid">PAGADO / PAID</span>
                    @elseif($payment->status === 'overdue')
                        <span class="badge-status status-overdue">VENCIDO / OVERDUE</span>
                    @else
                        <span class="badge-status status-pending">PENDIENTE / PENDING</span>
                    @endif
                </div>
                <div style="font-size: 9px; color: #64748b;">
                    <strong>Emisión / Issued:</strong> {{ $generated_at->format('m/d/Y H:i') }}
                </div>
                <div style="font-size: 9px; color: #64748b;">
                    <strong>ID Pago / Payment ID:</strong> #{{ $payment->id }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Parties Metadata -->
    <table class="meta-box">
        <tr>
            <td class="meta-col" style="width: 50%;">
                <div class="meta-heading">
                    1. Datos del Inmueble y Arrendador / Property & Landlord
                </div>
                <div style="margin-bottom: 4px;">
                    <span class="item-label">{{ $payment->lease->property->name ?? 'Propiedad' }}</span>
                    @if($payment->lease->unit_number)
                        <span style="background: #eef2ff; color: #4338ca; padding: 1px 6px; border-radius: 4px; font-size: 9px; font-weight: bold;">
                            Unidad/Unit: {{ $payment->lease->unit_number }}
                        </span>
                    @endif
                </div>
                <div style="font-size: 9.5px; color: #475569; margin-bottom: 4px;">
                    {{ $payment->lease->property->address }}, {{ $payment->lease->property->city }}, {{ $payment->lease->property->state }} {{ $payment->lease->property->zip }}
                </div>
                <div style="font-size: 9px; color: #64748b;">
                    <strong>Propietario / Landlord:</strong> {{ $ownerCompany !== '' ? $ownerCompany.' — ' : '' }}{{ $payment->lease->property->user->name ?? 'Administración NolascoRent' }}
                </div>
            </td>
            <td style="width: 2%;"></td>
            <td class="meta-col" style="width: 48%;">
                <div class="meta-heading">
                    2. Datos del Inquilino y Contrato / Tenant & Lease
                </div>
                <div style="margin-bottom: 4px;">
                    <span class="item-label">{{ $payment->lease->tenant->full_name ?? 'Inquilino' }}</span>
                </div>
                <div style="font-size: 9.5px; color: #475569; margin-bottom: 2px;">
                    <strong>Email:</strong> {{ $payment->lease->tenant->email ?? 'N/A' }} ·
                    <strong>Tel:</strong> {{ $payment->lease->tenant->phone ?? 'N/A' }}
                </div>
                <div style="font-size: 9px; color: #64748b;">
                    <strong>Contrato / Lease Ref:</strong> #{{ $payment->lease_id }}
                    (Vigencia: {{ $payment->lease->start_date ? $payment->lease->start_date->format('m/d/Y') : '' }} → {{ $payment->lease->end_date ? $payment->lease->end_date->format('m/d/Y') : '' }})
                </div>
            </td>
        </tr>
    </table>

    <!-- Financial Settlement Table -->
    <table class="table-data">
        <thead>
            <tr>
                <th style="width: 45%;">Concepto / Description</th>
                <th style="width: 18%;">Vencimiento / Due</th>
                <th style="width: 18%;">Fecha Pago / Paid</th>
                <th style="width: 19%;" class="text-right">Importe / Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div style="font-weight: bold; color: #0f172a;">Renta Mensual</div>
                    <div class="item-sub">Monthly Rental Charge · Período {{ $payment->due_date->format('F Y') }}</div>
                    <div style="font-size: 8.5px; color: #64748b; margin-top: 3px;">
                        Método / Payment Method: <strong>{{ $payment->installments->isNotEmpty() ? $payment->installments->map->methodLabel()->unique()->implode(' + ') : ($payment->method ?: '—') }}</strong>
                    </div>
                </td>
                <td>{{ $payment->due_date->format('m/d/Y') }}</td>
                <td>{{ $payment->installments->count() > 1 ? $payment->installments->map(fn ($i) => $i->paid_on->format('m/d/Y'))->implode(', ') : ($payment->payment_date ? $payment->payment_date->format('m/d/Y') : 'Pendiente / Pending') }}</td>
                <td class="text-right" style="font-weight: bold;">
                    ${{ number_format($payment->amount, 2) }}
                </td>
            </tr>

            @if($payment->late_fee_applied > 0)
                <tr style="background: #fff5f5;">
                    <td>
                        <div style="font-weight: bold; color: #b91c1c;">Recargo por Mora Contractual Liquidada</div>
                        <div class="item-sub">Contractual Late Payment Surcharge</div>
                        <div style="font-size: 8.5px; color: #991b1b; margin-top: 2px;">
                            Cláusula: {{ ucfirst($payment->lease->late_fee_type) }}
                            @if($payment->lease->late_fee_type === 'daily')
                                (${{ number_format($payment->lease->late_fee_amount, 2) }}/día tras {{ $payment->lease->grace_period_days }} días de gracia)
                            @endif
                        </div>
                    </td>
                    <td>—</td>
                    <td>{{ $payment->payment_date ? $payment->payment_date->format('m/d/Y') : 'Pendiente / Pending' }}</td>
                    <td class="text-right" style="font-weight: bold; color: #b91c1c;">
                        +${{ number_format($payment->late_fee_applied, 2) }}
                    </td>
                </tr>
            @endif

            <tr class="total-row">
                <td colspan="3" class="text-right" style="padding-top: 10px; padding-bottom: 10px;">
                    TOTAL DEL MES / MONTH TOTAL (USD):
                </td>
                <td class="text-right" style="color: #4f46e5; font-size: 13px; padding-top: 10px; padding-bottom: 10px;">
                    ${{ number_format($payment->totalAmount(), 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    @if($payment->installments->isNotEmpty())
        <!-- Payments received toward this charge, as entered on the payment form -->
        <div style="margin-top: 14px; font-size: 10px; font-weight: bold; color: #0f172a; text-transform: uppercase; letter-spacing: 0.04em;">
            Pagos recibidos / Payments received ({{ $payment->installments->count() }})
        </div>
        <table class="table-data" style="margin-top: 6px;">
            <thead>
                <tr>
                    <th style="width: 6%;">#</th>
                    <th style="width: 18%;" class="text-right">Monto / Amount</th>
                    <th style="width: 20%;">Fecha de pago / Payment date</th>
                    <th style="width: 28%;">Método / Method</th>
                    <th style="width: 28%;">Referencia / Reference</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payment->installments as $installment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-right" style="font-weight: bold;">${{ number_format($installment->amount, 2) }}</td>
                        <td>{{ $installment->paid_on->format('m/d/Y') }}</td>
                        <td>{{ $installment->methodLabel() }}</td>
                        <td>{{ $installment->reference ?: '—' }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="4" class="text-right">TOTAL RECIBIDO / TOTAL RECEIVED (USD):</td>
                    <td class="text-right" style="color: #047857;">${{ number_format($payment->amountPaid(), 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="4" class="text-right">SALDO PENDIENTE / BALANCE DUE (USD):</td>
                    <td class="text-right" style="color: {{ $payment->balanceDue() > 0 ? '#b91c1c' : '#047857' }};">${{ number_format($payment->balanceDue(), 2) }}</td>
                </tr>
            </tbody>
        </table>
    @endif

    <!-- QR Code Validation Box -->
    <div class="qr-section">
        <table class="qr-table">
            <tr>
                <td style="width: 130px; text-align: center;">
                    <img src="{{ $qrBase64 }}" width="115" height="115" alt="QR Code Verification" style="display: block; margin: 0 auto;" />
                </td>
                <td style="padding-left: 15px;">
                    <div style="font-size: 11px; font-weight: bold; color: #1e1b4b; margin-bottom: 3px;">
                        CERTIFICACIÓN DIGITAL DE AUTENTICIDAD
                    </div>
                    <div style="font-size: 9.5px; color: #64748b; font-style: italic; margin-bottom: 6px;">
                        DIGITAL AUTHENTICITY VERIFICATION SEAL
                    </div>
                    <div style="font-size: 9px; color: #334155; margin-bottom: 4px;">
                        Escanea el código QR con cualquier dispositivo móvil para auditar y validar la legitimidad de este recibo en tiempo real.
                    </div>
                    <div style="font-size: 8.5px; color: #64748b; font-style: italic; margin-bottom: 6px;">
                        Scan the QR code with any smartphone to instantly audit and verify this official receipt online.
                    </div>
                    <div style="font-family: monospace; font-size: 8.5px; color: #475569; background: #ffffff; padding: 4px 8px; border: 1px dashed #cbd5e1; border-radius: 4px; display: inline-block;">
                        HASH-SHA256: {{ $payment->verificationHash() }} · FOLIO: {{ $payment->receiptReference() }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    @if($payment->notes)
        <div style="margin-top: 12px; padding: 8px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
            <span style="font-weight: bold; font-size: 9px; color: #334155;">Notas / Remarks:</span>
            <span style="font-size: 9px; color: #64748b;">{{ $payment->notes }}</span>
        </div>
    @endif

    <!-- Signatures -->
    <table class="signatures">
        <tr>
            <td>
                <div class="sig-line">
                    FIRMA DEL ARRENDADOR / ADMINISTRACIÓN<br>
                    <span style="font-size: 8.5px; font-weight: normal; color: #64748b;">LANDLORD / AUTHORIZED SIGNATURE</span>
                </div>
            </td>
            <td style="width: 10%;"></td>
            <td>
                <div class="sig-line">
                    FIRMA DEL ARRENDATARIO / TITULAR<br>
                    <span style="font-size: 8.5px; font-weight: normal; color: #64748b;">TENANT / PAYER SIGNATURE</span>
                </div>
            </td>
        </tr>
    </table>

    <!-- Legal Disclaimer -->
    <div class="legal-notice">
        Comprobante fiscal y contable expedido de conformidad con las leyes de arrendamiento aplicables. Emitido por {{ $ownerCompany !== '' ? $ownerCompany : 'NolascoRent Enterprise' }}.<br>
        <em>Legally binding collection voucher issued electronically pursuant to applicable tenancy legislation. System verified at {{ $verificationUrl }}.</em>
    </div>

</body>
</html>
