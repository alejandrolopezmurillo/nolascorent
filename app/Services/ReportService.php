<?php

namespace App\Services;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Tenant;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfInstance;
use Carbon\Carbon;

class ReportService
{
    /**
     * Gather consolidated report metrics and itemized data for a user in a given period,
     * optionally limited to one tenant's leases, payments and maintenance requests.
     *
     * @return array<string, mixed>
     */
    public function gatherData(
        User $user,
        string $periodType,
        ?string $month = null,
        ?int $year = null,
        ?string $from = null,
        ?string $to = null,
        string $lang = 'es',
        ?Tenant $tenant = null
    ): array {
        $year = $year ?: (int) now()->format('Y');

        if ($periodType === 'monthly') {
            $monthNumber = $month ? (int) $month : (int) now()->format('m');
            $startDate = Carbon::createFromDate($year, $monthNumber, 1)->startOfMonth();
            $endDate = $startDate->copy()->endOfMonth();
            $periodLabel = $this->formatMonthLabel($monthNumber, $year, $lang);
        } elseif ($periodType === 'yearly') {
            $startDate = Carbon::createFromDate($year, 1, 1)->startOfYear();
            $endDate = Carbon::createFromDate($year, 12, 31)->endOfYear();
            $periodLabel = ($lang === 'es' ? 'Año Fiscal ' : 'Fiscal Year ').$year;
        } else {
            // Custom Range
            $startDate = $from ? Carbon::parse($from)->startOfDay() : now()->subMonth()->startOfDay();
            $endDate = $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay();
            $periodLabel = $startDate->format('m/d/Y').' - '.$endDate->format('m/d/Y');
        }

        // Properties & Occupancy
        $properties = Property::where('user_id', $user->id)
            ->when($tenant, fn ($q) => $q->whereHas('leases', fn ($leases) => $leases->where('tenant_id', $tenant->id)))
            ->get();
        $totalProperties = $properties->count();
        $occupiedProperties = $properties->where('status', 'occupied')->count();
        $availableProperties = $properties->where('status', 'available')->count();
        $occupancyRate = $totalProperties > 0 ? round(($occupiedProperties / $totalProperties) * 100, 1) : 0;

        // Leases
        $activeLeases = Lease::whereHas('property', fn ($q) => $q->where('user_id', $user->id))
            ->where('start_date', '<=', $endDate)
            ->where('end_date', '>=', $startDate)
            ->when($tenant, fn ($q) => $q->where('tenant_id', $tenant->id))
            ->with(['property', 'tenant'])
            ->get();

        $totalMonthlyRentContracted = $activeLeases->sum('monthly_rent');

        // Payments in period (by due_date or payment_date falling in range)
        $payments = Payment::whereHas('lease.property', fn ($q) => $q->where('user_id', $user->id))
            ->whereDate('due_date', '>=', $startDate)
            ->whereDate('due_date', '<=', $endDate)
            ->when($tenant, fn ($q) => $q->whereHas('lease', fn ($lease) => $lease->where('tenant_id', $tenant->id)))
            ->with(['lease.property', 'lease.tenant', 'installments'])
            ->orderBy('due_date', 'asc')
            ->get();

        $totalDue = $payments->sum('amount');
        $totalCollected = $payments->sum(fn (Payment $payment): float => min((float) $payment->amount, $payment->amountPaid()));
        $totalPending = $payments->whereIn('status', ['pending', 'partial'])->sum(fn (Payment $payment): float => max(0.0, (float) $payment->amount - $payment->amountPaid()));
        $totalOverdue = $payments->where('status', 'overdue')->sum('amount');
        $totalLateFees = $payments->sum('late_fee_applied');
        $netLiquidation = $totalCollected + $totalLateFees;
        $collectionRate = $totalDue > 0 ? round(($totalCollected / $totalDue) * 100, 1) : 0;

        // Maintenance requests in period
        $maintenanceRequests = MaintenanceRequest::whereHas('property', fn ($q) => $q->where('user_id', $user->id))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when($tenant, fn ($q) => $q->where('tenant_id', $tenant->id))
            ->with(['property', 'tenant'])
            ->latest()
            ->get();

        $totalMaintenance = $maintenanceRequests->count();
        $resolvedMaintenance = $maintenanceRequests->whereIn('status', ['completed', 'closed'])->count();
        $pendingMaintenance = $totalMaintenance - $resolvedMaintenance;

        // One line per tenant: what was charged in the period, what they paid, what they still owe.
        $byTenant = $activeLeases
            ->filter(fn (Lease $lease) => $lease->tenant)
            ->map(function (Lease $lease) use ($payments): array {
                $leasePayments = $payments->where('lease_id', $lease->id);

                return [
                    'tenantId' => $lease->tenant->id,
                    'tenant' => $lease->tenant->full_name,
                    'property' => trim(($lease->property->name ?? '—').' '.($lease->unit_number ?? '')),
                    'rent' => (float) $lease->monthly_rent,
                    'charged' => round($leasePayments->sum(fn (Payment $payment): float => $payment->totalAmount()), 2),
                    'paid' => round($leasePayments->sum(fn (Payment $payment): float => $payment->amountPaid()), 2),
                    'lateFees' => round((float) $leasePayments->sum('late_fee_applied'), 2),
                    'owed' => round($leasePayments->sum(fn (Payment $payment): float => $payment->balanceDue()), 2),
                ];
            })
            ->sortBy('tenant', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $title = $tenant
            ? ($lang === 'es' ? 'Estado de Cuenta del Inquilino — ' : 'Tenant Statement — ').$tenant->full_name.' — '.$periodLabel
            : ($lang === 'es' ? 'Informe Financiero y Operativo — ' : 'Financial & Operational Report — ').$periodLabel;

        return [
            'user' => $user,
            'tenant' => $tenant,
            'title' => $title,
            'periodType' => $periodType,
            'periodLabel' => $periodLabel,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'lang' => $lang,
            'generatedAt' => now(),
            'properties' => [
                'total' => $totalProperties,
                'occupied' => $occupiedProperties,
                'available' => $availableProperties,
                'occupancyRate' => $occupancyRate,
            ],
            'leases' => [
                'activeCount' => $activeLeases->count(),
                'contractedRent' => $totalMonthlyRentContracted,
            ],
            'finances' => [
                'totalDue' => $totalDue,
                'totalCollected' => $totalCollected,
                'totalPending' => $totalPending,
                'totalOverdue' => $totalOverdue,
                'totalLateFees' => $totalLateFees,
                'netLiquidation' => $netLiquidation,
                'collectionRate' => $collectionRate,
            ],
            'maintenance' => [
                'total' => $totalMaintenance,
                'resolved' => $resolvedMaintenance,
                'pending' => $pendingMaintenance,
                'items' => $maintenanceRequests,
            ],
            'payments' => $payments,
            'byTenant' => $byTenant,
        ];
    }

    /**
     * Generate bilingual PDF document using DomPDF.
     */
    public function generatePdf(array $data): DomPdfInstance
    {
        return Pdf::loadView('reports.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif',
            ]);
    }

