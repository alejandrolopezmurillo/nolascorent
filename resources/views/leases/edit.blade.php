<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-pen text-indigo-600 me-2"></i> <span x-text="t('leases_edit_title')">Editar Contrato</span> #{{ $lease->id }}
                </h2>
                <p class="text-muted small mb-0">{{ $lease->property->name ?? 'Inmueble' }} · {{ $lease->tenant->full_name ?? 'Inquilino' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('leases.show', $lease) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <i class="fa-solid fa-eye me-1"></i> <span x-text="t('leases_show_title')">Ver Expediente</span>
                </a>
                <a href="{{ route('leases.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('leases.update', $lease) }}">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Unit and Tenant Association -->
                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark">Inmueble / Propiedad <span class="text-danger">*</span></label>
                        <select name="property_id" class="form-select rounded-3 @error('property_id') is-invalid @enderror" required>
                            @foreach($properties as $p)
                                <option value="{{ $p->id }}" @selected(old('property_id', $lease->property_id) == $p->id)>
                                    {{ $p->name }} — ${{ number_format($p->monthly_rent, 2) }}/mes ({{ ucfirst($p->property_type) }})
                                </option>
                            @endforeach
                        </select>
                        @error('property_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark">Arrendatario <span class="text-danger">*</span></label>
                        <select name="tenant_id" class="form-select rounded-3 @error('tenant_id') is-invalid @enderror" required>
                            @foreach($tenants as $t)
                                <option value="{{ $t->id }}" @selected(old('tenant_id', $lease->tenant_id) == $t->id)>
                                    {{ $t->full_name }} ({{ $t->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('tenant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Unidad / Apto # <span class="text-muted fw-normal">(Opcional)</span></label>
                        <input type="text" name="unit_number" value="{{ old('unit_number', $lease->unit_number) }}" class="form-control rounded-3" placeholder="Ej. Apto 101, Suite B">
                    </div>

                    <!-- Contract Term Dates -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Fecha de Inicio <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" value="{{ old('start_date', $lease->start_date->format('Y-m-d')) }}" class="form-control rounded-3 @error('start_date') is-invalid @enderror" required>
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small text-dark">Fecha de Finalización <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" value="{{ old('end_date', $lease->end_date->format('Y-m-d')) }}" class="form-control rounded-3 @error('end_date') is-invalid @enderror" required>
                        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Financial Terms -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Renta Mensual ($ USD) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent', $lease->monthly_rent) }}" class="form-control rounded-end-3" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Día de Cobro Mensual (1-31) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-calendar-day"></i></span>
                            <input type="number" name="due_day" min="1" max="31" value="{{ old('due_day', $lease->due_day ?? 5) }}" class="form-control rounded-end-3" placeholder="5" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Depósito en Garantía ($ USD)</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="security_deposit" value="{{ old('security_deposit', $lease->security_deposit) }}" class="form-control rounded-end-3">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark">Estado del Contrato <span class="text-danger">*</span></label>
                        <select name="status" class="form-select rounded-3">
                            <option value="active" @selected(old('status', $lease->status) === 'active')>Vigente (Active)</option>
                            <option value="draft" @selected(old('status', $lease->status) === 'draft')>Borrador (Draft)</option>
                            <option value="expired" @selected(old('status', $lease->status) === 'expired')>Vencido (Expired)</option>
                            <option value="terminated" @selected(old('status', $lease->status) === 'terminated')>Finalizado (Terminated)</option>
                        </select>
                    </div>

                    <!-- Late Fee Policy Section (Multi-Rule) -->
                    @php
                        $currentRules = old('late_fee_rules', ! empty($lease->late_fee_rules) ? $lease->late_fee_rules : [
                            [
                                'type' => $lease->late_fee_type ?? 'daily',
                                'amount' => $lease->late_fee_amount ?? 5,
                                'grace_period_days' => $lease->grace_period_days ?? 0,
                            ]
                        ]);
                    @endphp
                    <div class="col-12" x-data="{
                        rules: {{ Js::from($currentRules) }},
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
                                    Política de Recargos por Mora Contractual
                                </h6>
                                <button type="button" @click="addRule()" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-2xs">
                                    <i class="fa-solid fa-plus text-primary"></i>
                                    <span>Agregar Regla de Mora</span>
                                </button>
                            </div>
                            <p class="text-muted small mb-3">Estipula una o más reglas acumulativas para calcular los recargos por mora (tipo de recargo, valor y días de gracia).</p>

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
                                                <button type="button" @click="removeRule(index)" class="btn btn-sm btn-outline-danger border-0 rounded-pill px-2 py-0.5 small d-inline-flex align-items-center gap-1" title="Eliminar regla">
                                                    <i class="fa-solid fa-trash-can"></i> <span style="font-size: 0.72rem;">Quitar</span>
                                                </button>
                                            </template>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label small fw-bold text-dark">Tipo de Recargo</label>
                                                <select :name="'late_fee_rules[' + index + '][type]'" x-model="rule.type" class="form-select form-select-sm rounded-3">
                                                    <option value="daily">Recargo Diario ($/día tras gracia)</option>
                                                    <option value="fixed">Monto Fijo ($)</option>
                                                    <option value="percentage">Porcentaje (%)</option>
                                                    <option value="none">Ninguno</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label small fw-bold text-dark">Valor del Recargo ($ o %)</label>
                                                <input type="number" step="0.01" min="0" :name="'late_fee_rules[' + index + '][amount]'" x-model="rule.amount" :disabled="rule.type === 'none'" class="form-control form-control-sm rounded-3" placeholder="Ej: 5 o 50">
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label small fw-bold text-dark">Días de Gracia</label>
                                                <input type="number" min="0" :name="'late_fee_rules[' + index + '][grace_period_days]'" x-model="rule.grace_period_days" class="form-control form-control-sm rounded-3" placeholder="0" required>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-3">
                                <div class="small text-muted bg-white p-2.5 rounded-2 border">
                                    <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                    <strong>Múltiples reglas:</strong> Puedes configurar 1 o más reglas (ej. fija tras 3 días de gracia y diaria tras 5 días). Se liquidarán y acumularán de forma transparente en cada cobro.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('leases.index') }}" class="btn btn-light border px-4 rounded-3">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
