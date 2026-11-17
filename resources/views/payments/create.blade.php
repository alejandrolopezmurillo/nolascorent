<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-circle-plus text-emerald-600 me-2"></i> <span x-text="currentLang === 'es' ? 'Registrar pago' : 'Record payment'">Registrar pago</span>
                </h2>
                <p class="text-muted small mb-0" x-text="currentLang === 'es' ? 'Elija el cliente y el mes que paga, y anote lo que recibió.' : 'Choose the client and the month being paid, then enter what you received.'">Elija el cliente y el mes que paga, y anote lo que recibió.</p>
            </div>
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    @php
        $leasesData = $leases->mapWithKeys(fn ($l) => [$l->id => [
            'id' => $l->id,
            'rent' => (float) $l->monthly_rent,
            'due_day' => (int) ($l->due_day ?? 5),
            'charges' => ($openCharges[$l->id] ?? collect())->map(fn ($charge) => [
                'id' => $charge->id,
                'month' => $charge->due_date->format('m/Y'),
                'due' => $charge->due_date->format('m/d/Y'),
                'total' => $charge->totalAmount(),
                'received' => $charge->amountPaid(),
                'balance' => $charge->balanceDue(),
                'status' => $charge->status,
            ])->values(),
        ]]);
        $installmentMethods = \App\Models\PaymentInstallment::METHODS;
        $oldInstallments = collect(old('installments', []))->filter(fn ($row) => is_array($row))->values();
        $initialLeaseId = old('lease_id', $selectedLeaseId ?: ($leases->first()?->id ?? ''));
        $monthsList = [
            1 => ['Enero', 'January'], 2 => ['Febrero', 'February'], 3 => ['Marzo', 'March'], 4 => ['Abril', 'April'],
            5 => ['Mayo', 'May'], 6 => ['Junio', 'June'], 7 => ['Julio', 'July'], 8 => ['Agosto', 'August'],
            9 => ['Septiembre', 'September'], 10 => ['Octubre', 'October'], 11 => ['Noviembre', 'November'], 12 => ['Diciembre', 'December'],
        ];
    @endphp

    <div class="py-6 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{
            leases: {{ Js::from($leasesData) }},
            leaseId: '{{ $initialLeaseId }}',
            chargeId: '{{ old('payment_id', '') }}',
            otherMonth: {{ old('payment_id') === null && old('due_month') ? 'true' : 'false' }},
            dueMonth: {{ (int) old('due_month', now()->month) }},
            dueYear: {{ (int) old('due_year', now()->year) }},
            installments: {{ Js::from($oldInstallments) }},
            today: '{{ now()->format('Y-m-d') }}',

            init() {
                this.pickDefaultCharge(false);
                if (this.installments.length === 0) { this.addInstallment(); }
            },
            get lease() { return this.leases[this.leaseId] || null; },
            get charges() { return this.lease ? this.lease.charges : []; },
            get charge() { return this.charges.find(c => String(c.id) === String(this.chargeId)) || null; },
            get owed() { return this.charge ? this.charge.balance : (this.lease ? this.lease.rent : 0); },
            get receivedTotal() { return Math.round(this.installments.reduce((sum, row) => sum + (parseFloat(row.amount) || 0), 0) * 100) / 100; },
            get remaining() { return Math.round((this.owed - this.receivedTotal) * 100) / 100; },
            money(value) { return (Number(value) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
            pickDefaultCharge(resetAmounts = true) {
                if (this.otherMonth && ! resetAmounts) { return; }
                this.otherMonth = this.charges.length === 0;
                this.chargeId = this.charges.length ? String(this.charges[0].id) : '';
                if (resetAmounts && this.installments.length === 1) { this.installments[0].amount = this.owed > 0 ? this.owed.toFixed(2) : ''; }
            },
            chooseCharge(id) {
                this.otherMonth = false;
                this.chargeId = String(id);
                if (this.installments.length === 1) { this.installments[0].amount = this.owed > 0 ? this.owed.toFixed(2) : ''; }
            },
            chooseOtherMonth() {
                this.otherMonth = true;
                this.chargeId = '';
                if (this.installments.length === 1) { this.installments[0].amount = this.owed > 0 ? this.owed.toFixed(2) : ''; }
            },
            addInstallment() {
                const suggested = this.remaining > 0 ? this.remaining.toFixed(2) : '';
                this.installments.push({ amount: suggested, paid_on: this.today, method: 'check', reference: '' });
            },
            removeInstallment(index) { this.installments.splice(index, 1); },
         }">

        @if($errors->any())
            <div class="alert alert-danger rounded-3 small mb-4">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('payments.store') }}" class="d-flex flex-column gap-4">
            @csrf
            <input type="hidden" name="status" value="partial">
            <input type="hidden" name="amount" :value="lease ? lease.rent : 0">
            <input type="hidden" name="due_day" :value="lease ? lease.due_day : 5">
            <input type="hidden" name="payment_id" :value="otherMonth ? '' : chargeId">

            <!-- 1. Client -->
            <section class="nr-card p-4">
                <label for="lease_id" class="form-label fw-bold small text-dark">
                    <span class="nr-step">1</span> <span x-text="currentLang === 'es' ? 'Cliente' : 'Client'">Cliente</span> <span class="text-danger">*</span>
                </label>
                <select id="lease_id" name="lease_id" x-model="leaseId" @change="pickDefaultCharge()" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
                    @foreach($leases as $l)
                        <option value="{{ $l->id }}">
                            {{ $l->tenant->full_name ?? '—' }} — {{ $l->property->name ?? '—' }}{{ $l->unit_number ? ' ('.$l->unit_number.')' : '' }}
                        </option>
                    @endforeach
                </select>
                @if($leases->isEmpty())
                    <div class="small text-muted mt-2"><x-tr es="Primero cree un contrato para poder registrar pagos." en="Create a lease first to record payments." /></div>
                @endif
            </section>

            <!-- 2. Month being paid -->
            <section class="nr-card p-4" x-show="lease">
                <div class="form-label fw-bold small text-dark">
                    <span class="nr-step">2</span> <span x-text="currentLang === 'es' ? '¿Qué mes paga?' : 'Which month is being paid?'">¿Qué mes paga?</span>
                </div>

                <div class="d-flex flex-column gap-2">
                    <template x-for="item in charges" :key="item.id">
                        <label class="nr-charge-option" :class="{ 'is-selected': ! otherMonth && String(chargeId) === String(item.id) }">
                            <input type="radio" class="form-check-input mt-0" name="charge_choice" :checked="! otherMonth && String(chargeId) === String(item.id)" @change="chooseCharge(item.id)">
                            <span class="flex-grow-1">
                                <strong x-text="item.month"></strong>
                                <span class="text-muted small"> · <span x-text="currentLang === 'es' ? 'Vence' : 'Due'"></span> <span x-text="item.due"></span></span>
                                <span class="nr-charge-paid small text-muted" x-show="item.received > 0">
                                    <span x-text="currentLang === 'es' ? 'Ya abonó' : 'Already paid'"></span> $<span x-text="money(item.received)"></span>
                                    <span x-text="currentLang === 'es' ? 'de' : 'of'"></span> $<span x-text="money(item.total)"></span>
                                </span>
                            </span>
                            <span class="text-end">
                                <span class="d-block small text-muted" x-text="currentLang === 'es' ? 'Saldo' : 'Balance'"></span>
                                <strong class="text-danger">$<span x-text="money(item.balance)"></span></strong>
                            </span>
                        </label>
                    </template>

                    <label class="nr-charge-option" :class="{ 'is-selected': otherMonth }">
                        <input type="radio" class="form-check-input mt-0" name="charge_choice" :checked="otherMonth" @change="chooseOtherMonth()">
                        <span class="flex-grow-1">
                            <strong x-text="charges.length ? (currentLang === 'es' ? 'Otro mes' : 'Another month') : (currentLang === 'es' ? 'Mes a pagar' : 'Month to pay')">Otro mes</strong>
                            <span class="d-block small text-muted" x-text="currentLang === 'es' ? 'Si ese mes aún no tiene cobro, se crea con la renta del contrato.' : 'If that month has no charge yet, it is created with the lease rent.'"></span>
                        </span>
                    </label>

                    <div class="row g-2" x-show="otherMonth">
                        <div class="col-7">
                            <select name="due_month" x-model.number="dueMonth" class="form-select" :disabled="! otherMonth">
                                @foreach($monthsList as $num => [$monthEs, $monthEn])
                                    <option value="{{ $num }}" x-text="currentLang === 'es' ? '{{ $monthEs }}' : '{{ $monthEn }}'">{{ $monthEs }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-5">
                            <select name="due_year" x-model.number="dueYear" class="form-select" :disabled="! otherMonth">
                                @for($y = now()->year - 1; $y <= now()->year + 1; $y++)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 3. Payments received -->
            <section class="nr-card p-4" x-show="lease">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div class="form-label fw-bold small text-dark mb-0">
                        <span class="nr-step">3</span> <span x-text="currentLang === 'es' ? 'Pago recibido' : 'Payment received'">Pago recibido</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" @click="addInstallment()">
                        <i class="fa-solid fa-plus me-1"></i><span x-text="currentLang === 'es' ? 'Otro pago (cheque, efectivo…)' : 'Another payment (check, cash…)'">Otro pago</span>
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
                            <input type="date" class="form-control form-control-sm" :name="`installments[${index}][paid_on]`" x-model="row.paid_on">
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
                        <button type="button" class="nr-icon-btn is-danger align-self-end" x-show="installments.length > 1" @click="removeInstallment(index)" :aria-label="currentLang === 'es' ? 'Quitar pago' : 'Remove payment'"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                    </div>
                </template>

                <div class="nr-installments-total">
                    <span><span x-text="charge ? (currentLang === 'es' ? 'Saldo del mes' : 'Month balance') : (currentLang === 'es' ? 'Renta del mes' : 'Monthly rent')">Saldo del mes</span>: <strong>$<span x-text="money(owed)"></span></strong></span>
                    <span><span x-text="currentLang === 'es' ? 'Recibido' : 'Received'">Recibido</span>: <strong>$<span x-text="money(receivedTotal)"></span></strong></span>
                    <span :class="remaining > 0 ? 'text-danger' : 'text-success'">
                        <span x-text="remaining > 0 ? (currentLang === 'es' ? 'Queda debiendo' : 'Still owed') : (currentLang === 'es' ? 'Queda al día' : 'Paid up')"></span>:
                        <strong>$<span x-text="money(Math.max(remaining, 0))"></span></strong>
                    </span>
                </div>
                <div class="small text-muted mt-2" x-show="! charge" x-text="currentLang === 'es' ? 'Si corresponde mora, se calcula sola con las reglas del contrato.' : 'Any late fee is worked out from the lease rules.'"></div>
            </section>

            <!-- Notes -->
            <section class="nr-card p-4" x-show="lease">
                <label for="notes" class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Notas (opcional)' : 'Notes (optional)'">Notas (opcional)</label>
                <textarea id="notes" name="notes" rows="2" class="form-control rounded-3">{{ old('notes') }}</textarea>
            </section>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('payments.index') }}" class="btn btn-light border px-4 rounded-3" x-text="currentLang === 'es' ? 'Cancelar' : 'Cancel'">Cancelar</a>
                <button type="submit" class="btn btn-success px-4 rounded-3 shadow-sm" :disabled="! lease">
                    <i class="fa-solid fa-check me-1"></i> <span x-text="currentLang === 'es' ? 'Registrar pago' : 'Record payment'">Registrar pago</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
