<x-guest-layout :fullWidth="true">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8" x-data="{
        copiedToken: false,
        copyPortalLink() {
            navigator.clipboard.writeText('{{ url('/tenant/'.$tenant->access_token) }}');
            this.copiedToken = true;
            setTimeout(() => this.copiedToken = false, 2500);
        }
    }">
        <!-- Flash Alert -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Executive Hero Identity Card -->
        <div class="rounded-4 p-4 p-md-5 mb-5 position-relative overflow-hidden text-white shadow-lg"
             style="background: linear-gradient(135deg, #090d16 0%, #0f172a 60%, #1e1b4b 100%);">
            
            <!-- Glow Accents -->
            <div class="position-absolute" style="top: -40px; right: -40px; width: 220px; height: 220px; background: rgba(79, 70, 229, 0.25); filter: blur(60px); border-radius: 50%;"></div>
            <div class="position-absolute" style="bottom: -30px; left: 10%; width: 180px; height: 180px; background: rgba(16, 185, 129, 0.2); filter: blur(50px); border-radius: 50%;"></div>

            <div class="position-relative" style="z-index: 2;">
                <!-- Top Status Ticker -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-3 border-bottom border-slate-800">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); font-size: 0.75rem;">
                        <span class="live-dot"></span>
                        <span class="fw-bold tracking-wider text-uppercase" x-text="t('tp_badge_live')">PORTAL CORPORATIVO · ACCESO CRIPTOGRÁFICO</span>
                    </div>

                    <div class="small text-slate-400 d-flex align-items-center gap-2">
                        <i class="fa-regular fa-clock text-indigo-400"></i>
                        <span id="portal-moment"></span>
                    </div>
                </div>

                <!-- Identity Header & Quick Actions -->
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="w-16 h-16 rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3 shadow-md"
                             style="background: rgba(79, 70, 229, 0.25); color: #a5b4fc; border: 2px solid rgba(165, 180, 252, 0.3);">
                            {{ strtoupper(substr($tenant->first_name, 0, 1) . substr($tenant->last_name, 0, 1)) }}
                        </div>

                        <div>
                            <h1 class="heading-font fw-bold fs-2 text-white mb-1">
                                <span x-text="t('tp_welcome')">Bienvenido/a a tu Portal</span>, {{ $tenant->full_name }}
                            </h1>
                            <div class="d-flex flex-wrap align-items-center gap-3 text-slate-300 small">
                                <span><i class="fa-regular fa-envelope me-1 text-indigo-400"></i> {{ $tenant->email }}</span>
                                @if($tenant->phone)
                                    <span>•</span>
                                    <span><i class="fa-solid fa-phone me-1 text-emerald-400"></i> {{ $tenant->phone }}</span>
                                @endif
                                <span>•</span>
                                <span class="badge bg-white bg-opacity-10 text-slate-300 rounded-pill px-2.5 py-1">
                                    <i class="fa-solid fa-key me-1 text-amber-400"></i> Token SHA-256
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Controls -->
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button type="button" @click="copyPortalLink()" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1.5 shadow-2xs">
                            <i class="fa-regular" :class="copiedToken ? 'fa-check text-emerald-400' : 'fa-copy'"></i>
                            <span x-text="copiedToken ? t('tp_copied') : t('tp_copy_link')">Copiar Enlace Seguro</span>
                        </button>

                        <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}"
                           class="btn btn-sm text-white rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 shadow-sm fw-semibold"
                           style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: 1px solid rgba(255, 255, 255, 0.2);">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span x-text="t('tp_req_maintenance')">+ Solicitar Mantenimiento</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leases & Properties Section -->
        <div class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-building-user text-indigo-600"></i>
                    <span x-text="t('tp_my_leases')">Inmuebles y Contratos Activos</span>
                </h4>
                <span class="badge rounded-pill px-3 py-1.5 small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                    {{ $leases->count() }} {{ $leases->count() === 1 ? 'Contrato Activo' : 'Contratos Activos' }}
                </span>
            </div>

            <div class="row g-4">
                @forelse($leasesWithBalance as $lease)
                    <div class="col-lg-6">
                        <div class="card h-100 rounded-4 border shadow-sm overflow-hidden bg-white">
                            <div class="row g-0 h-100">
                                <!-- Real Property Image or Architectural Blueprint -->
                                <div class="col-md-5 position-relative bg-slate-900" style="min-height: 200px;">
                                    @if($lease->property->image_path)
                                        <img src="{{ $lease->property->image_url }}" alt="{{ $lease->property->name }}" class="w-100 h-100 object-fit-cover">
                                    @else
                                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-center bg-linear-to-br from-slate-800 to-indigo-950 text-white">
                                            <i class="fa-solid fa-city text-indigo-300 fs-2 mb-2"></i>
                                            <span class="heading-font fw-bold small text-white">{{ $lease->property->name }}</span>
                                            <span class="text-slate-400 small" style="font-size: 0.72rem;">Catálogo Oficial</span>
                                        </div>
                                    @endif
                                    <span class="badge position-absolute top-0 start-0 m-2 px-2.5 py-1 rounded-pill shadow-xs text-uppercase fw-bold"
                                          style="{{ $lease->status === 'active' ? 'background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;' : 'background: #f1f5f9; color: #000000 !important; font-weight: 700;' }}">
                                        {{ ucfirst($lease->status) }}
                                    </span>
                                </div>

                                <!-- Property & Lease Specifications -->
                                <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="heading-font fw-bold text-dark mb-1">{{ $lease->property->name }}</h5>
                                        <p class="text-muted small mb-3">
                                            <i class="fa-solid fa-location-dot text-indigo-500 me-1"></i>
                                            {{ $lease->property->address }}, {{ $lease->property->city }}
                                        </p>

                                        <!-- Financial Snapshot Cards -->
                                        <div class="p-3 bg-light rounded-3 border mb-3">
                                            <div class="row text-center g-2">
                                                <div class="col-4 border-end">
                                                    <div class="text-muted small" style="font-size: 0.72rem;" x-text="t('tp_total_due')">Total Exigible</div>
                                                    <div class="fw-bold text-dark fs-6 odometer" data-val="{{ (int)$lease->totalDue }}">${{ number_format($lease->totalDue, 0) }}</div>
                                                </div>
                                                <div class="col-4 border-end">
                                                    <div class="text-muted small" style="font-size: 0.72rem;" x-text="t('tp_total_paid')">Total Pagado</div>
                                                    <div class="fw-bold text-emerald-600 fs-6 odometer" data-val="{{ (int)$lease->totalPaid }}">${{ number_format($lease->totalPaid, 0) }}</div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="text-muted small" style="font-size: 0.72rem;" x-text="t('tp_balance')">Balance</div>
                                                    <div class="fw-bold fs-6 {{ $lease->balance > 0 ? 'text-danger' : 'text-slate-700' }} odometer" data-val="{{ (int)$lease->balance }}">
                                                        ${{ number_format($lease->balance, 0) }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Lease Details -->
                                        <div class="small text-slate-600 d-flex flex-column gap-1">
                                            <div>
                                                <strong class="text-dark"><span x-text="t('tp_monthly_rent')">Renta</span>:</strong>
                                                ${{ number_format($lease->monthly_rent, 2) }}/mes
                                            </div>
                                            <div>
                                                <strong class="text-dark"><span x-text="t('tp_period')">Período</span>:</strong>
                                                <span class="moment-format" data-date="{{ $lease->start_date->toIsoString() }}"></span> →
                                                <span class="moment-format" data-date="{{ $lease->end_date->toIsoString() }}"></span>
                                            </div>
                                            <div>
                                                <strong class="text-dark"><span x-text="t('tp_late_fee')">Política de Mora</span>:</strong>
                                                @if($lease->late_fee_type === 'none')
                                                    Sin recargos
                                                @elseif($lease->late_fee_type === 'fixed')
                                                    ${{ $lease->late_fee_amount }} tras {{ $lease->grace_period_days }}d gracia
                                                @else
                                                    {{ $lease->late_fee_amount }}% tras {{ $lease->grace_period_days }}d gracia
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="bg-white rounded-4 border p-5 text-center text-muted">
                            <i class="fa-solid fa-file-contract fa-3x text-slate-300 mb-3"></i>
                            <h5 class="fw-bold text-dark">No hay contratos activos registrados</h5>
                            <p class="small text-muted mb-0">Comunícate con tu arrendador corporativo para la vinculación de tu contrato digital.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Payments Ledger Section -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden mb-5">
            <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-money-check-dollar text-emerald-600"></i>
                        <span x-text="t('tp_payments_title')">Historial de Pagos y Recaudación</span>
                    </h5>
                    <p class="text-muted small mb-0">Registro verificado de cuotas exigibles y transacciones acreditadas</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('tp_tbl_due')">Vencimiento</th>
                            <th>Propiedad</th>
                            <th x-text="t('tp_tbl_amount')">Renta</th>
                            <th x-text="t('tp_tbl_late')">Mora Aplicada</th>
                            <th x-text="t('tp_tbl_total')">Total</th>
                            <th x-text="t('tp_tbl_status')">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $hasAnyPayments = false; @endphp
                        @foreach($leasesWithBalance as $lease)
                            @foreach($lease->payments as $pay)
                                @php $hasAnyPayments = true; @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-semibold text-dark small">{{ $pay->due_date->format('d/m/Y') }}</div>
                                        <div class="small text-muted moment-from" data-date="{{ $pay->due_date->toIsoString() }}" style="font-size: 0.72rem;"></div>
                                    </td>
                                    <td>
                                        <span class="small fw-medium text-dark">{{ $lease->property->name }}</span>
                                    </td>
                                    <td>
                                        <span class="small text-dark fw-bold">${{ number_format($pay->amount, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="small {{ $pay->late_fee_applied > 0 ? 'text-danger fw-bold' : 'text-muted' }}">
                                            ${{ number_format($pay->late_fee_applied, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-dark fw-bold">${{ number_format($pay->amount + $pay->late_fee_applied, 2) }}</span>
                                    </td>
                                    <td>
                                        @if($pay->status === 'paid')
                                            <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                                                <i class="fa-solid fa-circle-check me-1 text-emerald-600"></i> Pagado
                                            </span>
                                        @elseif($pay->status === 'partial')
                                            <span class="badge rounded-pill px-2.5 py-1 small" style="background: #e0f2fe; border: 1px solid #7dd3fc; color: #000000 !important; font-weight: 700;">
                                                <i class="fa-solid fa-circle-half-stroke me-1 text-sky-600"></i> Parcial
                                            </span>
                                        @elseif($pay->status === 'overdue')
                                            <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fee2e2; border: 1px solid #fca5a5; color: #000000 !important; font-weight: 700;">
                                                <i class="fa-solid fa-clock-rotate-left me-1 text-rose-600"></i> Vencido
                                            </span>
                                        @else
                                            <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;">
                                                <i class="fa-solid fa-hourglass-start me-1 text-amber-600"></i> Pendiente
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach

                        @if(!$hasAnyPayments)
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-receipt fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-0 fw-semibold">No hay registros de cuotas de pago emitidas aún.</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Documents & Maintenance Grid -->
        <div class="row g-4">
            <!-- Digital Legal Documents (PDFs) -->
            <div class="col-lg-6">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-file-pdf text-rose-600"></i>
                            <span x-text="t('tp_documents_title')">Documentos y Contratos Digitales</span>
                        </h5>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @php $hasDocs = false; @endphp
                        @foreach($leasesWithBalance as $lease)
                            @foreach($lease->documents as $doc)
                                @php $hasDocs = true; @endphp
                                <div class="p-3 rounded-3 border bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="w-10 h-10 rounded-3 bg-rose-50 text-rose-600 d-flex align-items-center justify-content-center fs-5">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark small">{{ ucfirst($doc->type) }} — {{ $lease->property->name }}</div>
                                            <div class="text-muted small" style="font-size: 0.72rem;">Generado el {{ $doc->created_at->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                    <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 shadow-2xs" style="font-size: 0.75rem;">
                                        <i class="fa-solid fa-download me-1"></i> <span x-text="t('tp_download_pdf')">Descargar PDF</span>
                                    </a>
                                </div>
                            @endforeach
                        @endforeach

                        @if(!$hasDocs)
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-regular fa-folder-open fa-2x mb-2 text-slate-300"></i>
                                <p class="mb-0" x-text="t('tp_no_docs')">No hay documentos adjuntos aún.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Maintenance Tickets -->
            <div class="col-lg-6">
                <div class="bg-white rounded-4 border shadow-2xs p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-screwdriver-wrench text-amber-600"></i>
                            <span x-text="t('tp_maintenance_title')">Solicitudes de Mantenimiento</span>
                        </h5>
                        <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 0.75rem;">
                            <span x-text="t('tp_view_all')">Ver todas</span> →
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($maintenanceRequests as $req)
                            <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-bold text-dark small">{{ $req->title }}</span>
                                    <span class="badge rounded-pill small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700; font-size: 0.65rem;">
                                        {{ ucfirst($req->priority) }} · {{ ucfirst($req->status) }}
                                    </span>
                                </div>
                                <div class="text-muted small d-flex justify-content-between align-items-center pt-1" style="font-size: 0.75rem;">
                                    <span><i class="fa-solid fa-building text-slate-400 me-1"></i> {{ $req->property->name ?? 'Propiedad' }}</span>
                                    <a href="{{ route('tenant.maintenance.show', [$tenant->access_token, $req]) }}" class="text-indigo-600 text-decoration-none fw-semibold">
                                        Ver seguimiento →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="fa-solid fa-clipboard-check fa-2x mb-2 text-emerald-300"></i>
                                <p class="mb-0" x-text="t('tp_no_maint')">No tienes incidencias o solicitudes registradas.</p>
                                <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="btn btn-sm btn-primary rounded-pill px-3 mt-3" style="background: #4f46e5; border-color: #4f46e5; font-size: 0.78rem;">
                                    <i class="fa-solid fa-plus me-1"></i> <span x-text="t('tp_req_maintenance')">+ Solicitar Mantenimiento</span>
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Live formatters & moment clock scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.moment) {
                const el = document.getElementById('portal-moment');
                if (el) el.textContent = window.moment().format('LLLL');

                document.querySelectorAll('.moment-format').forEach(e => {
                    e.textContent = window.moment(e.dataset.date).format('MMM Do, YYYY');
                });
                document.querySelectorAll('.moment-from').forEach(e => {
                    e.textContent = '(' + window.moment(e.dataset.date).fromNow() + ')';
                });
            }
        });
    </script>
</x-guest-layout>
