<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-contract text-indigo-600 me-2"></i> <span x-text="t('leases_show_title')">Expediente del Contrato</span> #{{ $lease->id }}
                </h2>
                <p class="text-muted small mb-0">{{ $lease->property->name ?? 'Inmueble' }} · {{ $lease->tenant->full_name ?? 'Inquilino' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('leases.edit', $lease) }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #12343b; border-color: #12343b;">
                    <i class="fa-solid fa-pen-to-square me-1"></i> <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                </a>
                <a href="{{ route('leases.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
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

        <!-- Executive Lease Overview Card -->
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-md-auto">
                    @if($lease->property && $lease->property->image_path)
                        <img src="{{ $lease->property->image_url }}" alt="{{ $lease->property->name }}" class="rounded-4 border shadow-sm" style="width: 140px; height: 110px; object-fit: cover;">
                    @else
                        <div class="rounded-4 bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 140px; height: 110px;">
                            <i class="fa-solid fa-building text-indigo-400 fs-1"></i>
                        </div>
                    @endif
                </div>

                <div class="col-md">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                        <div>
                            <h3 class="heading-font fw-bold text-dark mb-1 d-flex align-items-center flex-wrap gap-2">
                                {{ $lease->property->name ?? 'Inmueble' }}
                                @if($lease->unit_number)
                                    <span class="badge rounded-pill border px-2.5 py-1" style="background: #eef4f3; border-color: #c5d6d2 !important; color: #000000 !important; font-size: 0.75rem; font-weight: 700;">
                                        <i class="fa-solid fa-door-closed me-1 text-indigo-600"></i>{{ $lease->unit_number }}
                                    </span>
                                @endif
                            </h3>
                            <p class="text-muted small mb-0">
                                <i class="fa-solid fa-location-dot text-indigo-500 me-1"></i>
                                {{ $lease->property->address }}, {{ $lease->property->city }}
                            </p>
                        </div>
                        <x-status-chip kind="lease" :value="$lease->status" />
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small pt-2 border-top">
                        <span>
                            <strong class="text-dark"><x-tr es="Arrendatario:" en="Tenant:" /></strong>
                            <a href="{{ route('tenants.show', $lease->tenant) }}" class="text-indigo-600 fw-semibold text-decoration-none">
                                {{ $lease->tenant->full_name }}
                            </a>
                        </span>
                        <span>•</span>
                        <span>
                            <strong class="text-dark"><x-tr es="Renta:" en="Rent:" /></strong>
                            <span class="text-dark fw-bold">${{ number_format($lease->monthly_rent, 2) }}</span> <x-tr es="/ mes" en="/ mo" />
                        </span>
                        <span>•</span>
                        <span>
                            <strong class="text-dark"><x-tr es="Depósito:" en="Deposit:" /></strong>
                            ${{ number_format($lease->security_deposit, 2) }}
                        </span>
                        <span>•</span>
                        <span>
                            <strong class="text-dark"><x-tr es="Vigencia:" en="Term:" /></strong>
                            {{ $lease->start_date->format('m/d/Y') }} → {{ $lease->end_date->format('m/d/Y') }}
                        </span>
                    </div>

                    <!-- Late Fee Policy Breakdown -->
                    <div class="mt-3 pt-2 border-top">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <span class="badge rounded-pill bg-amber-50 text-amber-900 border border-amber-200 px-2.5 py-1 small fw-semibold">
                                <i class="fa-solid fa-clock-rotate-left me-1 text-amber-600"></i> <x-tr es="Política de Mora:" en="Late fee policy:" />
                            </span>
                            @php
                                $displayRules = ! empty($lease->late_fee_rules) ? $lease->late_fee_rules : [
                                    [
                                        'type' => $lease->late_fee_type ?? 'none',
                                        'amount' => $lease->late_fee_amount,
                                        'grace_period_days' => $lease->grace_period_days ?? 0,
                                    ]
                                ];
                            @endphp
                            @foreach($displayRules as $i => $r)
                                @if(($r['type'] ?? 'none') !== 'none')
                                    <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1 small">
                                        <strong><x-tr :es="'Regla #'.($i + 1).':'" :en="'Rule #'.($i + 1).':'" /></strong>
                                        @if($r['type'] === 'daily')
                                            ${{ number_format($r['amount'] ?? 0, 2) }}<x-tr es="/día" en="/day" />
                                        @elseif($r['type'] === 'fixed')
                                            <x-tr es="Fijo" en="Fixed" /> ${{ number_format($r['amount'] ?? 0, 2) }}
                                        @elseif($r['type'] === 'percentage')
                                            {{ $r['amount'] }}<x-tr es="% de la renta" en="% of rent" />
                                        @endif
                                        <span class="text-muted ms-1"><x-tr es="(tras" en="(after" /> {{ $r['grace_period_days'] ?? 0 }} <x-tr es="días gracia)" en="grace days)" /></span>
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-light text-muted border px-2.5 py-1 small"><x-tr es="Sin recargo" en="No late fee" /></span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3 Pillars: Payments, Documents, Maintenance -->
        <div class="row g-4">
            <!-- Payments Ledger -->
            <div class="col-lg-5">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-money-check-dollar text-emerald-600"></i>
                            <span><x-tr es="Cuotas y Pagos" en="Charges and payments" /></span>
                        </h5>
                        <a href="{{ route('payments.create') }}" class="btn btn-sm btn-outline-emerald rounded-pill px-2.5 py-0.5" style="font-size: 0.75rem;">
                            <x-tr es="+ Registrar Pago" en="+ Record payment" />
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($lease->payments as $p)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark">${{ number_format($p->amount, 2) }}</span>
                                    <x-status-chip kind="payment" :value="$p->status" />
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small" style="font-size: 0.75rem;">
                                    <span><x-tr es="Vence:" en="Due:" /> {{ $p->due_date->format('m/d/Y') }}</span>
                                    <a href="{{ route('payments.show', $p) }}" class="text-indigo-600 fw-semibold text-decoration-none">
                                        <x-tr es="Ver recibo →" en="View receipt →" />
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-solid fa-receipt fa-2x mb-2 text-slate-300"></i>
                                <p class="mb-0"><x-tr es="No hay pagos registrados para este contrato." en="No payments recorded for this lease." /></p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Documents -->
            <div class="col-lg-4">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-file-pdf text-rose-600"></i>
                            <span><x-tr es="Documentos PDF" en="PDF documents" /></span>
                        </h5>
                        <a href="{{ route('documents.create') }}" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-0.5" style="font-size: 0.75rem;">
                            <x-tr es="+ Generar" en="+ Generate" />
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($lease->documents as $d)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                                <div>
                                    @php
                                        [$docEs, $docEn] = ['lease' => ['Contrato de arrendamiento', 'Lease agreement'], 'addendum' => ['Adenda', 'Addendum'], 'notice' => ['Notificación', 'Notice'], 'receipt' => ['Recibo de pago', 'Payment receipt']][$d->type] ?? [ucfirst($d->type), ucfirst($d->type)];
                                    @endphp
                                    <div class="fw-bold text-dark small"><x-tr :es="$docEs" :en="$docEn" /></div>
                                    <div class="text-muted small" style="font-size: 0.72rem;">{{ $d->created_at->format('m/d/Y') }}</div>
                                </div>
                                <a href="{{ route('documents.download', $d) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 shadow-2xs" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-download me-1 text-rose-600"></i> PDF
                                </a>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-regular fa-folder-open fa-2x mb-2 text-slate-300"></i>
                                <p class="mb-0"><x-tr es="No se han emitido documentos para este contrato." en="No documents issued for this lease." /></p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Maintenance -->
            <div class="col-lg-3">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-screwdriver-wrench text-amber-600"></i>
                            <span><x-tr es="Mantenimiento" en="Maintenance" /></span>
                        </h5>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($lease->maintenanceRequests as $r)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="fw-bold text-dark small mb-1">{{ $r->title }}</div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <x-status-chip kind="maintenance" :value="$r->status" />
                                    <a href="{{ route('maintenance.show', $r) }}" class="text-indigo-600 fw-semibold text-decoration-none small" style="font-size: 0.72rem;">
                                        <x-tr es="Ver →" en="View →" />
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-solid fa-clipboard-check fa-2x mb-2 text-emerald-300"></i>
                                <p class="mb-0"><x-tr es="Sin incidencias técnicas." en="No maintenance requests." /></p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
