<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-money-check-dollar text-emerald-600 me-2"></i> <span x-text="t('payments_title')">Pagos y Cartera</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('payments_subtitle')">
                    Libro mayor de recaudación, estados de cuenta y moras liquidadas
                </p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <form action="{{ route('rent.sendReminders') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Deseas procesar y enviar los recordatorios de renta Nolasco Rent a todos los inquilinos (Se aproxima el pago y No ha pagado)?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-indigo rounded-pill px-3 shadow-2xs fw-bold">
                        <i class="fa-solid fa-bell me-1"></i> <span x-text="t('act_send_reminders')">Enviar Recordatorios Nolasco</span>
                    </button>
                </form>
                <form action="{{ route('payments.generateMonthly') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Deseas generar los cobros de renta para todos los contratos activos de este mes (según su día de vencimiento mensual)?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-2xs">
                        <i class="fa-solid fa-calendar-check me-1"></i> Generar Cobros del Mes
                    </button>
                </form>
                <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs" style="background: #4f46e5; border-color: #4f46e5;">
                    <i class="fa-solid fa-plus me-1"></i> <span x-text="t('payments_btn_new')">+ Registrar Pago</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Revenue KPI Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-emerald-50 text-emerald-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-circle-dollar-to-slot"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('payments_stat_collected')">Total Recaudado</div>
                        <div class="heading-font fw-bold fs-4 text-emerald-600">${{ number_format($totalCollected ?? 0, 2) }}</div>
                        <div class="small text-muted" style="font-size: 0.70rem;">Cobros efectivamente acreditados</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-amber-50 text-amber-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('payments_stat_pending')">Saldo Exigible</div>
                        <div class="heading-font fw-bold fs-4 text-amber-600">${{ number_format($totalPending ?? 0, 2) }}</div>
                        <div class="small text-muted" style="font-size: 0.70rem;">Canon pendiente + moras acumuladas</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-white rounded-4 border p-3.5 shadow-2xs d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-rose-50 text-rose-600 d-flex align-items-center justify-content-center fs-4">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <div>
                        <div class="text-muted small" style="font-size: 0.75rem;" x-text="t('payments_stat_overdue')">Moras Aplicadas</div>
                        <div class="heading-font fw-bold fs-4 text-rose-600">${{ number_format($totalLateFees ?? 0, 2) }}</div>
                        <div class="small text-muted" style="font-size: 0.70rem;">
                            {{ $overduePaymentsCount ?? 0 }} {{ ($overduePaymentsCount ?? 0) === 1 ? 'cuota con recargo' : 'cuotas con recargo' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments Ledger Table -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('payments_tbl_lease')">Contrato / Inmueble</th>
                            <th x-text="t('payments_tbl_amount')">Importe Renta</th>
                            <th x-text="t('payments_tbl_due')">Vencimiento</th>
                            <th x-text="t('payments_tbl_paid')">Fecha de Pago</th>
                            <th x-text="t('payments_tbl_late')">Recargo Mora</th>
                            <th x-text="t('payments_tbl_total')">Total</th>
                            <th x-text="t('payments_tbl_status')">Estado</th>
                            <th class="text-end pe-4" x-text="t('payments_tbl_actions')">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $p)
                            <tr class="clickable-row" onclick="window.location='{{ route('payments.edit', $p) }}'">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="{{ route('payments.edit', $p) }}" class="text-decoration-none">
                                            <div class="w-10 h-10 rounded-3 bg-indigo-50 text-indigo-600 d-flex align-items-center justify-content-center fw-bold shrink-0">
                                                #{{ $p->lease_id }}
                                            </div>
                                        </a>
                                        <div>
                                            <a href="{{ route('payments.edit', $p) }}" class="fw-bold text-dark heading-font text-decoration-none hover:text-indigo-600 d-block">
                                                {{ $p->lease->property->name ?? 'Inmueble' }}
                                            </a>
                                            <div class="small text-muted" style="font-size: 0.72rem;">{{ $p->lease->tenant->full_name ?? 'Inquilino' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <a href="{{ route('payments.edit', $p) }}" class="fw-bold text-dark text-decoration-none hover:text-indigo-600">
                                        ${{ number_format($p->amount, 2) }}
                                    </a>
                                </td>

                                <td>
                                    <div class="small text-dark fw-medium">{{ $p->due_date->format('d/m/Y') }}</div>
                                </td>

                                <td>
                                    @if($p->payment_date)
                                        <div class="small text-dark fw-medium">{{ $p->payment_date->format('d/m/Y') }}</div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="small {{ $p->late_fee_applied > 0 ? 'text-danger fw-bold' : 'text-muted' }}">
                                        {{ $p->late_fee_applied > 0 ? '+$' . number_format($p->late_fee_applied, 2) : '$0.00' }}
                                    </span>
                                    <div class="text-muted" style="font-size: 0.68rem;" title="Cláusula de mora estipulada en el contrato">
                                        @if($p->lease->late_fee_type === 'daily')
                                            ${{ number_format($p->lease->late_fee_amount, 0) }}/d (Día {{ $p->lease->due_day ?? 5 }})
                                        @elseif($p->lease->late_fee_type === 'fixed')
                                            Fijo ${{ number_format($p->lease->late_fee_amount, 0) }}
                                        @elseif($p->lease->late_fee_type === 'percentage')
                                            {{ $p->lease->late_fee_amount }}%
                                        @else
                                            Sin recargo
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-bold {{ $p->late_fee_applied > 0 ? 'text-danger' : 'text-dark' }}">
                                        ${{ number_format($p->amount + $p->late_fee_applied, 2) }}
                                    </div>
                                    @if($p->late_fee_applied > 0)
                                        <div class="text-muted" style="font-size: 0.68rem;">
                                            ${{ number_format($p->amount, 0) }} + ${{ number_format($p->late_fee_applied, 0) }} mora
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    @if($p->status === 'paid')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                                            <i class="fa-solid fa-circle-check me-1 text-emerald-600"></i> Pagado
                                        </span>
                                    @elseif($p->status === 'partial')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #e0f2fe; border: 1px solid #7dd3fc; color: #000000 !important; font-weight: 700;">
                                            <i class="fa-solid fa-circle-half-stroke me-1 text-sky-600"></i> Parcial
                                        </span>
                                    @elseif($p->status === 'overdue')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fee2e2; border: 1px solid #fca5a5; color: #000000 !important; font-weight: 700;">
                                            <i class="fa-solid fa-clock-rotate-left me-1 text-rose-600"></i> Vencido
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;">
                                            <i class="fa-solid fa-hourglass-start me-1 text-amber-600"></i> Pendiente
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        @if($p->status !== 'paid')
                                            <form method="POST" action="{{ route('payments.sendReminder', $p) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-amber-700 shadow-2xs fw-semibold" style="font-size: 0.78rem;" title="Enviar recordatorio bilingüe Nolasco Rent al inquilino">
                                                    <i class="fa-solid fa-bell me-1 text-amber-500"></i><span x-text="currentLang === 'es' ? 'Recordar' : 'Remind'">Recordar</span>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('payments.show', $p) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-dark shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</span>
                                        </a>
                                        <a href="{{ route('payments.edit', $p) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-indigo-600 shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                                        </a>
                                        <form method="POST" action="{{ route('payments.destroy', $p) }}" onsubmit="return confirm('¿Confirmas eliminar este registro de pago?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-danger shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                                <span x-text="currentLang === 'es' ? 'Eliminar' : 'Delete'">Eliminar</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-receipt fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold" x-text="t('payments_empty_title')">No hay registros de pagos aún.</p>
                                    <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;" x-text="t('payments_empty_btn')">
                                        Registrar Primer Pago
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="p-3 border-top">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
