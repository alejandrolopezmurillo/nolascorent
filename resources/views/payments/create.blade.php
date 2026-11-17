<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-circle-plus text-emerald-600 me-2"></i> <span x-text="currentLang === 'es' ? 'Registrar pago' : 'Record payment'">Registrar pago</span>
                </h2>
                <p class="text-muted small mb-0" x-text="currentLang === 'es' ? 'Elija el contrato y el mes que paga, y anote cada pago que recibió.' : 'Choose the lease and the month being paid, then enter each payment you received.'">Elija el contrato y el mes que paga, y anote cada pago que recibió.</p>
            </div>
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    @php
        $leasesData = $leases->mapWithKeys(function ($l) use ($openCharges) {
            $rules = collect($l->late_fee_rules ?: [[
                'type' => $l->late_fee_type ?? 'none',
                'amount' => $l->late_fee_amount,
                'grace_period_days' => $l->grace_period_days,
            ]])->map(fn ($rule) => [
                'type' => $rule['type'] ?? 'none',
                'amount' => (float) ($rule['amount'] ?? 0),
                'grace' => (int) ($rule['grace_period_days'] ?? 0),
            ])->filter(fn ($rule) => $rule['type'] !== 'none' && $rule['amount'] > 0)->values();

            return [$l->id => [
                'rent' => (float) $l->monthly_rent,
                'due_day' => (int) ($l->due_day ?: 5),
                'next_due' => $l->next_due_date?->format('Y-m-d') ?? now()->format('Y-m-d'),
                'rules' => $rules,
                'charges' => ($openCharges[$l->id] ?? collect())->map(fn ($charge) => [
                    'due' => $charge->due_date->format('Y-m-d'),
                    'amount' => (float) $charge->amount,
                    'fee' => (float) $charge->late_fee_applied,
                    'received' => $charge->amountPaid(),
                ])->values(),
            ]];
        });
        $installmentMethods = \App\Models\PaymentInstallment::METHODS;
        $oldInstallments = collect(old('installments', []))->filter(fn ($row) => is_array($row))->values();
        $initialLeaseId = old('lease_id', $selectedLeaseId ?: ($leases->first()?->id ?? ''));
        $oldDue = old('due_date') ? \Illuminate\Support\Carbon::parse(old('due_date')) : null;
        $monthsList = [
            1 => ['Enero', 'January'], 2 => ['Febrero', 'February'], 3 => ['Marzo', 'March'], 4 => ['Abril', 'April'],
            5 => ['Mayo', 'May'], 6 => ['Junio', 'June'], 7 => ['Julio', 'July'], 8 => ['Agosto', 'August'],
            9 => ['Septiembre', 'September'], 10 => ['Octubre', 'October'], 11 => ['Noviembre', 'November'], 12 => ['Diciembre', 'December'],
        ];
    @endphp

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{
            leases: {{ Js::from($leasesData) }},
            leaseId: '{{ $initialLeaseId }}',
            month: {{ $oldDue ? $oldDue->month : 0 }},
            year: {{ $oldDue ? $oldDue->year : 0 }},
            installments: {{ Js::from($oldInstallments) }},
            today: '{{ now()->format('Y-m-d') }}',

            init() {
                if (! this.month) { this.pickDefaultMonth(); }
                if (this.installments.length === 0) { this.installments.push(this.newRow(this.balance > 0 ? this.balance.toFixed(2) : '')); }
            },
            get lease() { return this.leases[this.leaseId] || null; },
            // The due date always comes from the lease: its due day, in the month being paid.
            get dueDate() {
                if (! this.lease || ! this.month || ! this.year) { return ''; }
                const last = new Date(this.year, this.month, 0).getDate();
                const day = Math.min(this.lease.due_day, last);
                return this.year + '-' + String(this.month).padStart(2, '0') + '-' + String(day).padStart(2, '0');
            },
            get dueLabel() { return this.dueDate ? this.dueDate.slice(5, 7) + '/' + this.dueDate.slice(8, 10) + '/' + this.dueDate.slice(0, 4) : ''; },
            get charge() { return this.lease ? (this.lease.charges.find(c => c.due.slice(0, 7) === this.dueDate.slice(0, 7)) || null) : null; },
            get rent() { return this.charge ? this.charge.amount : (this.lease ? this.lease.rent : 0); },
            get lastPaidOn() { return this.installments.map(r => r.paid_on).filter(Boolean).sort().pop() || this.today; },
            get fee() {
                const computed = this.lateFeeFor(this.lastPaidOn);
                return Math.max(computed, this.charge ? this.charge.fee : 0);
            },
            get total() { return Math.round((this.rent + this.fee) * 100) / 100; },
            get alreadyPaid() { return this.charge ? this.charge.received : 0; },
            get receivedNow() { return Math.round(this.installments.reduce((sum, r) => sum + (parseFloat(r.amount) || 0), 0) * 100) / 100; },
            get balance() { return Math.round((this.total - this.alreadyPaid - this.receivedNow) * 100) / 100; },
            get feeFrom() {
                if (! this.lease || ! this.lease.rules.length || ! this.dueDate) { return ''; }
                const grace = Math.min(...this.lease.rules.map(r => r.grace));
                const d = new Date(this.dueDate + 'T00:00:00');
                d.setDate(d.getDate() + (grace === 0 ? 0 : grace + 1));
                return String(d.getMonth() + 1).padStart(2, '0') + '/' + String(d.getDate()).padStart(2, '0') + '/' + d.getFullYear();
            },
            get feeRuleLabel() {
                if (! this.lease || ! this.lease.rules.length) { return ''; }
                return this.lease.rules.map(r => r.type === 'percentage' ? r.amount + '%' : '$' + this.money(r.amount) + (r.type === 'daily' ? (this.currentLang === 'en' ? '/day' : '/día') : '')).join(' + ');
            },
            // Same rules as the server (LateFeeService) so the total shown matches what is saved.
            lateFeeFor(paidOn) {
                if (! this.lease || ! this.dueDate) { return 0; }
                const due = new Date(this.dueDate + 'T00:00:00');
                const paid = new Date(paidOn + 'T00:00:00');
                let total = 0;
                for (const rule of this.lease.rules) {
                    const effective = new Date(due); effective.setDate(effective.getDate() + rule.grace);
                    const late = rule.grace === 0 ? paid >= effective : paid > effective;
                    if (! late) { continue; }
                    if (rule.type === 'fixed') { total += rule.amount; }
                    if (rule.type === 'percentage') { total += Math.round(this.rent * rule.amount) / 100; }
                    if (rule.type === 'daily') {
                        const days = Math.round((paid - effective) / 86400000) + (rule.grace === 0 ? 1 : 0);
                        if (days > 0) { total += days * rule.amount; }
                    }
                }
                return Math.round(total * 100) / 100;
            },
            money(value) { return (Number(value) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
            newRow(amount) { return { amount: amount, paid_on: this.today, method: 'zelle', reference: '' }; },
            pickDefaultMonth() {
                if (! this.lease) { return; }
                const due = this.lease.charges.length ? this.lease.charges[0].due : this.lease.next_due;
                this.year = parseInt(due.slice(0, 4), 10);
                this.month = parseInt(due.slice(5, 7), 10);
            },
            onLeaseChange() {
                this.pickDefaultMonth();
                this.installments = [this.newRow('')];
                this.$nextTick(() => { this.installments[0].amount = this.balance > 0 ? this.balance.toFixed(2) : ''; });
            },
            addInstallment() { this.installments.push(this.newRow(this.balance > 0 ? this.balance.toFixed(2) : '')); },
            removeInstallment(index) { this.installments.splice(index, 1); },
         }">

        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            @if($errors->any())
                <div class="alert alert-danger rounded-3 small mb-4">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('payments.store') }}">
                @csrf
                <input type="hidden" name="status" value="partial">
                <input type="hidden" name="amount" :value="rent">
                <input type="hidden" name="due_date" :value="dueDate">

                <div class="row g-4">
                    <div class="col-12">
                        <label for="lease_id" class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Contrato' : 'Lease'">Contrato</span> <span class="text-danger">*</span></label>
                        <select id="lease_id" name="lease_id" x-model="leaseId" @change="onLeaseChange()" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
                            @foreach($leases as $l)
                                <option value="{{ $l->id }}">
                                    #{{ $l->id }} — {{ $l->property->name ?? '—' }}{{ $l->unit_number ? ' '.$l->unit_number : '' }} ({{ $l->tenant->full_name ?? '—' }})
                                </option>
                            @endforeach
                        </select>
                        @if($leases->isEmpty())
                            <div class="small text-muted mt-2"><x-tr es="Primero cree un contrato para poder registrar pagos." en="Create a lease first to record payments." /></div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Mes que paga' : 'Month being paid'">Mes que paga</span> <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            <select x-model.number="month" class="form-select rounded-3" :aria-label="currentLang === 'es' ? 'Mes' : 'Month'">
                                @foreach($monthsList as $num => [$monthEs, $monthEn])
                                    <option value="{{ $num }}" x-text="currentLang === 'es' ? '{{ $monthEs }}' : '{{ $monthEn }}'">{{ $monthEs }}</option>
                                @endforeach
                            </select>
                            <select x-model.number="year" class="form-select rounded-3" style="max-width: 120px;" :aria-label="currentLang === 'es' ? 'Año' : 'Year'">
                                @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Vencimiento (según el contrato)' : 'Due date (from the lease)'">Vencimiento (según el contrato)</label>
                        <div class="form-control rounded-3 bg-light fw-semibold d-flex align-items-center justify-content-between">
                            <span x-text="dueLabel"></span>
                            <i class="fa-solid fa-lock text-muted" aria-hidden="true"></i>
                        </div>
                        <div class="form-text" x-show="lease">
                            <span x-text="currentLang === 'es' ? 'Fijo: día ' + (lease ? lease.due_day : '') + ' de cada mes.' : 'Fixed: day ' + (lease ? lease.due_day : '') + ' of each month.'"></span>
                            <span x-show="feeFrom" x-text="currentLang === 'es' ? ' Recargo de ' + feeRuleLabel + ' si paga desde el ' + feeFrom + '.' : ' Late fee of ' + feeRuleLabel + ' if paid on or after ' + feeFrom + '.'"></span>
                        </div>
                    </div>

                    <!-- Payments received: as many as needed, each with its own date -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <label class="form-label fw-bold small text-dark mb-0" x-text="currentLang === 'es' ? 'Pagos recibidos' : 'Payments received'">Pagos recibidos</label>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" @click="addInstallment()">
                                <i class="fa-solid fa-plus me-1"></i><span x-text="currentLang === 'es' ? 'Agregar otro pago' : 'Add another payment'">Agregar otro pago</span>
                            </button>
                        </div>

                        <template x-for="(row, index) in installments" :key="index">
                            <div class="nr-installment-row">
                                <div class="nr-installment-field">
                                    <label class="form-label small text-muted mb-1" x-text="currentLang === 'es' ? 'Monto ($ USD)' : 'Amount ($ USD)'">Monto ($ USD)</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">$</span>
                                        <input type="number" step="0.01" min="0.01" class="form-control" :name="`installments[${index}][amount]`" x-model="row.amount" required>
                                    </div>
                                </div>
                                <div class="nr-installment-field">
                                    <label class="form-label small text-muted mb-1" x-text="currentLang === 'es' ? 'Fecha de pago' : 'Payment date'">Fecha de pago</label>
                                    <input type="date" class="form-control form-control-sm" :name="`installments[${index}][paid_on]`" x-model="row.paid_on" required>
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
                    </div>

                    <!-- Summary for the month -->
                    <div class="col-12">
                        <div class="nr-pay-summary">
                            <div><span x-text="currentLang === 'es' ? 'Renta' : 'Rent'">Renta</span><strong>$<span x-text="money(rent)"></span></strong></div>
                            <div :class="fee > 0 ? 'is-fee' : ''"><span x-text="currentLang === 'es' ? 'Recargo por mora' : 'Late fee'">Recargo por mora</span><strong>+$<span x-text="money(fee)"></span></strong></div>
                            <div><span x-text="currentLang === 'es' ? 'Total del mes' : 'Month total'">Total del mes</span><strong>$<span x-text="money(total)"></span></strong></div>
                            <div x-show="alreadyPaid > 0"><span x-text="currentLang === 'es' ? 'Ya abonado' : 'Already paid'">Ya abonado</span><strong>−$<span x-text="money(alreadyPaid)"></span></strong></div>
                            <div><span x-text="currentLang === 'es' ? 'Este registro' : 'This entry'">Este registro</span><strong>−$<span x-text="money(receivedNow)"></span></strong></div>
                            <div class="is-result" :class="balance > 0 ? 'is-owed' : 'is-paid'">
                                <span x-text="balance > 0 ? (currentLang === 'es' ? 'Queda debiendo' : 'Still owed') : (currentLang === 'es' ? 'Pagado' : 'Paid')"></span>
                                <strong>$<span x-text="money(Math.max(balance, 0))"></span></strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Notas' : 'Notes'">Notas</label>
                        <textarea id="notes" name="notes" rows="2" class="form-control rounded-3">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('payments.index') }}" class="btn btn-light border px-4 rounded-3" x-text="currentLang === 'es' ? 'Cancelar' : 'Cancel'">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;" :disabled="! lease">
                        <i class="fa-solid fa-check me-1"></i> <span x-text="currentLang === 'es' ? 'Registrar pago' : 'Record payment'">Registrar pago</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
