<x-app-layout>
    <div class="py-6" x-data="dashboardApp()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Page Header -->
            @php
                $occRate = $totalProperties > 0 ? (int) round(($occupied / $totalProperties) * 100) : 0;
                $collectedRate = ($totalDue ?? 0) > 0 ? (int) round(max(0, min(100, (($totalDue - $totalBalance) / $totalDue) * 100))) : 100;

                $modules = [
                    ['key' => 'kpi_properties', 'label' => 'Propiedades', 'icon' => 'fa-building', 'color' => '#4f46e5', 'tint' => '#eef0ff', 'route' => route('properties.index'), 'id' => 'odometer-props', 'value' => $totalProperties],
                    ['key' => 'kpi_tenants', 'label' => 'Inquilinos', 'icon' => 'fa-users', 'color' => '#06b6d4', 'tint' => '#e6f8fb', 'route' => route('tenants.index'), 'id' => 'odometer-tenants', 'value' => $tenants],
                    ['key' => 'kpi_leases', 'label' => 'Contratos', 'icon' => 'fa-file-signature', 'color' => '#10b981', 'tint' => '#e7f8f1', 'route' => route('leases.index'), 'id' => 'odometer-leases', 'value' => $activeLeases],
                    ['key' => 'act_nav_payments', 'label' => 'Pagos', 'icon' => 'fa-money-bill-wave', 'color' => '#f59e0b', 'tint' => '#fef4e0', 'route' => route('payments.index'), 'id' => null, 'value' => '$'.number_format($totalCollected ?? 0, 2)],
                    ['key' => 'kpi_expenses', 'label' => 'Gastos', 'icon' => 'fa-receipt', 'color' => '#e11d48', 'tint' => '#fdebef', 'route' => route('expenses.index'), 'id' => null, 'value' => '$'.number_format($totalExpenses ?? 0, 2)],
                    ['key' => 'kpi_documents', 'label' => 'Documentos', 'icon' => 'fa-folder-open', 'color' => '#0284c7', 'tint' => '#e6f3fb', 'route' => route('documents.index'), 'id' => 'odometer-docs', 'value' => $documentsCount ?? 0],
                    ['key' => 'kpi_maintenance', 'label' => 'Mantenimiento', 'icon' => 'fa-screwdriver-wrench', 'color' => '#ea580c', 'tint' => '#fdeee4', 'route' => route('maintenance.index'), 'id' => 'odometer-maint', 'value' => $openMaintenance ?? 0],
                    ['key' => 'kpi_reports', 'label' => 'Reportes', 'icon' => 'fa-chart-pie', 'color' => '#8b5cf6', 'tint' => '#f1ecfe', 'route' => route('reports.index'), 'id' => null, 'value' => $reportsCount ?? 0],
                ];
            @endphp
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-start align-items-xl-end gap-3 mb-4">
                <div class="min-w-0">
                    <div class="nr-label nr-cap-first mb-1" id="dash-moment"></div>
                    <h1 class="heading-font fw-semibold mb-1" style="font-size: 1.9rem; color: var(--nr-text); line-height: 1.15;">
                        <x-tr es="Hola," en="Hello," /> {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}
                    </h1>
                    <p class="mb-0" style="color: var(--nr-muted); font-size: 0.92rem;" x-text="t('dash_subtitle')">Resumen de tu portafolio inmobiliario</p>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" data-bs-toggle="modal" data-bs-target="#sendEmailModal" class="nr-btn">
                        <i class="fa-regular fa-paper-plane"></i> <span x-text="t('act_send_email')">Enviar Correo</span>
                    </button>
                    <form action="{{ route('rent.sendReminders') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Enviar los recordatorios de renta a los inquilinos? / Send rent reminders to tenants?');">
                        @csrf
                        <button type="submit" class="nr-btn">
                            <i class="fa-regular fa-bell"></i> <span x-text="t('act_send_reminders')">Enviar Recordatorios</span>
                        </button>
                    </form>
                    <form action="{{ route('payments.generateMonthly') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Generar los cobros del mes para todos los contratos activos? / Create this month\'s charges for all active leases?');">
                        @csrf
                        <button type="submit" class="nr-btn is-primary">
                            <i class="fa-solid fa-calendar-plus"></i> <span x-text="t('act_generate_charges')">Generar Cobros del Mes</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Maintenance notice -->
            @if(isset($openMaintenance) && $openMaintenance > 0)
                <div class="nr-card d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4 px-3 py-3 px-md-4"
                     style="border-left: 3px solid var(--nr-warn);">
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-screwdriver-wrench mt-1" style="color: var(--nr-warn);"></i>
                        <div style="font-size: 0.9rem; color: var(--nr-text);">
                            <strong>
                                <span x-text="t('dash_maint_alert_title')">Atención Requerida</span>: {{ $openMaintenance }} <span x-text="t('dash_maint_alert_text')">solicitudes de mantenimiento abiertas o en proceso</span>.
                            </strong>
                            <span class="d-block" style="font-size: 0.82rem; color: var(--nr-muted);"><x-tr es="Asigna un técnico para que no se retrasen las reparaciones." en="Assign a technician so repairs are not delayed." /></span>
                        </div>
                    </div>
                    <a href="{{ route('maintenance.index') }}" class="nr-btn flex-shrink-0">
                        <span x-text="t('act_view_maintenance')">Mantenimiento</span> <i class="fa-solid fa-arrow-right" style="font-size: 0.72rem;"></i>
                    </a>
                </div>
            @endif

            <!-- Collection summary -->
            <div class="nr-card mb-4">
                <div class="nr-summary">
                    <div>
                        <span class="nr-label" x-text="t('dash_kpi_revenue')">Cobrado</span>
                        <div class="nr-num" style="color: var(--nr-ok);">${{ number_format($totalCollected ?? 0, 2) }}</div>
                        <small>{{ $collectedRate }}% <span x-text="currentLang === 'es' ? 'de lo exigible' : 'of the amount due'">de lo exigible</span></small>
                    </div>
                    <div>
                        <span class="nr-label" x-text="t('dash_stat_total_balance')">Por cobrar</span>
                        <div class="nr-num">${{ number_format($totalBalance ?? 0, 2) }}</div>
                        <small><span x-text="t('kpi_due_label')">Exigible:</span> ${{ number_format($totalDue ?? 0, 2) }}</small>
                    </div>
                    <div>
                        <span class="nr-label" x-text="t('kpi_overdue')">Vencidos</span>
                        <div class="nr-num" id="odometer-overdue" style="{{ $overduePayments > 0 ? 'color: var(--nr-bad);' : '' }}">{{ $overduePayments }}</div>
                        <small>
                            @if($overduePayments > 0)
                                <span id="odometer-pending">{{ $pendingPayments }}</span> <span x-text="t('kpi_pending')">Pendientes</span>
                            @else
                                <span x-text="t('kpi_all_current')">Cartera al día</span>
                            @endif
                        </small>
                    </div>
                    <div>
                        <span class="nr-label" x-text="t('dash_occupancy_rate')">Tasa de Ocupación</span>
                        <div class="nr-num">{{ $occRate }}%</div>
                        <small>{{ $occupied }} <span x-text="t('kpi_occ_short')">ocup.</span> · {{ $available }} <span x-text="t('kpi_avail_short')">disp.</span></small>
                    </div>
                </div>
                <div class="px-4 pb-4">
                    <div class="nr-meter is-ok" role="progressbar" aria-valuenow="{{ $collectedRate }}" aria-valuemin="0" aria-valuemax="100" aria-label="Porcentaje cobrado">
                        <span style="width: {{ $collectedRate }}%;"></span>
                    </div>
                </div>
            </div>

            <!-- Module tiles: each one links to its section with its own colour -->
            <div class="row g-3 mb-4">
                @foreach($modules as $module)
                    <div class="col-xl-3 col-md-6 col-6">
                        <div class="nr-module" style="--m: {{ $module['color'] }}; --mt: {{ $module['tint'] }};">
                            <div class="nr-module-top">
                                <span class="nr-module-icon"><i class="fa-solid {{ $module['icon'] }}"></i></span>
                                <span class="nr-module-name" x-text="t('{{ $module['key'] }}')">{{ $module['label'] }}</span>
                            </div>
                            <div @if($module['id']) id="{{ $module['id'] }}" @endif class="nr-num">{{ $module['value'] }}</div>
                            <div class="nr-module-sub">
                                @switch($module['key'])
                                    @case('kpi_properties')
                                        {{ $occupied }} <span x-text="t('kpi_occ_short')">ocup.</span> · {{ $available }} <span x-text="t('kpi_avail_short')">disp.</span>
                                        @break
                                    @case('kpi_tenants')
                                        <span x-text="t('kpi_token_access')">Con contrato en tus propiedades</span>
                                        @break
                                    @case('kpi_leases')
                                        <span x-text="t('kpi_active_contracts')">Vigentes</span> · ${{ number_format($monthlyRevenueExpected ?? 0, 2) }}<x-tr es="/mes" en="/mo" />
                                        @break
                                    @case('act_nav_payments')
                                        @if($overduePayments > 0)
                                            <span style="color: var(--nr-bad); font-weight: 600;">{{ $overduePayments }} <x-tr es="vencidos" en="overdue" /></span> · {{ $pendingPayments }} <x-tr es="pend." en="pending" />
                                        @else
                                            <span x-text="t('kpi_all_current')">Cartera al día</span>
                                        @endif
                                        @break
                                    @case('kpi_expenses')
                                        {{ $expensesCount ?? 0 }} <x-tr es="egresos registrados" en="expenses recorded" />
                                        @break
                                    @case('kpi_documents')
                                        <x-tr es="Contratos y recibos con QR" en="Leases and QR receipts" />
                                        @break
                                    @case('kpi_maintenance')
                                        @if(($openMaintenance ?? 0) > 0)
                                            <span style="color: var(--nr-warn); font-weight: 600;"><x-tr es="Solicitudes abiertas" en="Open requests" /></span>
                                        @else
                                            <x-tr es="Sin solicitudes abiertas" en="No open requests" />
                                        @endif
                                        @break
                                    @case('kpi_reports')
                                        <x-tr es="Informes en PDF y Excel" en="PDF and Excel reports" />
                                        @break
                                @endswitch
                            </div>
                            <a href="{{ $module['route'] }}" class="nr-module-link">
                                <i class="fa-solid {{ $module['icon'] }}"></i>
                                <span x-text="t('{{ $module['key'] }}')">{{ $module['label'] }}</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Main grid: ledger on the left, occupancy and leases on the right -->
            <div class="row g-4 mb-4 align-items-start">
                <div class="col-lg-8">
                    <div class="nr-card overflow-hidden">
                        <div class="nr-card-head flex-wrap">
                            <div class="nr-tabs" role="tablist">
                                <button type="button" role="tab" @click="activeTab = 'payments'" class="nr-tab" :class="{ 'is-active': activeTab === 'payments' }">
                                    <span x-text="t('dash_tab_payments')">Últimos pagos</span>
                                    <span class="nr-count">{{ $recentPayments->count() }}</span>
                                </button>
                                <button type="button" role="tab" @click="activeTab = 'maintenance'" class="nr-tab" :class="{ 'is-active': activeTab === 'maintenance' }">
                                    <span x-text="t('dash_tab_maintenance')">Mantenimiento</span>
                                    @if(isset($openMaintenance) && $openMaintenance > 0)
                                        <span class="nr-count is-bad">{{ $openMaintenance }}</span>
                                    @endif
                                </button>
                            </div>
                            <a :href="activeTab === 'payments' ? '{{ route('payments.index') }}' : '{{ route('maintenance.index') }}'" class="nr-btn" style="padding: 6px 12px;">
                                <span x-text="t('dash_view_all_payments')">Ver todos</span>
                            </a>
                        </div>

                        <!-- Filters -->
                        <div class="px-3 px-md-4 py-3" style="border-bottom: 1px solid var(--nr-line-soft); background: #fbfcfe;">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-4">
                                    <label class="visually-hidden" for="dash-filter" x-text="t('dash_filter_status')">Filtrar por Estado</label>
                                    <select class="form-select form-select-sm select2-dash" id="dash-filter" @change="statusFilter = $event.target.value">
                                        <option value="all" x-text="t('dash_status_all')">Todos los registros</option>
                                        <option value="paid" x-text="t('status_paid')">Pagados (Paid)</option>
                                        <option value="pending" x-text="t('status_pending')">Pendientes (Pending)</option>
                                        <option value="partial" x-text="t('status_partial')">Parciales (Partial)</option>
                                        <option value="overdue" x-text="t('dash_status_overdue')">Pagos Vencidos (Overdue)</option>
                                        <option value="available" x-text="t('dash_status_available')">Disponibles (Available)</option>
                                        <option value="occupied" x-text="t('dash_status_occupied')">Ocupadas (Occupied)</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="visually-hidden" for="dash-date" x-text="t('dash_filter_date')">Rango de Fecha</label>
                                    <input type="text" id="dash-date" class="form-control form-control-sm" style="border-radius: 8px;" :placeholder="t('dash_date_placeholder')">
                                </div>
                                <div class="col-md-3">
                                    <label class="visually-hidden" for="dash-search"><x-tr es="Búsqueda rápida" en="Quick search" /></label>
                                    <input type="text" id="dash-search" x-model="searchQuery" class="form-control form-control-sm" style="border-radius: 8px;" placeholder="Buscar inquilino o propiedad">
                                </div>
                                <div class="col-md-2">
                                    <button class="nr-btn is-dark w-100" style="padding: 6px 10px;" id="dash-apply">
                                        <span x-text="t('dash_filter_apply')">Aplicar</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="table-mobile-hint">
                            <i class="fa-solid fa-arrows-left-right"></i>
                            <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
                        </div>

                        <!-- TAB 1: Recent Payments Table -->
                        <div class="table-responsive" x-show="activeTab === 'payments'" style="border-radius: 0;">
                            <table class="nr-table">
                                <thead>
                                    <tr>
                                        <th x-text="t('tbl_property_lease')">Inmueble / Contrato</th>
                                        <th x-text="t('tbl_amount')">Monto</th>
                                        <th x-text="t('tbl_status')">Estado</th>
                                        <th x-text="t('tbl_due_date')">Vencimiento</th>
                                        <th class="text-end" x-text="t('tbl_actions')">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPayments as $payment)
                                        <tr class="clickable-row" onclick="window.location='{{ route('payments.edit', $payment) }}'" x-show="filterPayment('{{ $payment->status }}', '{{ strtolower(($payment->lease->property->name ?? '').' '.($payment->lease->tenant->full_name ?? '')) }}')">
                                            <td>
                                                <a href="{{ route('payments.edit', $payment) }}" class="fw-semibold text-decoration-none text-truncate d-block" style="max-width: 230px; color: var(--nr-text);">
                                                    {{ $payment->lease->property->name ?? 'Contrato #'.$payment->lease_id }}
                                                </a>
                                                @if($payment->lease && $payment->lease->tenant_id)
                                                    <a href="{{ route('tenants.edit', $payment->lease->tenant_id) }}" onclick="event.stopPropagation()" class="nr-sub text-decoration-none">
                                                        {{ $payment->lease->tenant->full_name ?? 'Inquilino General' }} · #{{ $payment->lease_id }}
                                                    </a>
                                                @else
                                                    <span class="nr-sub">{{ $payment->lease->tenant->full_name ?? 'Inquilino General' }} · #{{ $payment->lease_id }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="nr-num" style="font-size: 0.95rem;">${{ number_format($payment->amount, 2) }}</span>
                                                @if($payment->late_fee_applied > 0)
                                                    <span class="nr-sub" style="color: var(--nr-bad);">+${{ number_format($payment->late_fee_applied, 2) }} <x-tr es="mora" en="late fee" /></span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($payment->status === 'paid')
                                                    <span class="nr-chip is-ok"><span x-text="t('status_paid')">Pagado</span></span>
                                                @elseif($payment->status === 'partial')
                                                    <span class="nr-chip is-warn"><span x-text="t('status_partial')">Parcial</span></span>
                                                @elseif($payment->status === 'overdue')
                                                    <span class="nr-chip is-bad"><span x-text="currentLang === 'es' ? 'Vencido' : 'Overdue'">Vencido</span></span>
                                                @else
                                                    <span class="nr-chip is-brand"><span x-text="t('status_pending')">Pendiente</span></span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $payment->due_date ? $payment->due_date->format('m/d/Y') : '-' }}
                                                <span class="nr-sub moment-from" data-date="{{ $payment->due_date ? $payment->due_date->toIsoString() : '' }}"></span>
                                            </td>
                                            <td class="text-end" onclick="event.stopPropagation()">
                                                <div class="d-inline-flex gap-1 flex-nowrap">
                                                    <a href="{{ route('payments.show', $payment) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Ver' : 'View'" aria-label="Ver pago">
                                                        <i class="fa-regular fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('payments.edit', $payment) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Editar' : 'Edit'" aria-label="Editar pago">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="nr-empty">
                                                <i class="fa-solid fa-receipt"></i>
                                                <span x-text="t('dash_no_payments')">No hay pagos registrados aún en el sistema.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- TAB 2: Recent Maintenance Tickets -->
                        <div class="table-responsive" x-show="activeTab === 'maintenance'" style="display: none; border-radius: 0;">
                            <table class="nr-table">
                                <thead>
                                    <tr>
                                        <th><x-tr es="Solicitud" en="Request" /></th>
                                        <th><x-tr es="Inmueble" en="Property" /></th>
                                        <th><x-tr es="Prioridad" en="Priority" /></th>
                                        <th><x-tr es="Estado" en="Status" /></th>
                                        <th class="text-end"><x-tr es="Acción" en="Action" /></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($recentMaintenance) && $recentMaintenance->isNotEmpty())
                                        @foreach($recentMaintenance as $ticket)
                                            <tr class="clickable-row" onclick="window.location='{{ route('maintenance.edit', $ticket) }}'">
                                                <td>
                                                    <a href="{{ route('maintenance.edit', $ticket) }}" class="fw-semibold text-decoration-none text-truncate d-block" style="max-width: 220px; color: var(--nr-text);">
                                                        {{ $ticket->title }}
                                                    </a>
                                                    <span class="nr-sub text-truncate" style="max-width: 220px;">{{ Str::limit($ticket->description, 35) }}</span>
                                                </td>
                                                <td>
                                                    @if($ticket->property_id)
                                                        <a href="{{ route('properties.edit', $ticket->property_id) }}" onclick="event.stopPropagation()" class="text-decoration-none" style="color: var(--nr-text);">
                                                            {{ $ticket->property->name ?? 'Propiedad General' }}
                                                        </a>
                                                    @else
                                                        {{ $ticket->property->name ?? 'Propiedad General' }}
                                                    @endif
                                                    @if($ticket->tenant_id)
                                                        <a href="{{ route('tenants.edit', $ticket->tenant_id) }}" onclick="event.stopPropagation()" class="nr-sub text-decoration-none">
                                                            {{ $ticket->tenant->full_name ?? 'Inquilino General' }}
                                                        </a>
                                                    @else
                                                        <span class="nr-sub">{{ $ticket->tenant->full_name ?? 'Inquilino General' }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($ticket->priority === 'emergency')
                                                        <span class="nr-chip is-bad"><x-tr es="Emergencia" en="Emergency" /></span>
                                                    @elseif($ticket->priority === 'high')
                                                        <span class="nr-chip is-warn"><x-tr es="Alta" en="High" /></span>
                                                    @elseif($ticket->priority === 'medium')
                                                        <span class="nr-chip is-brand"><x-tr es="Media" en="Medium" /></span>
                                                    @else
                                                        <span class="nr-chip"><x-tr es="Baja" en="Low" /></span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($ticket->status === 'resolved' || $ticket->status === 'completed')
                                                        <span class="nr-chip is-ok"><x-tr es="Resuelto" en="Resolved" /></span>
                                                    @elseif($ticket->status === 'in_progress')
                                                        <span class="nr-chip is-brand"><x-tr es="En Proceso" en="In progress" /></span>
                                                    @else
                                                        <span class="nr-chip is-warn"><x-tr es="Pendiente" en="Pending" /></span>
                                                    @endif
                                                </td>
                                                <td class="text-end" onclick="event.stopPropagation()">
                                                    <div class="d-inline-flex gap-1 flex-nowrap">
                                                        <a href="{{ route('maintenance.show', $ticket) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Ver' : 'View'" aria-label="Ver solicitud">
                                                            <i class="fa-regular fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('maintenance.edit', $ticket) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Editar' : 'Edit'" aria-label="Editar solicitud">
                                                            <i class="fa-solid fa-pen"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="nr-empty">
                                                <i class="fa-solid fa-screwdriver-wrench"></i>
                                                <x-tr es="No hay solicitudes de mantenimiento registradas." en="No maintenance requests yet." />
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right column: occupancy and recent leases -->
                <div class="col-lg-4">
                    <div class="nr-card mb-4">
                        <div class="nr-card-head">
                            <h2 class="nr-title" x-text="t('dash_health_title')">Ocupación</h2>
                            <span class="nr-chip is-ok is-plain">{{ $occRate }}% <span x-text="t('kpi_occupancy')">ocupación</span></span>
                        </div>
                        <div class="p-4">
                            <div class="nr-meter mb-3" role="progressbar" aria-valuenow="{{ $occRate }}" aria-valuemin="0" aria-valuemax="100" aria-label="Tasa de ocupación">
                                <span style="width: {{ $occRate }}%;"></span>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size: 0.84rem; color: var(--nr-muted);">
                                <span><strong style="color: var(--nr-text);">{{ $occupied }}</strong> <span x-text="currentLang === 'es' ? 'ocupadas' : 'occupied'">ocupadas</span></span>
                                <span><strong style="color: var(--nr-text);">{{ $available }}</strong> <span x-text="currentLang === 'es' ? 'disponibles' : 'available'">disponibles</span></span>
                                <span><strong style="color: var(--nr-text);">{{ $totalProperties }}</strong> <x-tr es="total" en="total" /></span>
                            </div>
                            <div class="d-grid gap-2 mt-4">
                                <a href="{{ route('payments.index') }}" class="nr-btn">
                                    <i class="fa-solid fa-calculator" style="color: var(--nr-brand);"></i>
                                    <span x-text="t('dash_btn_audit')">Conciliación de Cartera</span>
                                </a>
                                <a href="{{ route('reports.index') }}" class="nr-btn">
                                    <i class="fa-solid fa-file-lines" style="color: var(--nr-brand);"></i>
                                    <span x-text="t('dash_btn_reports')">Centro de Reportes PDF/Excel</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="nr-card overflow-hidden">
                        <div class="nr-card-head">
                            <h2 class="nr-title" x-text="t('dash_recent_leases_title')">Contratos Recientes</h2>
                            <a href="{{ route('leases.index') }}" class="text-decoration-none fw-semibold" style="font-size: 0.82rem; color: var(--nr-brand);" x-text="t('dash_view_all_leases')">Ver todos</a>
                        </div>
                        @forelse($recentLeases as $lease)
                            <div class="nr-row clickable-row" onclick="window.location='{{ route('leases.edit', $lease) }}'">
                                <div class="nr-row-main">
                                    <a href="{{ route('leases.edit', $lease) }}" class="nr-row-title">
                                        {{ $lease->property->name ?? 'Propiedad #'.$lease->property_id }}
                                    </a>
                                    @if($lease->tenant_id)
                                        <a href="{{ route('tenants.edit', $lease->tenant_id) }}" onclick="event.stopPropagation()" class="nr-row-meta text-decoration-none">
                                            {{ $lease->tenant->full_name ?? 'Inquilino' }}
                                        </a>
                                    @else
                                        <span class="nr-row-meta">{{ $lease->tenant->full_name ?? 'Inquilino' }}</span>
                                    @endif
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <span class="nr-num d-block" style="font-size: 0.95rem;">${{ number_format($lease->monthly_rent, 2) }}</span>
                                    <a href="{{ route('leases.show', $lease) }}" onclick="event.stopPropagation()" class="nr-row-meta text-decoration-none">{{ ['active' => 'Activo', 'draft' => 'Borrador', 'expired' => 'Vencido', 'terminated' => 'Terminado'][$lease->status] ?? ucfirst($lease->status) }}</a>
                                </div>
                            </div>
                        @empty
                            <div class="nr-empty" x-text="t('dash_no_leases')">No hay contratos registrados aún.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Send Email Notification Modal -->
            <div class="modal fade" id="sendEmailModal" tabindex="-1" aria-labelledby="sendEmailModalLabel" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                        <!-- Modal Header with Executive Gradient -->
                        <div class="p-4 text-white position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="w-10 h-10 rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center text-sky-400">
                                        <i class="fa-solid fa-paper-plane fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="heading-font fw-bold mb-0 text-white" id="sendEmailModalLabel" x-text="t('dash_email_modal_title')">
                                            Enviar Correo Electrónico
                                        </h5>
                                        <p class="small text-slate-300 mb-0" x-text="t('dash_email_modal_subtitle')">
                                            Comunicación oficial y avisos automáticos a inquilinos
                                        </p>
                                    </div>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>

                        <!-- Modal Body Form -->
                        <form action="{{ route('dashboard.sendEmail') }}" method="POST" class="p-4 bg-light bg-opacity-25">
                            @csrf

                            <!-- Quick Template Pills -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted text-uppercase tracking-wider" x-text="t('dash_email_template_label')">Plantilla Rápida</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" @click="applyTemplate('reminder')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'reminder' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_reminder')">⏰ Recordatorio Pago</span>
                                    </button>
                                    <button type="button" @click="applyTemplate('overdue')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'overdue' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_overdue')">⚠️ Pago Vencido (No pagó)</span>
                                    </button>
                                    <button type="button" @click="applyTemplate('lease')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'lease' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_lease')">📋 Renovación Contrato</span>
                                    </button>
                                    <button type="button" @click="applyTemplate('maintenance')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'maintenance' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_maint')">🔧 Aviso Mantenimiento</span>
                                    </button>
                                    <button type="button" @click="applyTemplate('general')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'general' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_custom')">✉️ Personalizado</span>
                                    </button>
                                </div>
                                <input type="hidden" name="template_type" :value="templateType">
                            </div>

                            <!-- Recipient Options -->
                            <div class="mb-3 p-3 rounded-3 border bg-white shadow-2xs">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label small fw-bold text-dark mb-0" x-text="t('dash_email_recipient_type')">Tipo de Destinatario</label>
                                    <div class="d-flex gap-3 small">
                                        <label class="d-flex align-items-center gap-1 cursor-pointer">
                                            <input type="radio" name="recip_opt" value="tenant" x-model="recipientType" class="form-check-input mt-0">
                                            <span x-text="t('dash_email_registered_tenant')">Inquilino Registrado</span>
                                        </label>
                                        <label class="d-flex align-items-center gap-1 cursor-pointer">
                                            <input type="radio" name="recip_opt" value="custom" x-model="recipientType" class="form-check-input mt-0">
                                            <span x-text="t('dash_email_custom_email')">Otro Correo</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Tenant Dropdown if registered tenant -->
                                <div x-show="recipientType === 'tenant'" class="mb-3">
                                    <select class="form-select rounded-3" @change="onTenantChange($event)">
                                        <option value="" x-text="t('dash_email_select_tenant')">Seleccionar Inquilino...</option>
                                        @foreach($tenantsList as $t)
                                            <option value="{{ $t->email }}" data-name="{{ $t->full_name }}">
                                                {{ $t->full_name }} ({{ $t->email }})
                                                @if($t->leases->isNotEmpty())
                                                    — {{ $t->leases->first()->property->name ?? 'Propiedad' }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted mb-1" x-text="t('dash_email_recipient_email')">Correo Electrónico *</label>
                                        <input type="email" name="recipient_email" x-model="recipientEmail" required class="form-control rounded-3" placeholder="inquilino@ejemplo.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted mb-1" x-text="t('dash_email_recipient_name')">Nombre Completo</label>
                                        <input type="text" name="recipient_name" x-model="recipientName" class="form-control rounded-3" placeholder="Nombre del inquilino o destinatario" :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Tenant or recipient name' : 'Nombre del inquilino o destinatario'">
                                    </div>
                                </div>
                            </div>

                            <!-- Subject Input -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark" x-text="t('dash_email_subject')">Asunto del Correo *</label>
                                <input type="text" name="subject" x-model="subject" required class="form-control rounded-3" placeholder="Asunto oficial de la comunicación" :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Subject' : 'Asunto oficial de la comunicación'">
                            </div>

                            <!-- Message Body -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-dark" x-text="t('dash_email_message')">Cuerpo del Mensaje *</label>
                                <textarea name="message" x-model="message" rows="6" required class="form-control rounded-3" style="font-size: 0.9rem;" placeholder="Escriba el comunicado o mensaje detallado..." :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Write your message…' : 'Escriba el comunicado o mensaje detallado...'"></textarea>
                            </div>

                            <!-- Modal Actions -->
                            <div class="d-flex justify-content-end align-items-center gap-2 pt-2 border-top">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal" x-text="t('dash_email_btn_cancel')">
                                    Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                                    <i class="fa-solid fa-paper-plane me-1.5"></i> <span x-text="t('dash_email_btn_send')">Enviar Correo</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Dashboard Interactive Scripts -->
    <script>
        function dashboardApp() {
            return {
                searchQuery: '',
                statusFilter: 'all',
                activeTab: 'payments',
                recipientType: 'tenant',
                recipientName: '',
                recipientEmail: '',
                templateType: 'reminder',
                subject: '',
                message: '',
                init() {
                    this.applyTemplate('reminder');
                    window.addEventListener('lang-changed', () => {
                        this.applyTemplate(this.templateType);
                    });
                },
                filterPayment(status, text) {
                    if (this.statusFilter !== 'all' && this.statusFilter !== status) {
                        return false;
                    }
                    if (this.searchQuery.trim() !== '') {
                        const q = this.searchQuery.toLowerCase().trim();
                        return text.includes(q);
                    }
                    return true;
                },
                onTenantChange(e) {
                    const opt = e.target.options[e.target.selectedIndex];
                    if (opt && opt.value) {
                        this.recipientEmail = opt.value;
                        this.recipientName = opt.dataset.name || '';
                    } else {
                        this.recipientEmail = '';
                        this.recipientName = '';
                    }
                },
                applyTemplate(type) {
                    this.templateType = type;
                    const lang = localStorage.getItem('nolascorent_lang') || 'es';
                    const isEs = lang === 'es';

                    if (type === 'reminder') {
                        this.subject = isEs 
                            ? 'Recordatorio: Se Aproxima el Pago de Renta — Nolasco Rent' 
                            : 'Upcoming Rent Reminder: Payment Approaching — Nolasco Rent';
                        this.message = isEs
                            ? "Estimado(a) arrendatario(a),\n\nLe recordamos cordialmente que se aproxima la fecha límite de pago correspondiente a la renta de su inmueble en Nolasco Rent. Agradecemos gestionar su abono oportunamente para mantener su cuenta al día y evitar recargos contractuales por mora.\n\nSi ya realizó su pago, por favor ignore este mensaje o adjúntenos el comprobante respectivo.\n\nCordialmente,\nAdministración Nolasco Rent"
                            : "Dear Tenant,\n\nThis is a friendly reminder that your upcoming rent payment deadline for your property at Nolasco Rent is approaching. Please ensure your payment is made on or before the due date to maintain your account in good standing and avoid contractual late fees.\n\nIf you have already submitted payment, please disregard this notice.\n\nBest regards,\nNolasco Rent Management";
                    } else if (type === 'overdue') {
                        this.subject = isEs 
                            ? 'Aviso Urgente: No ha Pagado su Renta (Vencido) — Nolasco Rent' 
                            : 'Urgent Notice: Rent Has Not Been Paid (Past Due) — Nolasco Rent';
                        this.message = isEs
                            ? "Estimado(a) arrendatario(a),\n\nLe notificamos formalmente que a la fecha no ha pagado la renta correspondiente a su inmueble en Nolasco Rent, encontrándose su pago vencido y pendiente de acreditación. Le solicitamos gestionar la regularización inmediata del saldo pendiente a la mayor brevedad para evitar recargos contractuales por mora o acciones de cobranza.\n\nSi ya realizó su pago recientemente, por favor ignore este aviso o remítanos el comprobante respectivo a la brevedad.\n\nAtentamente,\nAdministración Nolasco Rent"
                            : "Dear Tenant,\n\nPlease be advised that our records indicate you have not paid your rent for your property at Nolasco Rent, and your account is now past due. We kindly request that you settle this outstanding balance immediately to avoid contractual late fees or further collection procedures.\n\nIf you have already submitted your payment recently, please disregard this notice or reply with your payment receipt promptly.\n\nSincerely,\nNolasco Rent Management";
                    } else if (type === 'lease') {
                        this.subject = isEs 
                            ? 'Aviso de Renovación de Contrato de Arrendamiento' 
                            : 'Lease Agreement Renewal Notice';
                        this.message = isEs
                            ? "Estimado(a) arrendatario(a),\n\nNos comunicamos con usted con relación a la proximidad del vencimiento de su contrato de arrendamiento. Nos complacería conversar con usted sobre las condiciones para su renovación por un nuevo período.\n\nPor favor contáctenos a la brevedad para coordinar la formalización de la respectiva adenda o contrato.\n\nAtentamente,\nAdministración Inmobiliaria"
                            : "Dear Tenant,\n\nWe are writing to you regarding the upcoming expiration of your lease agreement. We would welcome the opportunity to discuss renewal terms for a new period.\n\nPlease contact our office at your convenience to coordinate renewal details.\n\nSincerely,\nProperty Management";
                    } else if (type === 'maintenance') {
                        this.subject = isEs 
                            ? 'Notificación de Mantenimiento e Inspección Técnica' 
                            : 'Scheduled Property Maintenance & Inspection Notice';
                        this.message = isEs
                            ? "Estimado(a) arrendatario(a),\n\nLe informamos que se ha programado una visita de mantenimiento e inspección técnica en el inmueble durante los próximos días. El personal técnico acudirá debidamente identificado.\n\nAgradecemos facilitar el acceso o notificarnos en caso de requerir coordinar un horario específico.\n\nGracias por su colaboración."
                            : "Dear Tenant,\n\nPlease be advised that scheduled maintenance and technical inspection will be conducted at the property in the coming days. Technicians will be properly badged.\n\nPlease ensure access or notify us if a schedule adjustment is required.\n\nThank you for your cooperation.";
                    } else {
                        this.subject = '';
                        this.message = '';
                    }
                }
            };
        }

        document.addEventListener('DOMContentLoaded', function(){
            // Live clock formatted via Moment.js
            if (window.moment) {
                const el = document.getElementById('dash-moment');
                if (el) el.textContent = new Date().toLocaleDateString(localStorage.getItem('nolascorent_lang') === 'en' ? 'en-US' : 'es-ES', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });

                const headerEl = document.getElementById('dash-moment-header');
                if (headerEl) headerEl.textContent = window.moment().format('LT · ll');

                const relativeLang = localStorage.getItem('nolascorent_lang') === 'en' ? 'en' : 'es';
                const relative = new Intl.RelativeTimeFormat(relativeLang, { numeric: 'auto' });
                document.querySelectorAll('.moment-from').forEach(e => {
                    if (! e.dataset.date) {
                        return;
                    }
                    const days = Math.round((new Date(e.dataset.date) - new Date()) / 86400000);
                    const abs = Math.abs(days);
                    e.textContent = abs < 31
                        ? relative.format(days, 'day')
                        : abs < 365
                            ? relative.format(Math.round(days / 30), 'month')
                            : relative.format(Math.round(days / 365), 'year');
                });
            }

            // Select2 + jQuery UI Datepicker initialization
            if (window.$ && window.$.fn && window.$.fn.select2) {
                window.$('.select2-dash').select2({ width: '100%' });
                window.$('#dash-date').datepicker({ dateFormat: 'yy-mm-dd' });

                window.$('#dash-apply').on('click', function(){
                    const filter = window.$('#dash-filter').val();
                    const date = window.$('#dash-date').val();
                    if (window.Swal) {
                        window.Swal.fire({
                            icon: 'success',
                            title: 'Filtro Aplicado',
                            text: `Estado: ${filter} — Fecha: ${date || 'Todas'}`,
                            confirmButtonColor: '#4f46e5',
                            timer: 2000
                        });
                    }
                });
            }

            // Odometer animation
            setTimeout(() => {
                const set = (id, val) => {
                    const e = document.getElementById(id);
                    if (e) e.innerHTML = val;
                };
                set('odometer-props', {{ (int)$totalProperties }});
                set('odometer-leases', {{ (int)$activeLeases }});
                set('odometer-tenants', {{ (int)$tenants }});
                set('odometer-overdue', {{ (int)$overduePayments }});
                set('odometer-pending', {{ (int)$pendingPayments }});
                set('odometer-docs', {{ (int)$documentsCount }});
                set('odometer-maint', {{ (int)$openMaintenance }});
            }, 300);
        });
    </script>
</x-app-layout>
