<!DOCTYPE html>
<html lang="{{ $lang ?? 'es' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 28px 32px 36px 32px;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 11px;
            color: #0f172a;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .brand-title {
            font-size: 18px;
            font-weight: 800;
            color: #1e1b4b;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .brand-sub {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 2px 0 0 0;
        }
        .report-meta {
            text-align: right;
            font-size: 9px;
            color: #475569;
        }
        .report-title-banner {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #4f46e5;
            padding: 10px 14px;
            margin-bottom: 18px;
            border-radius: 4px;
        }
        .report-title-text {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .report-period-text {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
        }
        /* KPI Grid Table */
        .kpi-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }
        .kpi-card {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            border-radius: 4px;
            text-align: center;
        }
        .kpi-card.emerald {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
        }
        .kpi-card.indigo {
            background-color: #eef2ff;
            border-color: #c7d2fe;
        }
        .kpi-label {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            color: #475569;
            letter-spacing: 0.5px;
        }
        .kpi-value {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 2px;
        }
        .kpi-value.emerald {
            color: #047857;
        }
        .kpi-value.indigo {
            color: #3730a3;
        }
        /* Data Tables */
        .section-heading {
            font-size: 11px;
            font-weight: 800;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 16px 0 8px 0;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
            margin-bottom: 16px;
        }
        .data-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 8px;
            letter-spacing: 0.5px;
            padding: 6px 8px;
            text-align: left;
        }
        .data-table td {
            padding: 5px 8px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        .data-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge-paid {
            background-color: #ecfdf5;
            color: #000000 !important;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            border: 1px solid #a7f3d0;
        }
        .badge-pending {
            background-color: #fef3c7;
            color: #000000 !important;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            border: 1px solid #fde68a;
        }
        .badge-overdue {
            background-color: #fee2e2;
            color: #000000 !important;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            border: 1px solid #fca5a5;
        }
        .footer-audit {
            margin-top: 24px;
            border-top: 1px solid #cbd5e1;
            padding-top: 8px;
            font-size: 8px;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $isEs = ($lang ?? 'es') === 'es';
    @endphp

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td>
                <h1 class="brand-title">{{ mb_strtoupper($user->brandName('Nolascorent Enterprise')) }}</h1>
                <p class="brand-sub">{{ $isEs ? 'Sistema Integral de Gestión y Conciliación Inmobiliaria' : 'Integrated Real Estate Management & Reconciliation Platform' }}</p>
            </td>
            <td class="report-meta">
                <strong>{{ $isEs ? 'Emisor:' : 'Issuer:' }}</strong> {{ $user->name }}<br>
                <strong>{{ $isEs ? 'Emisión:' : 'Issued At:' }}</strong> {{ $generatedAt->format('m/d/Y H:i') }}<br>
                <strong>{{ $isEs ? 'ID Auditoría:' : 'Audit ID:' }}</strong> RPT-{{ strtoupper(substr(md5($generatedAt->toIsoString()), 0, 8)) }}
            </td>
        </tr>
    </table>

    <!-- Banner -->
    <div class="report-title-banner">
        <h2 class="report-title-text">{{ $title }}</h2>
        <div class="report-period-text">
            {{ $isEs ? 'Período evaluado:' : 'Evaluated term:' }} <strong>{{ $periodLabel }}</strong> ({{ $startDate->format('m/d/Y') }} → {{ $endDate->format('m/d/Y') }})
        </div>
        @if(! empty($tenant))
            <div class="report-period-text">
                {{ $isEs ? 'Inquilino:' : 'Tenant:' }} <strong>{{ $tenant->full_name }}</strong>
                @if($tenant->email) · {{ $tenant->email }} @endif
                @if($tenant->phone) · {{ $tenant->phone }} @endif
            </div>
        @endif
    </div>

    <!-- Executive Financial KPIs -->
    <table class="kpi-table">
        <tr>
            <td class="kpi-card emerald" style="width: 20%;">
                <div class="kpi-label">{{ $isEs ? 'Total Recaudado' : 'Total Collected' }}</div>
                <div class="kpi-value emerald">${{ number_format($finances['totalCollected'], 2) }}</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-label">{{ $isEs ? 'Saldo Pendiente' : 'Outstanding Due' }}</div>
                <div class="kpi-value">${{ number_format($finances['totalPending'], 2) }}</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-label">{{ $isEs ? 'Moras Liquidadas' : 'Late Fees' }}</div>
                <div class="kpi-value">${{ number_format($finances['totalLateFees'], 2) }}</div>
            </td>
            <td class="kpi-card indigo" style="width: 20%;">
                <div class="kpi-label">{{ $isEs ? 'Ocupación' : 'Occupancy' }}</div>
                <div class="kpi-value indigo">{{ $properties['occupancyRate'] }}%</div>
            </td>
            <td class="kpi-card" style="width: 20%;">
                <div class="kpi-label">{{ $isEs ? 'Contratos Activos' : 'Active Leases' }}</div>
                <div class="kpi-value">{{ $leases['activeCount'] }}</div>
            </td>
        </tr>
    </table>

    <!-- One line per tenant -->
    @if(($byTenant ?? collect())->isNotEmpty())
        <h3 class="section-heading">{{ $isEs ? 'Resumen por Inquilino' : 'Summary by Tenant' }}</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 22%;">{{ $isEs ? 'Inquilino' : 'Tenant' }}</th>
                    <th style="width: 24%;">{{ $isEs ? 'Inmueble' : 'Property' }}</th>
                    <th class="text-right" style="width: 11%;">{{ $isEs ? 'Renta' : 'Rent' }}</th>
                    <th class="text-right" style="width: 11%;">{{ $isEs ? 'Cobrado' : 'Charged' }}</th>
                    <th class="text-right" style="width: 11%;">{{ $isEs ? 'Pagado' : 'Paid' }}</th>
                    <th class="text-right" style="width: 10%;">{{ $isEs ? 'Mora' : 'Late fees' }}</th>
                    <th class="text-right" style="width: 11%;">{{ $isEs ? 'Saldo' : 'Balance' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byTenant as $row)
                    <tr>
                        <td><strong>{{ $row['tenant'] }}</strong></td>
                        <td>{{ $row['property'] }}</td>
                        <td class="text-right">${{ number_format($row['rent'], 2) }}</td>
                        <td class="text-right">${{ number_format($row['charged'], 2) }}</td>
                        <td class="text-right">${{ number_format($row['paid'], 2) }}</td>
                        <td class="text-right">${{ number_format($row['lateFees'], 2) }}</td>
                        <td class="text-right" style="font-weight: bold; color: {{ $row['owed'] > 0 ? '#b91c1c' : '#047857' }};">${{ number_format($row['owed'], 2) }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-right"><strong>{{ $isEs ? 'Totales' : 'Totals' }}</strong></td>
                    <td class="text-right"><strong>${{ number_format($byTenant->sum('charged'), 2) }}</strong></td>
                    <td class="text-right"><strong>${{ number_format($byTenant->sum('paid'), 2) }}</strong></td>
                    <td class="text-right"><strong>${{ number_format($byTenant->sum('lateFees'), 2) }}</strong></td>
                    <td class="text-right"><strong>${{ number_format($byTenant->sum('owed'), 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
    @endif

    <!-- Payments Ledger -->
    <h3 class="section-heading">{{ $isEs ? 'Libro Mayor de Pagos y Recaudación' : 'Payments & Revenue Ledger' }}</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 24%;">{{ $isEs ? 'Inmueble' : 'Property' }}</th>
                <th style="width: 23%;">{{ $isEs ? 'Arrendatario' : 'Tenant' }}</th>
                <th style="width: 12%;">{{ $isEs ? 'Vencimiento' : 'Due Date' }}</th>
                <th style="width: 12%;">{{ $isEs ? 'Fecha Pago' : 'Paid Date' }}</th>
                <th class="text-right" style="width: 12%;">{{ $isEs ? 'Renta' : 'Rent' }}</th>
                <th class="text-center" style="width: 12%;">{{ $isEs ? 'Estado' : 'Status' }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $pay)
                <tr>
                    <td>#{{ $pay->id }}</td>
                    <td><strong>{{ $pay->lease->property->name ?? '—' }}</strong></td>
                    <td>{{ $pay->lease->tenant->full_name ?? '—' }}</td>
                    <td>{{ $pay->due_date ? $pay->due_date->format('m/d/Y') : '-' }}</td>
                    <td>{{ $pay->payment_date ? $pay->payment_date->format('m/d/Y') : '—' }}</td>
                    <td class="text-right">${{ number_format($pay->amount, 2) }}</td>
                    <td class="text-center">
                        @if($pay->status === 'paid')
                            <span class="badge-paid">{{ $isEs ? 'PAGADO' : 'PAID' }}</span>
                        @elseif($pay->status === 'overdue')
                            <span class="badge-overdue">{{ $isEs ? 'VENCIDO' : 'OVERDUE' }}</span>
                        @else
                            <span class="badge-pending">{{ $isEs ? 'PENDIENTE' : 'PENDING' }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 14px; color: #64748b;">
                        {{ $isEs ? 'No se registraron transacciones de pago en el período evaluado.' : 'No payment transactions recorded during the evaluated period.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($payments->count() > 0)
            <tfoot>
                <tr style="background-color: #f1f5f9; font-weight: bold;">
                    <td colspan="5" class="text-right">{{ $isEs ? 'Total Exigible del Período:' : 'Total Evaluated Period Due:' }}</td>
                    <td class="text-right">${{ number_format($finances['totalDue'], 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- Maintenance Summary -->
    @if($maintenance['total'] > 0)
        <h3 class="section-heading">{{ $isEs ? 'Incidencias Técnicas y Mantenimiento' : 'Technical Incidents & Maintenance' }}</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ $isEs ? 'Incidencia / Título' : 'Issue / Title' }}</th>
                    <th>{{ $isEs ? 'Inmueble' : 'Property' }}</th>
                    <th>{{ $isEs ? 'Inquilino' : 'Tenant' }}</th>
                    <th>{{ $isEs ? 'Prioridad' : 'Priority' }}</th>
                    <th>{{ $isEs ? 'Estado' : 'Status' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($maintenance['items'] as $item)
                    <tr>
                        <td><strong>{{ $item->title }}</strong></td>
                        <td>{{ $item->property->name ?? '-' }}</td>
                        <td>{{ $item->tenant->full_name ?? '-' }}</td>
                        @php
                            $isSpanish = ($lang ?? 'es') === 'es';
                            $priorityNames = $isSpanish
                                ? ['low' => 'Baja', 'medium' => 'Media', 'high' => 'Alta', 'emergency' => 'Urgente']
                                : ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'emergency' => 'Emergency'];
                            $statusNames = $isSpanish
                                ? ['open' => 'Abierta', 'in_progress' => 'En proceso', 'completed' => 'Resuelta', 'closed' => 'Cerrada']
                                : ['open' => 'Open', 'in_progress' => 'In progress', 'completed' => 'Completed', 'closed' => 'Closed'];
                        @endphp
                        <td>{{ $priorityNames[$item->priority] ?? ucfirst($item->priority) }}</td>
                        <td>{{ $statusNames[$item->status] ?? ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Footer Audit -->
    <div class="footer-audit">
        {{ $isEs ? 'Documento contable oficial de '.$user->brandName('Nolascorent Enterprise').'.' : 'Official financial document of '.$user->brandName('Nolascorent Enterprise').'.' }}
        &copy; {{ date('Y') }} {{ $user->brandName('Nolascorent') }}. {{ $isEs ? 'Todos los derechos reservados.' : 'All rights reserved.' }}
    </div>
</body>
</html>
