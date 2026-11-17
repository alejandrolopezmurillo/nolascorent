<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-circle-plus text-emerald-600 me-2"></i> <span x-text="currentLang === 'es' ? 'Registrar pago' : 'Record payment'">Registrar pago</span>
                </h2>
                <p class="text-muted small mb-0" x-text="currentLang === 'es' ? 'Anote el pago que recibió del cliente. Se suma al mes que vence.' : 'Enter the payment you received. It adds up toward that month.'">Anote el pago que recibió del cliente. Se suma al mes que vence.</p>
            </div>
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    @php
        $leasesData = $leases->mapWithKeys(fn ($l) => [$l->id => [
            'rent' => (float) $l->monthly_rent,
            'next_due' => $l->next_due_date?->format('Y-m-d') ?? now()->format('Y-m-d'),
            'charges' => ($openCharges[$l->id] ?? collect())->map(fn ($charge) => [
                'due' => $charge->due_date->format('Y-m-d'),
                'total' => $charge->totalAmount(),
                'received' => $charge->amountPaid(),
                'balance' => $charge->balanceDue(),
            ])->values(),
        ]]);
        $installmentMethods = \App\Models\PaymentInstallment::METHODS;
        $initialLeaseId = old('lease_id', $selectedLeaseId ?: ($leases->first()?->id ?? ''));
    @endphp

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8"
         x-data="{
            leases: {{ Js::from($leasesData) }},
            leaseId: '{{ $initialLeaseId }}',
            dueDate: '{{ old('due_date', '') }}',
            amount: '{{ old('installments.0.amount', '') }}',

            init() { if (! this.dueDate) { this.pickDueDate(); } else if (! this.amount) { this.fillAmount(); } },
            get lease() { return this.leases[this.leaseId] || null; },
            get charge() {
                if (! this.lease || ! this.dueDate) { return null; }
                const month = this.dueDate.slice(0, 7);
                return this.lease.charges.find(c => c.due.slice(0, 7) === month) || null;
            },
            get monthTotal() { return this.charge ? this.charge.total : (this.lease ? this.lease.rent : 0); },
            get alreadyPaid() { return this.charge ? this.charge.received : 0; },
            get balanceAfter() { return Math.round((this.monthTotal - this.alreadyPaid - (parseFloat(this.amount) || 0)) * 100) / 100; },
            money(value) { return (Number(value) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
            pickDueDate() {
                if (! this.lease) { return; }
                this.dueDate = this.lease.charges.length ? this.lease.charges[0].due : this.lease.next_due;
                this.fillAmount();
            },
            fillAmount() {
                const owed = Math.round((this.monthTotal - this.alreadyPaid) * 100) / 100;
                this.amount = owed > 0 ? owed.toFixed(2) : '';
            },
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
                <input type="hidden" name="amount" :value="lease ? lease.rent : 0">

                <div class="row g-4">
                    <div class="col-12">
                        <label for="lease_id" class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Contrato' : 'Lease'">Contrato</span> <span class="text-danger">*</span></label>
                        <select id="lease_id" name="lease_id" x-model="leaseId" @change="pickDueDate()" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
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
                        <label class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Renta del mes ($ USD)' : 'Monthly rent ($ USD)'">Renta del mes ($ USD)</label>
                        <div class="form-control rounded-3 bg-light fw-semibold">$<span x-text="money(monthTotal)"></span></div>
                        <div class="form-text" x-show="alreadyPaid > 0">
                            <span x-text="currentLang === 'es' ? 'Ya abonó' : 'Already paid'"></span> $<span x-text="money(alreadyPaid)"></span>
                        </div>
                        <div class="form-text" x-show="charge && charge.total > (lease ? lease.rent : 0)" x-text="currentLang === 'es' ? 'Incluye recargo por mora.' : 'Includes a late fee.'"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Estado' : 'Status'">Estado</label>
                        <div class="form-control rounded-3 bg-light fw-semibold" :class="balanceAfter > 0 ? 'text-warning' : 'text-success'"
                             x-text="balanceAfter > 0 ? (currentLang === 'es' ? 'Abono parcial — queda $' : 'Partial — still owed $') + money(balanceAfter) : (currentLang === 'es' ? 'Pagado' : 'Paid')"></div>
                    </div>

                    <div class="col-md-6">
                        <label for="due_date" class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Vencimiento (mes que paga)' : 'Due date (month being paid)'">Vencimiento (mes que paga)</span> <span class="text-danger">*</span></label>
                        <input id="due_date" type="date" name="due_date" x-model="dueDate" @change="fillAmount()" class="form-control rounded-3 @error('due_date') is-invalid @enderror" required>
                    </div>

                    <div class="col-md-6">
                        <label for="amount_paid" class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Monto pagado ($ USD)' : 'Amount paid ($ USD)'">Monto pagado ($ USD)</span> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input id="amount_paid" type="number" step="0.01" min="0.01" name="installments[0][amount]" x-model="amount" class="form-control rounded-end-3 @error('installments.0.amount') is-invalid @enderror" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="paid_on" class="form-label fw-bold small text-dark"><span x-text="currentLang === 'es' ? 'Fecha de pago' : 'Payment date'">Fecha de pago</span> <span class="text-danger">*</span></label>
                        <input id="paid_on" type="date" name="installments[0][paid_on]" value="{{ old('installments.0.paid_on', now()->format('Y-m-d')) }}" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-6">
                        <label for="method" class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Método de pago' : 'Payment method'">Método de pago</label>
                        <select id="method" name="installments[0][method]" class="form-select rounded-3">
                            @foreach($installmentMethods as $methodKey => $methodLabels)
                                <option value="{{ $methodKey }}" @selected(old('installments.0.method', 'zelle') === $methodKey) x-text="currentLang === 'es' ? '{{ $methodLabels['es'] }}' : '{{ $methodLabels['en'] }}'">{{ $methodLabels['es'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="reference" class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Referencia (n.º de cheque, confirmación…)' : 'Reference (check #, confirmation…)'">Referencia</label>
                        <input id="reference" type="text" name="installments[0][reference]" maxlength="255" value="{{ old('installments.0.reference') }}" class="form-control rounded-3">
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Notas' : 'Notes'">Notas</label>
                        <textarea id="notes" name="notes" rows="3" class="form-control rounded-3">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="small text-muted mt-3" x-text="currentLang === 'es' ? '¿Pagó parte en cheque y parte en efectivo? Registre cada pago por separado con el mismo vencimiento: se suman.' : 'Paid part by check and part in cash? Record each payment separately with the same due date: they add up.'"></div>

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
