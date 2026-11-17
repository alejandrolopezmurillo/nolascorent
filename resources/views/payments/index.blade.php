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
                <form action="{{ route('rent.sendReminders') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Enviar los recordatorios de renta a los inquilinos? / Send rent reminders to tenants?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-indigo rounded-pill px-3 shadow-2xs fw-bold">
                        <i class="fa-solid fa-bell me-1"></i> <span x-text="t('act_send_reminders')">Enviar Recordatorios Nolasco</span>
                    </button>
                </form>
                <form action="{{ route('payments.generateMonthly') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Generar los cobros del mes para todos los contratos activos? / Create this month\'s charges for all active leases?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-2xs">
                        <i class="fa-solid fa-calendar-check me-1"></i> <x-tr es="Generar Cobros del Mes" en="Create this month's charges" />
                    </button>
                </form>
                <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs" style="background: #12343b; border-color: #12343b;">
                    <i class="fa-solid fa-plus me-1"></i> <span x-text="t('payments_btn_new')">Registrar Pago</span>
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
        @if(session('error'))
            <div class="alert alert-warning alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @php($sendsAutomatically = auth()->user()->sendsReceiptsAutomatically())
        <div class="nr-card nr-receipt-mode mb-4">
            <div class="nr-receipt-mode-text">
                <div class="fw-bold text-dark"><i class="fa-solid fa-file-invoice-dollar text-indigo-600 me-1"></i> <span x-text="currentLang === 'es' ? 'Envío de facturas al inquilino' : 'Sending receipts to tenants'">Envío de facturas al inquilino</span></div>
                @if($sendsAutomatically)
                    <div class="small text-muted" x-text="currentLang === 'es' ? 'Automático: al registrar un pago, la factura en PDF se envía sola por correo y WhatsApp.' : 'Automatic: when a payment is recorded, the PDF receipt goes out by email and WhatsApp on its own.'">Automático: al registrar un pago, la factura en PDF se envía sola por correo y WhatsApp.</div>
                @else
                    <div class="small text-muted" x-text="currentLang === 'es' ? 'Manual: la factura solo se envía cuando usted pulsa “Enviar factura” en el pago.' : 'Manual: the receipt is only sent when you press “Send receipt” on the payment.'">Manual: la factura solo se envía cuando usted pulsa “Enviar factura” en el pago.</div>
                @endif
                @if($automaticFrom = \App\Http\Controllers\PaymentController::receiptsAutomaticFrom())
                    <div class="small text-muted mt-1"><i class="fa-solid fa-calendar-check text-indigo-600 me-1"></i><x-tr :es="'Solo para cobros que vencen desde el '.$automaticFrom->format('m/d/Y').'. Los meses anteriores no se envían solos.'" :en="'Only for charges due from '.$automaticFrom->format('m/d/Y').'. Earlier months are never sent on their own.'" /></div>
                @endif
            </div>
            <form method="POST" action="{{ route('payments.receiptDelivery') }}" class="nr-receipt-mode-switch" role="radiogroup" :aria-label="currentLang === 'es' ? 'Modo de envío de facturas' : 'Receipt delivery mode'">
                @csrf
                @method('PATCH')
                <button type="submit" name="receipt_delivery" value="automatic" class="{{ $sendsAutomatically ? 'is-active' : '' }}" role="radio" aria-checked="{{ $sendsAutomatically ? 'true' : 'false' }}">
                    <i class="fa-solid fa-bolt me-1"></i><span x-text="currentLang === 'es' ? 'Automático' : 'Automatic'">Automático</span>
                </button>
                <button type="submit" name="receipt_delivery" value="manual" class="{{ $sendsAutomatically ? '' : 'is-active' }}" role="radio" aria-checked="{{ $sendsAutomatically ? 'false' : 'true' }}">
                    <i class="fa-solid fa-hand-pointer me-1"></i><span x-text="currentLang === 'es' ? 'Manual' : 'Manual'">Manual</span>
                </button>
            </form>
        </div>

        <!-- Revenue KPI Cards -->
        <div class="nr-card mb-4">
            <div class="nr-summary is-3">
                <div>
                    <span class="nr-label" x-text="t('payments_stat_collected')">Total Recaudado</span>
                    <div class="nr-num" style="color: var(--nr-ok);">${{ number_format($totalCollected ?? 0, 2) }}</div>
                    <small><x-tr es="Cobros efectivamente acreditados" en="Payments actually received" /></small>
                </div>
                <div>
                    <span class="nr-label" x-text="t('payments_stat_pending')">Saldo Exigible</span>
                    <div class="nr-num" style="color: var(--nr-warn);">${{ number_format($totalPending ?? 0, 2) }}</div>
                    <small><x-tr es="Renta pendiente + moras acumuladas" en="Unpaid rent + late fees" /></small>
                </div>
                <div>
                    <span class="nr-label" x-text="t('payments_stat_overdue')">Moras Aplicadas</span>
                    <div class="nr-num" style="color: var(--nr-bad);">${{ number_format($totalLateFees ?? 0, 2) }}</div>
                    <small>{{ $overduePaymentsCount ?? 0 }} <x-tr :es="($overduePaymentsCount ?? 0) === 1 ? 'cuota con recargo' : 'cuotas con recargo'" :en="($overduePaymentsCount ?? 0) === 1 ? 'charge with a late fee' : 'charges with a late fee'" /></small>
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
                <table class="table table-hover align-middle mb-0 nr-stack">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('payments_tbl_lease')">Contrato / Inmueble</th>
                            <th x-text="t('payments_tbl_amount')">Importe Renta</th>
                            <th x-text="t('payments_tbl_due')">Vencimiento</th>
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
                                            <a href="{{ route('payments.edit', $p) }}" class="fw-bold text-dark heading-font text-decoration-none hover:text-indigo-600 d-block text-truncate" style="max-width: 230px;">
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
                                    <div class="small text-dark fw-medium">{{ $p->due_date->format('m/d/Y') }}</div>
                                    @if($p->payment_date)
                                        <div class="text-muted" style="font-size: 0.72rem;">
                                            <span x-text="currentLang === 'es' ? 'Pagado el' : 'Paid on'">Pagado el</span> {{ $p->payment_date->format('m/d/Y') }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <span class="small {{ $p->late_fee_applied > 0 ? 'text-danger fw-bold' : 'text-muted' }}">
                                        {{ $p->late_fee_applied > 0 ? '+$' . number_format($p->late_fee_applied, 2) : '$0.00' }}
                                    </span>
                                    <div class="text-muted" style="font-size: 0.72rem;"><x-late-fee-summary :lease="$p->lease" /></div>
                                </td>

                                <td>
                                    <div class="fw-bold {{ $p->late_fee_applied > 0 ? 'text-danger' : 'text-dark' }}">
                                        ${{ number_format($p->amount + $p->late_fee_applied, 2) }}
                                    </div>
                                    @if($p->late_fee_applied > 0)
                                        <div class="text-muted" style="font-size: 0.68rem;">
                                            ${{ number_format($p->amount, 0) }} + ${{ number_format($p->late_fee_applied, 0) }} <span x-text="currentLang === 'es' ? 'mora' : 'late fee'">mora</span>
                                        </div>
                                    @endif
                                    @if($p->installments->isNotEmpty() && $p->balanceDue() > 0)
                                        <div class="text-emerald-700 fw-semibold" style="font-size: 0.72rem;">
                                            <span x-text="currentLang === 'es' ? 'Recibido' : 'Received'">Recibido</span> ${{ number_format($p->amountPaid(), 2) }} · <span x-text="currentLang === 'es' ? 'Falta' : 'Owed'">Falta</span> ${{ number_format($p->balanceDue(), 2) }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <x-status-chip kind="payment" :value="$p->status" />
                                </td>

                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        @if($p->balanceDue() > 0)
                                            <a href="{{ route('payments.show', $p) }}#abonos" class="nr-icon-btn is-success" :title="currentLang === 'es' ? 'Agregar pago' : 'Add payment'" aria-label="Agregar pago"><i class="fa-solid fa-plus" aria-hidden="true"></i></a>
                                        @endif
                                        @if($p->status !== 'paid')
                                            <form method="POST" action="{{ route('payments.sendReminder', $p) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="nr-icon-btn" title="Enviar recordatorio bilingüe Nolasco Rent al inquilino" :title="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Send a bilingual reminder to the tenant' : 'Enviar recordatorio bilingüe Nolasco Rent al inquilino'" aria-label="Recordar"><i class="fa-regular fa-bell" aria-hidden="true"></i></button>
                                            </form>
                                        @endif
                                        @if(in_array($p->status, ['paid', 'partial'], true))
                                            <form method="POST" action="{{ route('payments.sendReceipt', $p) }}" class="d-inline" onsubmit="return confirm('¿Enviar la factura al inquilino por correo y WhatsApp? / Send the receipt to the tenant by email and WhatsApp?')">
                                                @csrf
                                                <button type="submit" class="nr-icon-btn is-success" :title="currentLang === 'es' ? 'Enviar factura' : 'Send receipt'" aria-label="Enviar factura"><i class="fa-regular fa-paper-plane" aria-hidden="true"></i></button>
                                            </form>
                                        @endif
                                        <a href="{{ route('payments.show', $p) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Ver' : 'View'" aria-label="Ver"><i class="fa-regular fa-eye" aria-hidden="true"></i></a>
                                        <a href="{{ route('payments.edit', $p) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Editar' : 'Edit'" aria-label="Editar"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                        <form method="POST" action="{{ route('payments.destroy', $p) }}" onsubmit="return confirm('¿Eliminar este pago? / Delete this payment?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nr-icon-btn is-danger" :title="currentLang === 'es' ? 'Eliminar' : 'Delete'" aria-label="Eliminar"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-receipt fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold" x-text="t('payments_empty_title')">No hay registros de pagos aún.</p>
                                    <a href="{{ route('payments.create') }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #12343b; border-color: #12343b;" x-text="t('payments_empty_btn')">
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
