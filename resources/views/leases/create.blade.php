<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-circle-plus text-indigo-600 me-2"></i> <span x-text="t('leases_create_title')">Nuevo Contrato de Arrendamiento</span>
                </h2>
                <p class="text-muted small mb-0"><x-tr es="Vincular inmueble, arrendatario, términos financieros y política de mora" en="Link a property and tenant, set the rent terms and late fee policy" /></p>
            </div>
            <a href="{{ route('leases.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('leases.store') }}">
                @csrf

                <div class="row g-4">
                    <!-- Unit and Tenant Association -->
                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Inmueble / Propiedad" en="Property" /> <span class="text-danger">*</span></label>
                        <select name="property_id" class="form-select rounded-3 @error('property_id') is-invalid @enderror" required>
                            <option value="" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Select a property\u2026' : 'Selecciona un inmueble...'">Selecciona un inmueble...</option>
                            @foreach($properties as $p)
                                <option value="{{ $p->id }}" @selected(old('property_id', request('property_id')) == $p->id)>
                                    {{ $p->name }} — ${{ number_format($p->monthly_rent, 2) }}/mes ({{ ucfirst($p->property_type) }})
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Arrendatario" en="Tenant" /> <span class="text-danger">*</span></label>
                        <select name="tenant_id" class="form-select rounded-3 @error('tenant_id') is-invalid @enderror" required>
                            <option value="" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Select a tenant\u2026' : 'Selecciona un inquilino...'">Selecciona un inquilino...</option>
                            @foreach($tenants as $t)
                                <option value="{{ $t->id }}" @selected(old('tenant_id') == $t->id)>
                                    {{ $t->full_name }} ({{ $t->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('tenant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Unidad / Apto #" en="Unit / Apt #" /> <span class="text-muted fw-normal"><x-tr es="(Opcional)" en="(Optional)" /></span></label>
                        <input type="text" name="unit_number" value="{{ old('unit_number') }}" class="form-control rounded-3" placeholder="Ej. Apto 101, Suite B" :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'E.g. Apt 101, Suite B' : 'Ej. Apto 101, Suite B'">
                    </div>

                    <!-- Contract Term Dates -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Fecha de Inicio" en="Start date" /> <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" class="form-control rounded-3 @error('start_date') is-invalid @enderror" required>
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Fecha de Finalización" en="End date" /> <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" value="{{ old('end_date', now()->addYear()->format('Y-m-d')) }}" class="form-control rounded-3 @error('end_date') is-invalid @enderror" required>
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Financial Terms -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Renta Mensual ($ USD)" en="Monthly rent ($ USD)" /> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent') }}" class="form-control rounded-end-3" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Día de Cobro Mensual (1-31)" en="Monthly due day (1-31)" /> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-calendar-day"></i></span>
                            <input type="number" name="due_day" min="1" max="31" value="{{ old('due_day', 5) }}" class="form-control rounded-end-3" placeholder="5" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Depósito en Garantía ($ USD)" en="Security deposit ($ USD)" /></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="security_deposit" value="{{ old('security_deposit', 0) }}" class="form-control rounded-end-3" placeholder="0.00">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Estado del Contrato" en="Lease status" /> <span class="text-danger">*</span></label>
                        <select name="status" class="form-select rounded-3">
                            <option value="active" @selected(old('status', 'active') === 'active') x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Active' : 'Vigente (Active)'">Vigente (Active)</option>
                            <option value="draft" @selected(old('status') === 'draft') x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Draft' : 'Borrador (Draft)'">Borrador (Draft)</option>
                            <option value="expired" @selected(old('status') === 'expired') x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Expired' : 'Vencido (Expired)'">Vencido (Expired)</option>
                            <option value="terminated" @selected(old('status') === 'terminated') x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Terminated' : 'Finalizado (Terminated)'">Finalizado (Terminated)</option>
                        </select>
                    </div>

                    <!-- Late Fee Policy Section (Multi-Rule) -->
                    @php
                        $defaultRules = old('late_fee_rules', [
                            [
                                'type' => old('late_fee_type', 'daily'),
                                'amount' => old('late_fee_amount', 5),
                                'grace_period_days' => old('grace_period_days', 0),
                            ]
                        ]);
                    @endphp
                    <div class="col-12" x-data="{
                        rules: {{ Js::from($defaultRules) }},
                        addRule() {
                            this.rules.push({
                                type: 'daily',
                                amount: 5,
                                grace_period_days: 0
                            });
                        },
                        removeRule(index) {
                            if (this.rules.length > 1) {
                                this.rules.splice(index, 1);
                            }
                        }
                    }">
                        <div class="p-3.5 rounded-3 bg-light border">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-clock-rotate-left text-amber-600"></i>
                                    <x-tr es="Política de Recargos por Mora Contractual" en="Late fee policy" />
                                </h6>
                                <button type="button" @click="addRule()" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-2xs">
                                    <i class="fa-solid fa-plus text-primary"></i>
                                    <span><x-tr es="Agregar Regla de Mora" en="Add late fee rule" /></span>
                                </button>
                            </div>
                            <p class="text-muted small mb-3"><x-tr es="Estipula una o más reglas acumulativas para calcular los recargos por mora (tipo de recargo, valor y días de gracia)." en="Set one or more rules that add up to the late fee (fee type, amount and grace days)." /></p>

                            <!-- Hidden fallbacks for legacy sync -->
                            <input type="hidden" name="late_fee_type" :value="rules[0]?.type || 'none'">
                            <input type="hidden" name="late_fee_amount" :value="rules[0]?.amount || 0">
                            <input type="hidden" name="grace_period_days" :value="rules[0]?.grace_period_days || 0">

                            <div class="d-flex flex-column gap-3">
                                <template x-for="(rule, index) in rules" :key="index">
                                    <div class="bg-white p-3 rounded-3 border shadow-2xs position-relative">
                                        <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                            <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1 small fw-semibold" x-text="'Regla #' + (index + 1)"></span>
                                            <template x-if="rules.length > 1">
                                                <button type="button" @click="removeRule(index)" class="btn btn-sm btn-outline-danger border-0 rounded-pill px-2 py-0.5 small d-inline-flex align-items-center gap-1" title="Eliminar regla" :title="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Remove rule' : 'Eliminar regla'">
                                                    <i class="fa-solid fa-trash-can"></i> <span style="font-size: 0.72rem;"><x-tr es="Quitar" en="Remove" /></span>
                                                </button>
                                            </template>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label small fw-bold text-dark"><x-tr es="Tipo de Recargo" en="Fee type" /></label>
                                                <select :name="'late_fee_rules[' + index + '][type]'" x-model="rule.type" class="form-select form-select-sm rounded-3">
                                                    <option value="daily" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Daily fee ($/day after grace)' : 'Recargo Diario ($/d\u00eda tras gracia)'">Recargo Diario ($/día tras gracia)</option>
                                                    <option value="fixed" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Fixed amount ($)' : 'Monto Fijo ($)'">Monto Fijo ($)</option>
                                                    <option value="percentage" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Percentage (%)' : 'Porcentaje (%)'">Porcentaje (%)</option>
                                                    <option value="none" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'None' : 'Ninguno'">Ninguno</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label small fw-bold text-dark"><x-tr es="Valor del Recargo ($ o %)" en="Fee amount ($ or %)" /></label>
                                                <input type="number" step="0.01" min="0" :name="'late_fee_rules[' + index + '][amount]'" x-model="rule.amount" :disabled="rule.type === 'none'" class="form-control form-control-sm rounded-3" placeholder="Ej: 5 o 50">
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label small fw-bold text-dark"><x-tr es="Días de Gracia" en="Grace days" /></label>
                                                <input type="number" min="0" :name="'late_fee_rules[' + index + '][grace_period_days]'" x-model="rule.grace_period_days" class="form-control form-control-sm rounded-3" placeholder="0" required>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-3">
                                <div class="small text-muted bg-white p-2.5 rounded-2 border">
                                    <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                    <strong><x-tr es="Múltiples reglas:" en="Multiple rules:" /></strong> <x-tr es="Puedes configurar 1 o más reglas (ej. fija tras 3 días de gracia y diaria tras 5 días). Se liquidarán y acumularán de forma transparente en cada cobro." en="You can set one or more rules (e.g. fixed after 3 grace days and daily after 5 days). They add up on each charge." />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('leases.index') }}" class="btn btn-light border px-4 rounded-3"><x-tr es="Cancelar" en="Cancel" /></a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1"></i> <x-tr es="Crear Contrato" en="Create lease" />
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
