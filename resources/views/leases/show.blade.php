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
                <a href="{{ route('leases.edit', $lease) }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;">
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
                                    <span class="badge rounded-pill border px-2.5 py-1" style="background: #eef2ff; border-color: #c7d2fe !important; color: #000000 !important; font-size: 0.75rem; font-weight: 700;">
                                        <i class="fa-solid fa-door-closed me-1 text-indigo-600"></i>{{ $lease->unit_number }}
                                    </span>
                                @endif
                            </h3>
                            <p class="text-muted small mb-0">
                                <i class="fa-solid fa-location-dot text-indigo-500 me-1"></i>
                                {{ $lease->property->address }}, {{ $lease->property->city }}
                            </p>
                        </div>
                        <span class="badge rounded-pill px-3 py-1.5 small text-uppercase" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                            {{ ucfirst($lease->status) }}
                        </span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small pt-2 border-top">
                        <span>
                            <strong class="text-dark">Arrendatario:</strong>
                            <a href="{{ route('tenants.show', $lease->tenant) }}" class="text-indigo-600 fw-semibold text-decoration-none">
                                {{ $lease->tenant->full_name }}
                            </a>
                        </span>
                        <span>•</span>
                        <span>
                            <strong class="text-dark">Canon:</strong>
                            <span class="text-dark fw-bold">${{ number_format($lease->monthly_rent, 2) }}</span> / mes
                        </span>
                        <span>•</span>
                        <span>
                            <strong class="text-dark">Depósito:</strong>
                            ${{ number_format($lease->security_deposit, 2) }}
                        </span>
                        <span>•</span>
                        <span>
                            <strong class="text-dark">Vigencia:</strong>
                            {{ $lease->start_date->format('d/m/Y') }} → {{ $lease->end_date->format('d/m/Y') }}
                        </span>
                    </div>

                    <!-- Late Fee Policy Breakdown -->
                    <div class="mt-3 pt-2 border-top">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <span class="badge rounded-pill bg-amber-50 text-amber-900 border border-amber-200 px-2.5 py-1 small fw-semibold">
                                <i class="fa-solid fa-clock-rotate-left me-1 text-amber-600"></i> Política de Mora:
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
                                        <strong>Regla #{{ $i + 1 }}:</strong>
                                        @if($r['type'] === 'daily')
                                            ${{ number_format($r['amount'] ?? 0, 2) }}/día
                                        @elseif($r['type'] === 'fixed')
                                            Fijo ${{ number_format($r['amount'] ?? 0, 2) }}
                                        @elseif($r['type'] === 'percentage')
                                            {{ $r['amount'] }}% del canon
                                        @endif
                                        <span class="text-muted ms-1">(tras {{ $r['grace_period_days'] ?? 0 }} días gracia)</span>
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-light text-muted border px-2.5 py-1 small">Sin recargo</span>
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
                            <span>Cuotas y Pagos</span>
                        </h5>
                        <a href="{{ route('payments.create') }}" class="btn btn-sm btn-outline-emerald rounded-pill px-2.5 py-0.5" style="font-size: 0.75rem;">
                            + Registrar Pago
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($lease->payments as $p)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark">${{ number_format($p->amount, 2) }}</span>
                                    <span class="badge rounded-pill small" style="{{ $p->status === 'paid' ? 'background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;' : ($p->status === 'overdue' ? 'background: #fee2e2; border: 1px solid #fca5a5; color: #000000 !important; font-weight: 700;' : 'background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;') }}">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small" style="font-size: 0.75rem;">
                                    <span>Vence: {{ $p->due_date->format('d/m/Y') }}</span>
                                    <a href="{{ route('payments.show', $p) }}" class="text-indigo-600 fw-semibold text-decoration-none">
                                        Ver recibo →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-solid fa-receipt fa-2x mb-2 text-slate-300"></i>
                                <p class="mb-0">No hay pagos registrados para este contrato.</p>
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
                            <span>Documentos PDF</span>
                        </h5>
                        <a href="{{ route('documents.create') }}" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-0.5" style="font-size: 0.75rem;">
                            + Generar
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($lease->documents as $d)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-dark small">{{ ucfirst($d->type) }}</div>
                                    <div class="text-muted small" style="font-size: 0.72rem;">{{ $d->created_at->format('d/m/Y') }}</div>
                                </div>
                                <a href="{{ route('documents.download', $d) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 shadow-2xs" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-download me-1 text-rose-600"></i> PDF
                                </a>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-regular fa-folder-open fa-2x mb-2 text-slate-300"></i>
                                <p class="mb-0">No se han emitido documentos para este contrato.</p>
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
                            <span>Mantenimiento</span>
                        </h5>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($lease->maintenanceRequests as $r)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="fw-bold text-dark small mb-1">{{ $r->title }}</div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge rounded-pill small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700; font-size: 0.65rem;">
                                        {{ ucfirst($r->status) }}
                                    </span>
                                    <a href="{{ route('maintenance.show', $r) }}" class="text-indigo-600 fw-semibold text-decoration-none small" style="font-size: 0.72rem;">
                                        Ver →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-solid fa-clipboard-check fa-2x mb-2 text-emerald-300"></i>
                                <p class="mb-0">Sin incidencias técnicas.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
