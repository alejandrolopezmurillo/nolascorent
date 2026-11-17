<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-circle-plus text-emerald-600 me-2"></i> <span x-text="t('payments_create_title')">Registrar Nuevo Pago</span>
                </h2>
                <p class="text-muted small mb-0" x-text="currentLang === 'es' ? 'Registre el cobro del mes y todos los pagos que reciba: cheque, transferencia, efectivo… se van sumando.' : 'Record the month\'s charge and every payment you receive: check, transfer, cash… they add up.'">Registre el cobro del mes y todos los pagos que reciba: cheque, transferencia, efectivo… se van sumando.</p>
            </div>
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    @php
        $leasesData = $leases->mapWithKeys(function ($l) {
            return [$l->id => [
                'id' => $l->id,
                'monthly_rent' => (float) $l->monthly_rent,
                'due_day' => (int) ($l->due_day ?? 5),
                'late_fee_type' => $l->late_fee_type ?? 'daily',
                'late_fee_amount' => (float) ($l->late_fee_amount ?? 5.00),
                'grace_period_days' => (int) ($l->grace_period_days ?? 0),
                'late_fee_rules' => $l->late_fee_rules ?? [],
                'property_name' => $l->property->name ?? 'Inmueble',
                'tenant_name' => $l->tenant->full_name ?? 'Inquilino',
            ]];
        });

        $monthsList = [
            1 => 'Enero / January', 2 => 'Febrero / February', 3 => 'Marzo / March', 4 => 'Abril / April',
            5 => 'Mayo / May', 6 => 'Junio / June', 7 => 'Julio / July', 8 => 'Agosto / August',
            9 => 'Septiembre / September', 10 => 'Octubre / October', 11 => 'Noviembre / November', 12 => 'Diciembre / December'
        ];
        $installmentMethods = \App\Models\PaymentInstallment::METHODS;
        $oldInstallments = collect(old('installments', []))->filter(fn ($row) => is_array($row))->values();
    @endphp

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{
            leases: {{ Js::from($leasesData) }},
            selectedLeaseId: '{{ old('lease_id', $leases->first()?->id ?? '') }}',
            amount: '{{ old('amount', '') }}',
            dueDay: {{ old('due_day', 5) }},
            dueMonth: {{ old('due_month', now()->month) }},
            dueYear: {{ old('due_year', now()->year) }},
            dueDate: '{{ old('due_date', now()->format('Y-m-d')) }}',
            paymentDate: '{{ old('payment_date', '') }}',
            status: '{{ old('status', 'pending') }}',
            manualDateMode: false,
            installments: {{ Js::from($oldInstallments) }},
            today: '{{ now()->format('Y-m-d') }}',

            money(value) {
                return (Number(value) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            es() {
                return (typeof this.currentLang === 'string' ? this.currentLang : (localStorage.getItem('nolascorent_lang') || 'es')) !== 'en';
            },
            get receivedTotal() {
                return Math.round(this.installments.reduce((sum, row) => sum + (parseFloat(row.amount) || 0), 0) * 100) / 100;
            },
            get remaining() {
                return Math.round((this.totalPayable - this.receivedTotal) * 100) / 100;
            },
            addInstallment() {
                const suggested = this.remaining > 0 ? this.remaining.toFixed(2) : '';
                this.installments.push({ amount: suggested, paid_on: this.today, method: 'check', reference: '' });
                this.syncPaymentDate();
            },
            removeInstallment(index) {
                this.installments.splice(index, 1);
                this.syncPaymentDate();
            },
            syncPaymentDate() {
                const dates = this.installments.map(row => row.paid_on).filter(Boolean).sort();
                this.paymentDate = dates.length ? dates[dates.length - 1] : '';
                this.calculateLateFee();
            },
            lateFeeCalculated: 0,
            totalPayable: 0,
            lateFeeMessage: '',

            init() {
                if (this.selectedLeaseId && this.leases[this.selectedLeaseId]) {
                    this.onLeaseChange();
                } else {
                    this.updateDueDate();
                }
            },

            onLeaseChange() {
                const lease = this.leases[this.selectedLeaseId];
                if (!lease) return;
                if (!this.amount || parseFloat(this.amount) <= 0) {
                    this.amount = lease.monthly_rent;
                }
                if (!this.manualDateMode) {
                    this.dueDay = lease.due_day || 5;
                    this.updateDueDate();
                } else {
                    this.calculateLateFee();
                }
            },

            setDueDay(day) {
                this.dueDay = day;
                this.updateDueDate();
            },

            updateDueDate() {
                let day = parseInt(this.dueDay) || 5;
                if (day < 1) day = 1;
                if (day > 31) day = 31;
                this.dueDay = day;

                const month = parseInt(this.dueMonth) || (new Date().getMonth() + 1);
                const year = parseInt(this.dueYear) || new Date().getFullYear();
                const daysInMonth = new Date(year, month, 0).getDate();
                const mStr = String(month).padStart(2, '0');
                const dStr = String(Math.min(day, daysInMonth)).padStart(2, '0');
                this.dueDate = `${year}-${mStr}-${dStr}`;
                this.calculateLateFee();
            },

            calculateLateFee() {
                const lease = this.leases[this.selectedLeaseId];
                const rent = parseFloat(this.amount) || 0;
                if (!lease) {
                    this.lateFeeCalculated = 0;
                    this.totalPayable = rent;
                    this.lateFeeMessage = this.es() ? 'Sin contrato seleccionado.' : 'No lease selected.';
                    return;
                }

                const today = new Date();
                today.setHours(0,0,0,0);

                let effectiveEvalDate = today;
                if (this.paymentDate) {
                    const parts = this.paymentDate.split('-');
                    if (parts.length === 3) {
                        effectiveEvalDate = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
                        effectiveEvalDate.setHours(0,0,0,0);
                    }
                }

                if (!this.dueDate) {
                    this.lateFeeCalculated = 0;
                    this.totalPayable = rent;
                    return;
                }

                const dParts = this.dueDate.split('-');
                if (dParts.length !== 3) return;
                const dueObj = new Date(parseInt(dParts[0]), parseInt(dParts[1]) - 1, parseInt(dParts[2]));
                dueObj.setHours(0,0,0,0);

                const diffTime = effectiveEvalDate.getTime() - dueObj.getTime();
                const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

                const rules = (lease.late_fee_rules && lease.late_fee_rules.length > 0)
                    ? lease.late_fee_rules
                    : [{
                        type: lease.late_fee_type,
                        amount: lease.late_fee_amount,
                        grace_period_days: lease.grace_period_days
                    }];

                let totalFee = 0;
                let activeRulesCount = 0;

                for (const rule of rules) {
                    const ruleType = rule.type || 'none';
                    const ruleAmount = parseFloat(rule.amount) || 0;
                    const grace = parseInt(rule.grace_period_days) || 0;

                    if (ruleType === 'none' || ruleAmount <= 0) {
                        continue;
                    }

                    activeRulesCount++;
                    const effectiveDueObj = new Date(dueObj.getTime());
                    effectiveDueObj.setDate(effectiveDueObj.getDate() + grace);

                    if (grace === 0) {
                        if (effectiveEvalDate.getTime() >= dueObj.getTime()) {
                            if (ruleType === 'fixed') {
                                totalFee += ruleAmount;
                            } else if (ruleType === 'percentage') {
                                totalFee += Math.round(rent * (ruleAmount / 100) * 100) / 100;
                            } else if (ruleType === 'daily') {
                                const daysLate = Math.max(1, diffDays + 1);
                                totalFee += daysLate * ruleAmount;
                            }
                        }
                    } else {
                        if (effectiveEvalDate.getTime() > effectiveDueObj.getTime()) {
                            if (ruleType === 'fixed') {
                                totalFee += ruleAmount;
                            } else if (ruleType === 'percentage') {
                                totalFee += Math.round(rent * (ruleAmount / 100) * 100) / 100;
                            } else if (ruleType === 'daily') {
                                const postGraceDiffTime = effectiveEvalDate.getTime() - effectiveDueObj.getTime();
                                const postGraceDays = Math.floor(postGraceDiffTime / (1000 * 60 * 60 * 24));
                                if (postGraceDays > 0) {
                                    totalFee += postGraceDays * ruleAmount;
                                }
                            }
                        }
                    }
                }

                this.lateFeeCalculated = Math.round(totalFee * 100) / 100;
                this.totalPayable = Math.round((rent + this.lateFeeCalculated) * 100) / 100;

                if (activeRulesCount === 0) {
                    this.lateFeeMessage = this.es() ? 'Sin cláusula de recargo por mora aplicable.' : 'No late fee rule applies.';
                } else if (this.lateFeeCalculated > 0) {
                    if (this.status === 'pending') {
                        this.status = 'overdue';
                    }
                    this.lateFeeMessage = this.es()
                        ? `Mora contractual aplicada (${rules.length > 1 ? rules.length + ' reglas' : 'regla activa'}): +$${this.lateFeeCalculated.toFixed(2)} USD.`
                        : `Late fee applied (${rules.length > 1 ? rules.length + ' rules' : 'active rule'}): +$${this.lateFeeCalculated.toFixed(2)} USD.`;
                } else {
                    this.lateFeeMessage = this.es() ? 'Al día o dentro del periodo de gracia.' : 'On time or within the grace period.';
                }
            }
         }">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('payments.store') }}">
                @csrf

                <div class="row g-4">
                    <!-- Lease Selection -->
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Contrato de arrendamiento' : 'Lease'">Contrato de arrendamiento</span> <span class="text-danger">*</span></label>
                        <select name="lease_id" x-model="selectedLeaseId" @change="onLeaseChange()" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
                            <option value="" x-text="currentLang === 'es' ? 'Selecciona el contrato…' : 'Select the lease…'">Selecciona el contrato…</option>
                            @foreach($leases as $l)
                                <option value="{{ $l->id }}">
                                    #{{ $l->id }} — {{ $l->property->name ?? 'Inmueble' }}{{ $l->unit_number ? ' ('.$l->unit_number.')' : '' }} — {{ $l->tenant->full_name ?? 'Inquilino' }} — ${{ number_format($l->monthly_rent, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('lease_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Monthly Due Day & Target Period Section -->
                    <div class="col-12">
                        <div class="p-3.5 rounded-3 bg-light border">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <label class="form-label fw-bold small text-dark mb-0 d-flex align-items-center gap-1.5">
                                    <i class="fa-solid fa-calendar-day text-indigo-600"></i>
                                    <span x-text="currentLang === 'es' ? 'Mes y día de vencimiento' : 'Due month and day'">Mes y día de vencimiento</span>
                                </label>
                                <button type="button" class="btn btn-link btn-sm p-0 text-indigo-600 text-decoration-none fw-semibold"
                                        @click="manualDateMode = !manualDateMode; if (!manualDateMode) { updateDueDate(); }">
                                    <span x-show="!manualDateMode"><i class="fa-solid fa-pen-to-square me-1"></i><span x-text="currentLang === 'es' ? 'Ingresar fecha exacta' : 'Enter exact date'">Ingresar fecha exacta</span></span>
                                    <span x-show="manualDateMode"><i class="fa-solid fa-rotate me-1"></i><span x-text="currentLang === 'es' ? 'Usar día del mes' : 'Use day of month'">Usar día del mes</span></span>
                                </button>
                            </div>

                            <!-- Automatic Day of Month Picker -->
                            <div x-show="!manualDateMode">
                                <div class="row g-2 align-items-center">
                                    <div class="col-sm-4">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white small fw-bold" x-text="currentLang === 'es' ? 'Día del mes' : 'Day of month'">Día del mes</span>
                                            <input type="number" name="due_day" x-model.number="dueDay" @input="updateDueDate()"
                                                   min="1" max="31" class="form-control text-center fw-bold text-dark" placeholder="5">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <select name="due_month" x-model.number="dueMonth" @change="updateDueDate()" class="form-select">
                                            @foreach($monthsList as $num => $name)
                                                <option value="{{ $num }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-4">
                                        <select name="due_year" x-model.number="dueYear" @change="updateDueDate()" class="form-select">
                                            @for($y = now()->year - 1; $y <= now()->year + 2; $y++)
                                                <option value="{{ $y }}">{{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>

                                <!-- Quick Day Buttons -->
                                <div class="d-flex align-items-center gap-1.5 mt-2 flex-wrap">
                                    <span class="text-muted small me-1" x-text="currentLang === 'es' ? 'Días comunes:' : 'Common days:'">Días comunes:</span>
                                    @foreach([5, 1, 10, 15, 28] as $commonDay)
                                        <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2" :class="dueDay == {{ $commonDay }} ? 'active btn-primary text-white' : ''" @click="setDueDay({{ $commonDay }})" x-text="(currentLang === 'es' ? 'Día ' : 'Day ') + {{ $commonDay }}">Día {{ $commonDay }}</button>
                                    @endforeach
                                </div>

                                <div class="mt-2 text-dark small d-flex align-items-center gap-2">
                                    <span class="badge bg-indigo-50 text-indigo-700 border border-indigo-200 px-2 py-1">
                                        <i class="fa-regular fa-calendar-check me-1"></i> <span x-text="currentLang === 'es' ? 'Vence:' : 'Due:'">Vence:</span> <strong x-text="dueDate ? dueDate.split('-')[1] + '/' + dueDate.split('-')[2] + '/' + dueDate.split('-')[0] : ''"></strong>
                                    </span>
                                </div>
                                <input type="hidden" name="due_date" :value="dueDate">
                            </div>

                            <!-- Manual Date Picker Mode -->
                            <div x-show="manualDateMode" style="display: none;">
                                <div class="row g-2 align-items-center">
                                    <div class="col-12">
                                        <input type="date" name="due_date" x-model="dueDate" @change="calculateLateFee()"
                                               class="form-control rounded-3 @error('due_date') is-invalid @enderror">
                                    </div>
                                </div>
                                <small class="text-muted mt-1 d-block" x-text="currentLang === 'es' ? 'Fecha exacta de vencimiento.' : 'Exact due date.'">Fecha exacta de vencimiento.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Renta del mes ($ USD)' : 'Monthly rent ($ USD)'">Renta del mes ($ USD)</span> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" min="0" name="amount" x-model="amount" @input="calculateLateFee()"
                                   class="form-control rounded-end-3 @error('amount') is-invalid @enderror" placeholder="0.00" required>
                        </div>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Status (only when no payments are listed below) -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Estado' : 'Status'">Estado</span> <span class="text-danger">*</span></label>
                        <template x-if="installments.length === 0">
                            <select name="status" x-model="status" class="form-select rounded-3">
                                <option value="pending" x-text="currentLang === 'es' ? 'Pendiente' : 'Pending'">Pendiente</option>
                                <option value="paid" x-text="currentLang === 'es' ? 'Pagado completo (hoy)' : 'Paid in full (today)'">Pagado completo (hoy)</option>
                                <option value="overdue" x-text="currentLang === 'es' ? 'Vencido en mora' : 'Overdue'">Vencido en mora</option>
                            </select>
                        </template>
                        <template x-if="installments.length > 0">
                            <div>
                                <input type="hidden" name="status" value="partial">
                                <div class="form-control rounded-3 bg-light fw-semibold"
                                     x-text="remaining <= 0 ? (currentLang === 'es' ? 'Pagado' : 'Paid') : (currentLang === 'es' ? 'Abono parcial' : 'Partial payment')"></div>
                            </div>
                        </template>
                        <small class="text-muted" x-text="currentLang === 'es' ? 'Con pagos en la lista, el estado se calcula solo.' : 'With payments listed, the status is worked out for you.'">Con pagos en la lista, el estado se calcula solo.</small>
                    </div>

                    <!-- Payments received: as many as needed -->
                    <div class="col-12">
                        <div class="nr-installments">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <div>
                                    <div class="fw-bold text-dark"><i class="fa-solid fa-coins text-emerald-600 me-1"></i> <span x-text="currentLang === 'es' ? 'Pagos recibidos' : 'Payments received'">Pagos recibidos</span></div>
                                    <div class="small text-muted" x-text="currentLang === 'es' ? 'Agregue cada pago por separado (cheque, transferencia, efectivo…). Se suman a la renta del mes.' : 'Add each payment separately (check, transfer, cash…). They add up toward the month\'s rent.'">Agregue cada pago por separado (cheque, transferencia, efectivo…). Se suman a la renta del mes.</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-success rounded-pill px-3" @click="addInstallment()">
                                    <i class="fa-solid fa-plus me-1"></i><span x-text="currentLang === 'es' ? 'Agregar pago' : 'Add payment'">Agregar pago</span>
                                </button>
                            </div>

                            <template x-for="(row, index) in installments" :key="index">
                                <div class="nr-installment-row">
                                    <div class="nr-installment-field">
                                        <label class="form-label small text-muted mb-1" x-text="currentLang === 'es' ? 'Monto' : 'Amount'">Monto</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">$</span>
                                            <input type="number" step="0.01" min="0.01" class="form-control" :name="`installments[${index}][amount]`" x-model="row.amount" required>
                                        </div>
                                    </div>
                                    <div class="nr-installment-field">
                                        <label class="form-label small text-muted mb-1" x-text="currentLang === 'es' ? 'Fecha' : 'Date'">Fecha</label>
                                        <input type="date" class="form-control form-control-sm" :name="`installments[${index}][paid_on]`" x-model="row.paid_on" @change="syncPaymentDate()">
                                    </div>
                                    <div class="nr-installment-field">
                                        <label class="form-label small text-muted mb-1" x-text="currentLang === 'es' ? 'Método' : 'Method'">Método</label>
                                        <select class="form-select form-select-sm" :name="`installments[${index}][method]`" x-model="row.method">
                                            @foreach($installmentMethods as $methodKey => $methodLabels)
                                                <option value="{{ $methodKey }}" x-text="currentLang === 'es' ? '{{ $methodLabels['es'] }}' : '{{ $methodLabels['en'] }}'">{{ $methodLabels['es'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="nr-installment-field is-wide">
                                        <label class="form-label small text-muted mb-1" x-text="currentLang === 'es' ? 'Referencia (n.º de cheque, confirmación…)' : 'Reference (check #, confirmation…)'">Referencia</label>
                                        <input type="text" maxlength="255" class="form-control form-control-sm" :name="`installments[${index}][reference]`" x-model="row.reference">
                                    </div>
                                    <button type="button" class="nr-icon-btn is-danger align-self-end" @click="removeInstallment(index)" :aria-label="currentLang === 'es' ? 'Quitar pago' : 'Remove payment'"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                                </div>
                            </template>

                            <div class="small text-muted py-2" x-show="installments.length === 0" x-text="currentLang === 'es' ? 'Aún no hay pagos. Si el inquilino todavía no ha pagado, deje esta lista vacía.' : 'No payments yet. If the tenant has not paid, leave this list empty.'"></div>
                            @error('installments.*')<div class="text-danger small">{{ $message }}</div>@enderror

                            <div class="nr-installments-total" x-show="installments.length > 0">
                                <span><span x-text="currentLang === 'es' ? 'Recibido' : 'Received'">Recibido</span>: <strong>$<span x-text="money(receivedTotal)"></span></strong></span>
                                <span><span x-text="currentLang === 'es' ? 'Total del mes' : 'Month total'">Total del mes</span>: <strong>$<span x-text="money(totalPayable)"></span></strong></span>
                                <span :class="remaining > 0 ? 'text-danger' : 'text-success'">
                                    <span x-text="remaining > 0 ? (currentLang === 'es' ? 'Falta' : 'Still owed') : (currentLang === 'es' ? 'Saldo' : 'Balance')"></span>:
                                    <strong>$<span x-text="money(Math.max(remaining, 0))"></span></strong>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Live Calculation Card: Rent + Late Fee Breakdown -->
                    <div class="col-12" x-show="selectedLeaseId">
                        <div class="p-3 rounded-3 border" style="background: #f8f9fc;" :style="lateFeeCalculated > 0 ? 'border-left: 3px solid var(--nr-warn) !important' : ''">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 pb-2 border-bottom">
                                <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-1.5">
                                    <i class="fa-solid fa-calculator text-primary"></i>
                                    <span x-text="currentLang === 'es' ? 'Total a pagar' : 'Total due'">Total a pagar</span>
                                </h6>
                                <span class="nr-chip" :class="lateFeeCalculated > 0 ? 'is-warn' : 'is-ok'"
                                      x-text="lateFeeCalculated > 0 ? (currentLang === 'es' ? 'Incluye mora' : 'Includes late fee') : (currentLang === 'es' ? 'Sin mora' : 'No late fee')"></span>
                            </div>

                            <div class="row g-2 small">
                                <div class="col-sm-4">
                                    <div class="text-muted" x-text="currentLang === 'es' ? 'Renta' : 'Rent'">Renta</div>
                                    <div class="fw-bold fs-6 text-dark">$<span x-text="money(amount)"></span></div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="text-muted" x-text="currentLang === 'es' ? 'Recargo por mora' : 'Late fee'">Recargo por mora</div>
                                    <div class="fw-bold fs-6" :class="lateFeeCalculated > 0 ? 'text-danger' : 'text-muted'">
                                        +$<span x-text="money(lateFeeCalculated)"></span>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="text-muted" x-text="currentLang === 'es' ? 'Total del mes' : 'Month total'">Total del mes</div>
                                    <div class="fw-bold fs-6 text-emerald-700">$<span x-text="money(totalPayable)"></span></div>
                                </div>
                            </div>

                            <div class="mt-2 pt-2 border-top small" :class="lateFeeCalculated > 0 ? 'text-amber-900 fw-semibold' : 'text-muted'">
                                <i class="fa-solid fa-circle-info me-1" :class="lateFeeCalculated > 0 ? 'text-amber-600' : 'text-primary'"></i>
                                <span x-text="lateFeeMessage"></span>
                            </div>
                        </div>
                        <input type="hidden" name="late_fee_applied" :value="lateFeeCalculated">
                    </div>

                    <!-- Notes -->
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Notas' : 'Notes'">Notas</label>
                        <textarea name="notes" rows="2" class="form-control rounded-3" :placeholder="currentLang === 'es' ? 'Condiciones especiales u observaciones…' : 'Special terms or remarks…'">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('payments.index') }}" class="btn btn-light border px-4 rounded-3" x-text="currentLang === 'es' ? 'Cancelar' : 'Cancel'">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1"></i> <span x-text="currentLang === 'es' ? 'Guardar' : 'Save'">Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
