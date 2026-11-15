<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-circle-plus text-emerald-600 me-2"></i> <span x-text="t('payments_create_title')">Registrar Nuevo Pago</span>
                </h2>
                <p class="text-muted small mb-0">Emitir o conciliar una cuota de arrendamiento con cálculo automático de mora según día del mes</p>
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
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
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
                    this.lateFeeMessage = 'Sin contrato seleccionado.';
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
                    this.lateFeeMessage = 'Sin cláusula de recargo por mora aplicable.';
                } else if (this.lateFeeCalculated > 0) {
                    if (this.status === 'pending') {
                        this.status = 'overdue';
                    }
                    this.lateFeeMessage = `Mora contractual aplicada (${rules.length > 1 ? rules.length + ' reglas' : 'regla activa'}): +$${this.lateFeeCalculated.toFixed(2)} USD (vencimiento alcanzado).`;
                } else {
                    this.lateFeeMessage = 'Al día o dentro del periodo de tolerancia de gracia.';
                }
            }
         }">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('payments.store') }}">
                @csrf

                <div class="row g-4">
                    <!-- Lease Selection -->
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Contrato de Arrendamiento Asignado <span class="text-danger">*</span></label>
                        <select name="lease_id" x-model="selectedLeaseId" @change="onLeaseChange()" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
                            <option value="">Selecciona el contrato...</option>
                            @foreach($leases as $l)
                                <option value="{{ $l->id }}">
                                    Contrato #{{ $l->id }} — {{ $l->property->name ?? 'Inmueble' }} ({{ $l->tenant->full_name ?? 'Inquilino' }}) — ${{ number_format($l->monthly_rent, 2) }}/mes (Vence día {{ $l->due_day ?? 5 }})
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
                                    Día del Mes para Vencimiento de Pago
                                </label>
                                <button type="button" class="btn btn-link btn-sm p-0 text-indigo-600 text-decoration-none fw-semibold"
                                        @click="manualDateMode = !manualDateMode; if (!manualDateMode) { updateDueDate(); }">
                                    <span x-show="!manualDateMode"><i class="fa-solid fa-pen-to-square me-1"></i>Ingresar fecha específica</span>
                                    <span x-show="manualDateMode"><i class="fa-solid fa-rotate me-1"></i>Usar día del mes recurrente</span>
                                </button>
                            </div>

                            <!-- Automatic Day of Month Picker -->
                            <div x-show="!manualDateMode">
                                <div class="row g-2 align-items-center">
                                    <div class="col-sm-4">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white small fw-bold">Día del mes</span>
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
                                    <span class="text-muted small me-1">Días comunes:</span>
                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2" :class="dueDay == 5 ? 'active btn-primary text-white' : ''" @click="setDueDay(5)">Día 5 (Predeterminado)</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2" :class="dueDay == 1 ? 'active btn-primary text-white' : ''" @click="setDueDay(1)">Día 1</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2" :class="dueDay == 10 ? 'active btn-primary text-white' : ''" @click="setDueDay(10)">Día 10</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2" :class="dueDay == 15 ? 'active btn-primary text-white' : ''" @click="setDueDay(15)">Día 15</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2" :class="dueDay == 28 ? 'active btn-primary text-white' : ''" @click="setDueDay(28)">Día 28</button>
                                </div>

                                <div class="mt-2 text-dark small d-flex align-items-center gap-2">
                                    <span class="badge bg-indigo-50 text-indigo-700 border border-indigo-200 px-2 py-1">
                                        <i class="fa-regular fa-calendar-check me-1"></i> Fecha calculada: <strong x-text="dueDate"></strong>
                                    </span>
                                    <span class="text-muted small">Aplica mensualmente según el día especificado</span>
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
                                <small class="text-muted mt-1 d-block">Modo de fecha exacta activado manualmente.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Monto / Canon de Renta ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="amount" x-model="amount" @input="calculateLateFee()"
                                   class="form-control rounded-end-3 @error('amount') is-invalid @enderror" placeholder="125.00" required>
                        </div>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Estado del Pago <span class="text-danger">*</span></label>
                        <select name="status" x-model="status" class="form-select rounded-3">
                            <option value="pending">Pendiente (Pending)</option>
                            <option value="paid">Pagado / Acreditado (Paid)</option>
                            <option value="partial">Abono Parcial (Partial)</option>
                            <option value="overdue">Vencido en Mora (Overdue)</option>
                        </select>
                        <small class="text-muted">Se ajusta a "Vencido en Mora" si la mora automática resulta mayor a $0.</small>
                    </div>

                    <!-- Payment Date (Optional) -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Fecha Efectiva de Pago (Opcional)</label>
                        <input type="date" name="payment_date" x-model="paymentDate" @change="calculateLateFee()" class="form-control rounded-3 @error('payment_date') is-invalid @enderror">
                        @error('payment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text small text-muted">Dejar vacío si aún no ha sido pagado (evalúa mora a la fecha de hoy).</div>
                    </div>

                    <!-- Payment Method -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Método de Pago</label>
                        <input name="method" value="{{ old('method') }}" placeholder="Transferencia ACH, Efectivo, Tarjeta, Zelle..." class="form-control rounded-3">
                    </div>

                    <!-- Live Calculation Card: Rent + Late Fee Breakdown -->
                    <div class="col-12" x-show="selectedLeaseId">
                        <div class="p-3 rounded-3 border" :class="lateFeeCalculated > 0 ? 'bg-amber-50/70 border-amber-200' : 'bg-slate-50 border-slate-200'">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2 pb-2 border-bottom">
                                <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-1.5">
                                    <i class="fa-solid fa-calculator" :class="lateFeeCalculated > 0 ? 'text-amber-600' : 'text-primary'"></i>
                                    Liquidación Automática de Renta y Mora
                                </h6>
                                <span class="badge" :class="lateFeeCalculated > 0 ? 'bg-danger text-white' : 'bg-success text-white'"
                                      x-text="lateFeeCalculated > 0 ? 'Mora Automática Activa' : 'Sin Recargos Pendientes'"></span>
                            </div>

                            <div class="row g-2 small">
                                <div class="col-sm-3">
                                    <div class="text-muted">Canon Base:</div>
                                    <div class="fw-bold fs-6 text-dark">$<span x-text="parseFloat(amount || 0).toFixed(2)"></span></div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="text-muted">Día de Cobro Mensual:</div>
                                    <div class="fw-bold fs-6 text-indigo-700">Día <span x-text="dueDay"></span> del mes</div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="text-muted">Recargo por Mora:</div>
                                    <div class="fw-bold fs-6" :class="lateFeeCalculated > 0 ? 'text-danger' : 'text-muted'">
                                        +$<span x-text="lateFeeCalculated.toFixed(2)"></span>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="text-muted">Total a Pagar / Liquidar:</div>
                                    <div class="fw-bold fs-6 text-emerald-700">$<span x-text="totalPayable.toFixed(2)"></span></div>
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
                        <label class="form-label fw-bold small text-dark">Notas / Referencia Bancaria</label>
                        <textarea name="notes" rows="2" class="form-control rounded-3" placeholder="Número de confirmación, comprobante o condiciones especiales...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('payments.index') }}" class="btn btn-light border px-4 rounded-3">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1"></i> Registrar Pago
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