    /**
     * Generate native Microsoft Excel XML Spreadsheet (SpreadsheetML) string.
     */
    public function generateExcel(array $data): string
    {
        $lang = $data['lang'] ?? 'es';
        $isEs = $lang === 'es';

        $sheetTitle = htmlspecialchars($data['title'], ENT_XML1, 'UTF-8');
        $periodLabel = htmlspecialchars($data['periodLabel'], ENT_XML1, 'UTF-8');
        $generatedAt = $data['generatedAt']->format('Y-m-d H:i:s');
        $landlordName = htmlspecialchars($data['user']->name, ENT_XML1, 'UTF-8');

        $f = $data['finances'];
        $p = $data['properties'];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>'."\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'."\n";
        $xml .= ' xmlns:o="urn:schemas-microsoft-com:office:office"'."\n";
        $xml .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"'."\n";
        $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"'."\n";
        $xml .= ' xmlns:html="http://www.w3.org/TR/REC-html40">'."\n";

        // Styles
        $xml .= ' <Styles>'."\n";
        $xml .= '  <Style ss:ID="Default" ss:Name="Normal"><Font ss:FontName="Calibri" ss:Size="11" ss:Color="#000000"/><Alignment ss:Vertical="Center"/></Style>'."\n";
        $xml .= '  <Style ss:ID="Title"><Font ss:FontName="Calibri" ss:Size="16" ss:Bold="1" ss:Color="#1E1B4B"/><Alignment ss:Vertical="Center"/></Style>'."\n";
        $xml .= '  <Style ss:ID="HeaderRow"><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#4F46E5" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center"/></Style>'."\n";
        $xml .= '  <Style ss:ID="KpiLabel"><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#475569"/><Interior ss:Color="#F1F5F9" ss:Pattern="Solid"/></Style>'."\n";
        $xml .= '  <Style ss:ID="KpiValCurrency"><Font ss:FontName="Calibri" ss:Size="12" ss:Bold="1" ss:Color="#047857"/><NumberFormat ss:Format="$#,##0.00"/></Style>'."\n";
        $xml .= '  <Style ss:ID="Currency"><NumberFormat ss:Format="$#,##0.00"/><Alignment ss:Horizontal="Right"/></Style>'."\n";
        $xml .= '  <Style ss:ID="Date"><NumberFormat ss:Format="yyyy-mm-dd"/><Alignment ss:Horizontal="Center"/></Style>'."\n";
        $xml .= '  <Style ss:ID="Status"><Alignment ss:Horizontal="Center"/><Font ss:Bold="1"/></Style>'."\n";
        $xml .= ' </Styles>'."\n";

        // Worksheet 1: Resumen Ejecutivo
        $xml .= ' <Worksheet ss:Name="'.($isEs ? 'Resumen Ejecutivo' : 'Executive Summary').'">'."\n";
        $xml .= '  <Table ss:DefaultColumnWidth="140">'."\n";
        $xml .= '   <Column ss:Width="200"/>'."\n";
        $xml .= '   <Column ss:Width="160"/>'."\n";
        $xml .= '   <Row ss:Height="28"><Cell ss:StyleID="Title"><Data ss:Type="String">'.htmlspecialchars(mb_strtoupper($data['user']->brandName('Nolascorent Enterprise')), ENT_XML1, 'UTF-8').'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell><Data ss:Type="String">'.$sheetTitle.'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell><Data ss:Type="String">'.($isEs ? 'Arrendador / Titular: ' : 'Landlord: ').$landlordName.'</Data></Cell></Row>'."\n";
        if (! empty($data['tenant'])) {
            $tenantLine = htmlspecialchars(collect([$data['tenant']->full_name, $data['tenant']->email, $data['tenant']->phone])->filter()->implode(' · '), ENT_XML1, 'UTF-8');
            $xml .= '   <Row><Cell><Data ss:Type="String">'.($isEs ? 'Inquilino: ' : 'Tenant: ').$tenantLine.'</Data></Cell></Row>'."\n";
        }
        $xml .= '   <Row><Cell><Data ss:Type="String">'.($isEs ? 'Fecha de Emisión: ' : 'Generated At: ').$generatedAt.'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell><Data ss:Type="String">'.($isEs ? 'Período Evaluado: ' : 'Evaluated Period: ').$periodLabel.'</Data></Cell></Row>'."\n";
        $xml .= '   <Row></Row>'."\n";

        // KPI Block
        $xml .= '   <Row ss:Height="22"><Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Métrica Financiera / Operativa' : 'Financial & Operational Metric').'</Data></Cell><Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Valor Consolidado' : 'Consolidated Value').'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Total Recaudado (Cobrado)' : 'Total Collected').'</Data></Cell><Cell ss:StyleID="KpiValCurrency"><Data ss:Type="Number">'.$f['totalCollected'].'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Saldo Pendiente / Exigible' : 'Pending / Outstanding Balance').'</Data></Cell><Cell ss:StyleID="Currency"><Data ss:Type="Number">'.$f['totalPending'].'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Cuotas Vencidas (Overdue)' : 'Overdue Rent').'</Data></Cell><Cell ss:StyleID="Currency"><Data ss:Type="Number">'.$f['totalOverdue'].'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Recargos por Mora Liquidados' : 'Late Fees Collected').'</Data></Cell><Cell ss:StyleID="Currency"><Data ss:Type="Number">'.$f['totalLateFees'].'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Recaudación Neta Total' : 'Net Total Liquidation').'</Data></Cell><Cell ss:StyleID="KpiValCurrency"><Data ss:Type="Number">'.$f['netLiquidation'].'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Tasa de Recaudación' : 'Collection Efficiency').'</Data></Cell><Cell><Data ss:Type="String">'.$f['collectionRate'].'%</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Tasa de Ocupación' : 'Occupancy Rate').'</Data></Cell><Cell><Data ss:Type="String">'.$p['occupancyRate'].'% ('.$p['occupied'].'/'.$p['total'].')</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Contratos Activos en Período' : 'Active Leases in Period').'</Data></Cell><Cell><Data ss:Type="Number">'.$data['leases']['activeCount'].'</Data></Cell></Row>'."\n";
        $xml .= '   <Row><Cell ss:StyleID="KpiLabel"><Data ss:Type="String">'.($isEs ? 'Incidencias de Mantenimiento' : 'Maintenance Requests').'</Data></Cell><Cell><Data ss:Type="String">'.$data['maintenance']['resolved'].'/'.$data['maintenance']['total'].' '.($isEs ? 'resueltas' : 'resolved').'</Data></Cell></Row>'."\n";
        $xml .= '  </Table>'."\n";
        $xml .= ' </Worksheet>'."\n";

        // Worksheet 2: Libro Mayor de Pagos
        $xml .= ' <Worksheet ss:Name="'.($isEs ? 'Detalle de Pagos' : 'Payments Ledger').'">'."\n";
        $xml .= '  <Table ss:DefaultColumnWidth="120">'."\n";
        $xml .= '   <Column ss:Width="70"/>'."\n";
        $xml .= '   <Column ss:Width="160"/>'."\n";
        $xml .= '   <Column ss:Width="150"/>'."\n";
        $xml .= '   <Column ss:Width="90"/>'."\n";
        $xml .= '   <Column ss:Width="90"/>'."\n";
        $xml .= '   <Column ss:Width="90"/>'."\n";
        $xml .= '   <Column ss:Width="80"/>'."\n";
        $xml .= '   <Column ss:Width="90"/>'."\n";
        $xml .= '   <Column ss:Width="90"/>'."\n";

        // Table Header
        $xml .= '   <Row ss:Height="24">'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">ID</Data></Cell>'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Inmueble' : 'Property').'</Data></Cell>'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Arrendatario' : 'Tenant').'</Data></Cell>'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Vencimiento' : 'Due Date').'</Data></Cell>'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Fecha Pago' : 'Payment Date').'</Data></Cell>'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Renta' : 'Rent Amount').'</Data></Cell>'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Recargo Mora' : 'Late Fee').'</Data></Cell>'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Total' : 'Total Due').'</Data></Cell>'."\n";
        $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.($isEs ? 'Estado' : 'Status').'</Data></Cell>'."\n";
        $xml .= '   </Row>'."\n";

        foreach ($data['payments'] as $pay) {
            $propName = htmlspecialchars($pay->lease->property->name ?? '—', ENT_XML1, 'UTF-8');
            $tenName = htmlspecialchars($pay->lease->tenant->full_name ?? '—', ENT_XML1, 'UTF-8');
            $dueDate = $pay->due_date ? $pay->due_date->format('Y-m-d') : '';
            $payDate = $pay->payment_date ? $pay->payment_date->format('Y-m-d') : '—';
            $statusLabel = strtoupper($pay->status);

            $xml .= '   <Row>'."\n";
            $xml .= '    <Cell><Data ss:Type="Number">'.$pay->id.'</Data></Cell>'."\n";
            $xml .= '    <Cell><Data ss:Type="String">'.$propName.'</Data></Cell>'."\n";
            $xml .= '    <Cell><Data ss:Type="String">'.$tenName.'</Data></Cell>'."\n";
            $xml .= '    <Cell ss:StyleID="Date"><Data ss:Type="String">'.$dueDate.'</Data></Cell>'."\n";
            $xml .= '    <Cell ss:StyleID="Date"><Data ss:Type="String">'.$payDate.'</Data></Cell>'."\n";
            $xml .= '    <Cell ss:StyleID="Currency"><Data ss:Type="Number">'.$pay->amount.'</Data></Cell>'."\n";
            $xml .= '    <Cell ss:StyleID="Currency"><Data ss:Type="Number">'.$pay->late_fee_applied.'</Data></Cell>'."\n";
            $xml .= '    <Cell ss:StyleID="Currency"><Data ss:Type="Number">'.($pay->amount + $pay->late_fee_applied).'</Data></Cell>'."\n";
            $xml .= '    <Cell ss:StyleID="Status"><Data ss:Type="String">'.$statusLabel.'</Data></Cell>'."\n";
            $xml .= '   </Row>'."\n";
        }

        $xml .= '  </Table>'."\n";
        $xml .= ' </Worksheet>'."\n";
        // Worksheet 3: one line per tenant
        $xml .= ' <Worksheet ss:Name="'.($isEs ? 'Por Inquilino' : 'By Tenant').'">'."\n";
        $xml .= '  <Table ss:DefaultColumnWidth="110">'."\n";
        $xml .= '   <Column ss:Width="170"/>'."\n";
        $xml .= '   <Column ss:Width="190"/>'."\n";
        $xml .= '   <Row ss:Height="24">'."\n";
        foreach ($isEs ? ['Inquilino', 'Inmueble', 'Renta Mensual', 'Cobrado', 'Pagado', 'Mora', 'Saldo Pendiente'] : ['Tenant', 'Property', 'Monthly Rent', 'Charged', 'Paid', 'Late Fees', 'Balance Due'] as $heading) {
            $xml .= '    <Cell ss:StyleID="HeaderRow"><Data ss:Type="String">'.$heading.'</Data></Cell>'."\n";
        }
        $xml .= '   </Row>'."\n";
        foreach ($data['byTenant'] ?? [] as $row) {
            $xml .= '   <Row>'."\n";
            $xml .= '    <Cell><Data ss:Type="String">'.htmlspecialchars($row['tenant'], ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
            $xml .= '    <Cell><Data ss:Type="String">'.htmlspecialchars($row['property'], ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
            foreach (['rent', 'charged', 'paid', 'lateFees', 'owed'] as $key) {
                $xml .= '    <Cell ss:StyleID="Currency"><Data ss:Type="Number">'.$row[$key].'</Data></Cell>'."\n";
            }
            $xml .= '   </Row>'."\n";
        }
        $xml .= '  </Table>'."\n";
        $xml .= ' </Worksheet>'."\n";
        $xml .= '</Workbook>'."\n";

        return $xml;
    }

    protected function formatMonthLabel(int $monthNumber, int $year, string $lang): string
    {
        $monthsEs = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];

        $monthsEn = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];

        $monthName = $lang === 'es' ? ($monthsEs[$monthNumber] ?? '') : ($monthsEn[$monthNumber] ?? '');

        return $monthName.' '.$year;
    }
}
