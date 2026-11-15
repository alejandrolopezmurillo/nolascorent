<x-guest-layout :fullWidth="true">
    <div class="container-fluid px-4 px-lg-5 py-5" x-data="{
        copiedToken: false,
        copyPortalLink() {
            navigator.clipboard.writeText('{{ url('/tenant/'.$tenant->access_token) }}');
            this.copiedToken = true;
            setTimeout(() => this.copiedToken = false, 2500);
        }
    }">

        <!-- Flash Alert -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert" style="border-left: 4px solid #10b981; border-radius: 12px !important; background: #f0fdf4; color: #064e3b;">
                <i class="fa-solid fa-circle-check me-2 text-emerald-600"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Executive Hero Identity Card -->
        <div class="rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden text-white"
             style="background: linear-gradient(135deg, #090d16 0%, #0f172a 55%, #1e1b4b 100%); box-shadow: 0 20px 60px -10px rgba(15, 23, 42, 0.5), 0 0 40px rgba(79, 70, 229, 0.08);">

            <!-- Glow Accents -->
            <div class="position-absolute" style="top: -60px; right: -60px; width: 280px; height: 280px; background: rgba(79, 70, 229, 0.3); filter: blur(80px); border-radius: 50%;"></div>
            <div class="position-absolute" style="bottom: -40px; left: 5%; width: 220px; height: 220px; background: rgba(16, 185, 129, 0.2); filter: blur(70px); border-radius: 50%;"></div>
            <div class="position-absolute" style="top: 40%; right: 20%; width: 150px; height: 150px; background: rgba(139, 92, 246, 0.15); filter: blur(50px); border-radius: 50%;"></div>

            <div class="position-relative" style="z-index: 2;">
                <!-- Top Status Ticker -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-3" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12); font-size: 0.73rem;">
                        <span class="live-dot"></span>
                        <span class="fw-bold tracking-wider text-uppercase" x-text="t('tp_badge_live')">PORTAL CORPORATIVO · ACCESO SEGURO</span>
                    </div>

                    <div class="small text-slate-400 d-flex align-items-center gap-2">
                        <i class="fa-regular fa-clock text-indigo-400"></i>
                        <span id="portal-moment"></span>
                    </div>
                </div>

                <!-- Identity Header & Quick Actions -->
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
                    <div class="d-flex align-items-center gap-4">
                        <!-- Animated Avatar -->
                        <div class="position-relative flex-shrink-0">
                            <div style="width: 68px; height: 68px; border-radius: 50%; background: linear-gradient(135deg, rgba(79,70,229,0.35) 0%, rgba(139,92,246,0.25) 100%); border: 2px solid rgba(165,180,252,0.4); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; color: #a5b4fc; box-shadow: 0 0 0 4px rgba(79,70,229,0.1), 0 0 0 8px rgba(79,70,229,0.05);">
                                {{ strtoupper(substr($tenant->first_name, 0, 1) . substr($tenant->last_name, 0, 1)) }}
                            </div>
                            <!-- Online Indicator -->
                            <div style="position: absolute; bottom: 2px; right: 2px; width: 16px; height: 16px; background: #10b981; border-radius: 50%; border: 2px solid #090d16; box-shadow: 0 0 6px rgba(16,185,129,0.6);"></div>
                        </div>

                        <div>
                            <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b; margin-bottom: 2px;" x-text="t('tp_welcome')">Bienvenido/a a tu Portal</div>
                            <h1 class="heading-font fw-bold text-white mb-1" style="font-size: 1.6rem; letter-spacing: -0.02em; line-height: 1.2;">
                                {{ $tenant->full_name }}
                            </h1>
                            <div class="d-flex flex-wrap align-items-center gap-2 text-slate-400" style="font-size: 0.8rem;">
                                <span><i class="fa-regular fa-envelope me-1" style="color: #818cf8;"></i>{{ $tenant->email }}</span>
                                @if($tenant->phone)
                                    <span style="color: rgba(255,255,255,0.2);">|</span>
                                    <span><i class="fa-solid fa-phone me-1" style="color: #34d399;"></i>{{ $tenant->phone }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Action Controls -->
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button type="button" @click="copyPortalLink()"
                                class="btn btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 fw-semibold"
                                style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); color: #e2e8f0; transition: all 0.2s;">
                            <i class="fa-regular" :class="copiedToken ? 'fa-check' : 'fa-copy'" :style="copiedToken ? 'color: #34d399' : ''"></i>
                            <span x-text="copiedToken ? t('tp_copied') : t('tp_copy_link')">Copiar Enlace</span>
                        </button>

                        <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}"
                           class="btn btn-sm rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 fw-bold text-white"
                           style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 4px 14px rgba(16,185,129,0.35); transition: all 0.2s;">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span x-text="t('tp_req_maintenance')">+ Solicitar Mantenimiento</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leases & Properties Section -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="heading-font fw-bold mb-0 d-flex align-items-center gap-2" style="color: #0f172a;">
                    <i class="fa-solid fa-building-user" style="color: #4f46e5;"></i>
                    <span x-text="t('tp_my_leases')">Inmuebles y Contratos Activos</span>
                </h4>
                <span class="rounded-pill px-3 py-1 small fw-bold" style="background: linear-gradient(135deg, #ecfdf5, #d1fae5); border: 1px solid #a7f3d0; color: #065f46; font-size: 0.75rem;">
                    {{ $leases->count() }} {{ $leases->count() === 1 ? 'Contrato' : 'Contratos' }}
                </span>
            </div>

            <div class="row g-4">
                @forelse($leasesWithBalance as $lease)
                    <div class="col-lg-6">
                        <div class="h-100 rounded-4 overflow-hidden bg-white" style="border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15,23,42,0.06); transition: all 0.25s;">
                            <div class="row g-0 h-100">
                                <!-- Property Image -->
                                <div class="col-md-5 position-relative" style="min-height: 200px;">
                                    @if($lease->property->image_path)
                                        <img src="{{ $lease->property->image_url }}" alt="{{ $lease->property->name }}" class="w-100 h-100 object-fit-cover">
                                    @else
                                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-center"
                                             style="background: linear-gradient(145deg, #0f172a 0%, #1e293b 60%, #1e1b4b 100%);">
                                            <i class="fa-solid fa-city mb-2" style="color: #818cf8; font-size: 2rem;"></i>
                                            <span class="heading-font fw-bold small text-white">{{ $lease->property->name }}</span>
                                            <span style="font-size: 0.7rem; color: #64748b; margin-top: 2px;">Catálogo Oficial</span>
                                        </div>
                                    @endif
                                    <!-- Status Badge -->
                                    <span class="position-absolute m-2 px-2 py-1 rounded-pill fw-bold text-uppercase"
                                          style="top: 0; left: 0; font-size: 0.65rem; {{ $lease->status === 'active' ? 'background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.4); color: #34d399; backdrop-filter: blur(10px);' : 'background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: #94a3b8;' }}">
                                        {{ $lease->status === 'active' ? '● Activo' : ucfirst($lease->status) }}
                                    </span>
                                </div>

                                <!-- Property & Lease Specs -->
                                <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="heading-font fw-bold mb-1" style="color: #0f172a; font-size: 1.05rem;">{{ $lease->property->name }}</h5>
                                        <p class="small mb-3" style="color: #64748b;">
                                            <i class="fa-solid fa-location-dot me-1" style="color: #4f46e5;"></i>
                                            {{ $lease->property->address }}, {{ $lease->property->city }}
                                        </p>

                                        <!-- Financial Snapshot -->
                                        <div class="p-3 rounded-3 mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                            <div class="row text-center g-0">
                                                <div class="col-4" style="border-right: 1px solid #e2e8f0;">
                                                    <div class="fw-bold" style="font-size: 1rem; color: #0f172a;">
                                                        ${{ number_format($lease->totalDue, 0) }}
                                                    </div>
                                                    <div style="font-size: 0.65rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.04em;" x-text="t('tp_total_due')">Exigible</div>
                                                </div>
                                                <div class="col-4" style="border-right: 1px solid #e2e8f0;">
                                                    <div class="fw-bold" style="font-size: 1rem; color: #059669;">
                                                        ${{ number_format($lease->totalPaid, 0) }}
                                                    </div>
                                                    <div style="font-size: 0.65rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.04em;" x-text="t('tp_total_paid')">Pagado</div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="fw-bold" style="font-size: 1rem; color: {{ $lease->balance > 0 ? '#ef4444' : '#0f172a' }};">
                                                        ${{ number_format($lease->balance, 0) }}
                                                    </div>
                                                    <div style="font-size: 0.65rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.04em;" x-text="t('tp_balance')">Balance</div>
                                                </div>
                                            </div>
                                            @if($lease->balance > 0)
                                                <div class="mt-2 pt-2" style="border-top: 1px solid #fecaca;">
                                                    <div style="height: 4px; border-radius: 999px; background: #fee2e2; overflow: hidden;">
                                                        @php $paidPct = $lease->totalDue > 0 ? min(100, ($lease->totalPaid / $lease->totalDue) * 100) : 100; @endphp
                                                        <div style="height: 100%; width: {{ $paidPct }}%; background: linear-gradient(90deg, #10b981, #34d399); border-radius: 999px; transition: width 1s ease;"></div>
                                                    </div>
                                                    <div style="font-size: 0.65rem; color: #ef4444; margin-top: 3px; font-weight: 600;">
                                                        {{ round($paidPct) }}% pagado
                                                    </div>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Lease Details -->
                                        <div class="small d-flex flex-column gap-1" style="color: #475569; font-size: 0.8rem;">
                                            <div>
                                                <strong style="color: #0f172a;" x-text="t('tp_monthly_rent')">Renta</strong>:
                                                ${{ number_format($lease->monthly_rent, 2) }}/mes
                                            </div>
                                            <div>
                                                <strong style="color: #0f172a;" x-text="t('tp_period')">Período</strong>:
                                                <span class="moment-format" data-date="{{ $lease->start_date->toIsoString() }}"></span> →
                                                <span class="moment-format" data-date="{{ $lease->end_date->toIsoString() }}"></span>
                                            </div>
                                            <div>
                                                <strong style="color: #0f172a;" x-text="t('tp_late_fee')">Mora</strong>:
                                                @if($lease->late_fee_type === 'none')
                                                    Sin recargos
                                                @elseif($lease->late_fee_type === 'fixed')
                                                    ${{ $lease->late_fee_amount }} tras {{ $lease->grace_period_days }}d
                                                @elseif($lease->late_fee_type === 'daily')
                                                    ${{ $lease->late_fee_amount }}/día tras {{ $lease->grace_period_days }}d
                                                @else
                                                    {{ $lease->late_fee_amount }}% tras {{ $lease->grace_period_days }}d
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
                        <div class="rounded-4 p-5 text-center" style="background: #fff; border: 2px dashed #e2e8f0;">
                            <i class="fa-solid fa-file-contract fa-3x mb-3" style="color: #cbd5e1;"></i>
                            <h5 class="fw-bold" style="color: #0f172a;">No hay contratos activos</h5>
                            <p class="small mb-0" style="color: #94a3b8;">Comunícate con tu arrendador para la vinculación de tu contrato digital.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Payments Ledger -->
        <div class="rounded-4 overflow-hidden mb-4" style="background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15,23,42,0.06);">
            <div class="p-4 d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-bottom: 1px solid #f1f5f9; background: linear-gradient(90deg, #f8fafc, #ffffff);">
                <div>
                    <h5 class="heading-font fw-bold mb-0 d-flex align-items-center gap-2" style="color: #0f172a;">
                        <i class="fa-solid fa-money-check-dollar" style="color: #059669;"></i>
                        <span x-text="t('tp_payments_title')">Historial de Pagos</span>
                    </h5>
                    <p class="small mb-0 mt-1" style="color: #94a3b8;">Registro verificado de cuotas y transacciones acreditadas</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0" style="font-size: 0.85rem;">
                    <thead style="background: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                        <tr style="color: #94a3b8; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em;">
                            <th class="ps-4 py-3 fw-semibold" x-text="t('tp_tbl_due')">Vencimiento</th>
                            <th class="py-3 fw-semibold">Propiedad</th>
                            <th class="py-3 fw-semibold" x-text="t('tp_tbl_amount')">Renta</th>
                            <th class="py-3 fw-semibold" x-text="t('tp_tbl_late')">Mora</th>
                            <th class="py-3 fw-semibold" x-text="t('tp_tbl_total')">Total</th>
                            <th class="py-3 fw-semibold" x-text="t('tp_tbl_status')">Estado</th>
                            <th class="py-3 pe-4 text-end fw-semibold">Recibo QR</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $hasAnyPayments = false; @endphp
                        @foreach($leasesWithBalance as $lease)
                            @foreach($lease->payments as $pay)
                                @php $hasAnyPayments = true; @endphp
                                <tr style="border-bottom: 1px solid #f8fafc; transition: background 0.15s;" onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background=''">
                                    <td class="ps-4 py-3">
                                        <div class="fw-semibold" style="color: #0f172a;">{{ $pay->due_date->format('d/m/Y') }}</div>
                                        <div class="moment-from" data-date="{{ $pay->due_date->toIsoString() }}" style="font-size: 0.7rem; color: #94a3b8;"></div>
                                    </td>
                                    <td class="py-3">
                                        <span style="color: #475569; font-weight: 500;">{{ $lease->property->name }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="fw-bold" style="color: #0f172a;">${{ number_format($pay->amount, 2) }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="{{ $pay->late_fee_applied > 0 ? 'fw-bold' : '' }}" style="color: {{ $pay->late_fee_applied > 0 ? '#ef4444' : '#94a3b8' }};">
                                            ${{ number_format($pay->late_fee_applied, 2) }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <span class="fw-bold" style="color: #0f172a;">${{ number_format($pay->amount + $pay->late_fee_applied, 2) }}</span>
                                    </td>
                                    <td class="py-3">
                                        @if($pay->status === 'paid')
                                            <span class="rounded-pill px-2 py-1 small fw-bold" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.72rem;">
                                                <i class="fa-solid fa-circle-check me-1" style="color: #10b981;"></i>Pagado
                                            </span>
                                        @elseif($pay->status === 'partial')
                                            <span class="rounded-pill px-2 py-1 small fw-bold" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; font-size: 0.72rem;">
                                                <i class="fa-solid fa-circle-half-stroke me-1" style="color: #3b82f6;"></i>Parcial
                                            </span>
                                        @elseif($pay->status === 'overdue')
                                            <span class="rounded-pill px-2 py-1 small fw-bold" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; font-size: 0.72rem;">
                                                <i class="fa-solid fa-clock-rotate-left me-1" style="color: #f43f5e;"></i>Vencido
                                            </span>
                                        @else
                                            <span class="rounded-pill px-2 py-1 small fw-bold" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 0.72rem;">
                                                <i class="fa-solid fa-hourglass-start me-1" style="color: #f59e0b;"></i>Pendiente
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 pe-4 text-end">
                                        <a href="{{ route('payments.receipt', ['payment' => $pay->id, 'sig' => $pay->verificationHash()]) }}" target="_blank"
                                           class="btn btn-xs rounded-pill px-2.5 py-1 text-decoration-none shadow-2xs fw-semibold"
                                           style="font-size: 0.72rem; background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe;"
                                           title="Descargar Recibo Oficial Bilingüe con QR">
                                            <i class="fa-solid fa-qrcode me-1"></i> Recibo PDF
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach

                        @if(!$hasAnyPayments)
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fa-solid fa-receipt fa-2x mb-2" style="color: #e2e8f0; display: block;"></i>
                                    <p class="mb-0 fw-semibold" style="color: #94a3b8;">No hay registros de cuotas emitidas aún.</p>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Documents & Maintenance Grid -->
        <div class="row g-4">
            <!-- Digital Documents -->
            <div class="col-lg-6">
                <div class="rounded-4 p-4 h-100" style="background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15,23,42,0.06);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold mb-0 d-flex align-items-center gap-2" style="color: #0f172a;">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #fff1f2, #ffe4e6); display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-file-pdf" style="color: #f43f5e; font-size: 0.85rem;"></i>
                            </div>
                            <span x-text="t('tp_documents_title')">Documentos Digitales</span>
                        </h5>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @php $hasDocs = false; @endphp
                        @foreach($leasesWithBalance as $lease)
                            @foreach($lease->documents as $doc)
                                @php $hasDocs = true; @endphp
                                <div class="p-3 rounded-3 d-flex justify-content-between align-items-center" style="background: #f8fafc; border: 1px solid #f1f5f9; transition: all 0.2s;" onmouseover="this.style.borderColor='#c7d2fe'; this.style.background='#f5f3ff'" onmouseout="this.style.borderColor='#f1f5f9'; this.style.background='#f8fafc'">
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width: 40px; height: 40px; border-radius: 10px; background: #fff1f2; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <i class="fa-solid fa-file-pdf" style="color: #f43f5e;"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold small" style="color: #0f172a;">{{ ucfirst($doc->type) }} — {{ $lease->property->name }}</div>
                                            <div style="font-size: 0.7rem; color: #94a3b8;">{{ $doc->created_at->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                    <a href="{{ route('tenant.documents.download', [$tenant->access_token, $doc]) }}" class="btn btn-sm rounded-pill px-3 fw-semibold" style="background: #0f172a; color: #fff; font-size: 0.72rem; border: none; transition: all 0.2s;">
                                        <i class="fa-solid fa-download me-1"></i>
                                        <span x-text="t('tp_download_pdf')">PDF</span>
                                    </a>
                                </div>
                            @endforeach
                        @endforeach

                        @if(!$hasDocs)
                            <div class="text-center py-5">
                                <div style="width: 56px; height: 56px; border-radius: 16px; background: #f8fafc; border: 2px dashed #e2e8f0; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
                                    <i class="fa-regular fa-folder-open" style="color: #cbd5e1; font-size: 1.25rem;"></i>
                                </div>
                                <p class="small mb-0 fw-semibold" style="color: #94a3b8;" x-text="t('tp_no_docs')">Sin documentos adjuntos.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Maintenance Tickets -->
            <div class="col-lg-6">
                <div class="rounded-4 p-4 h-100" style="background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15,23,42,0.06);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="heading-font fw-bold mb-0 d-flex align-items-center gap-2" style="color: #0f172a;">
                            <div style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #fffbeb, #fef3c7); display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-screwdriver-wrench" style="color: #d97706; font-size: 0.85rem;"></i>
                            </div>
                            <span x-text="t('tp_maintenance_title')">Mantenimiento</span>
                        </h5>
                        <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}"
                           class="btn btn-sm rounded-pill px-3 fw-semibold"
                           style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #4f46e5; font-size: 0.75rem;">
                            <span x-text="t('tp_view_all')">Ver todas</span> →
                        </a>
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @forelse($maintenanceRequests as $req)
                            <div class="p-3 rounded-3" style="background: #f8fafc; border: 1px solid #f1f5f9; transition: all 0.2s;" onmouseover="this.style.borderColor='#c7d2fe'; this.style.background='#f5f3ff'" onmouseout="this.style.borderColor='#f1f5f9'; this.style.background='#f8fafc'">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-bold small" style="color: #0f172a;">{{ $req->title }}</span>
                                    @if($req->priority === 'emergency')
                                        <span class="rounded-pill fw-bold" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; font-size: 0.65rem; padding: 2px 8px;">🚨 Urgente</span>
                                    @elseif($req->priority === 'high')
                                        <span class="rounded-pill fw-bold" style="background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; font-size: 0.65rem; padding: 2px 8px;">⚠ Alta</span>
                                    @elseif($req->priority === 'medium')
                                        <span class="rounded-pill fw-bold" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 0.65rem; padding: 2px 8px;">● Media</span>
                                    @else
                                        <span class="rounded-pill fw-bold" style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: 0.65rem; padding: 2px 8px;">○ Baja</span>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-1" style="font-size: 0.75rem; color: #94a3b8;">
                                    <span><i class="fa-solid fa-building me-1"></i>{{ $req->property->name ?? 'Propiedad' }}</span>
                                    <a href="{{ route('tenant.maintenance.show', [$tenant->access_token, $req]) }}"
                                       style="color: #4f46e5; text-decoration: none; font-weight: 600;">
                                        Ver seguimiento →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <div style="width: 56px; height: 56px; border-radius: 16px; background: #f0fdf4; border: 2px dashed #a7f3d0; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
                                    <i class="fa-solid fa-clipboard-check" style="color: #10b981; font-size: 1.25rem;"></i>
                                </div>
                                <p class="small mb-0 fw-semibold" style="color: #94a3b8;" x-text="t('tp_no_maint')">Sin incidencias registradas.</p>
                                <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}"
                                   class="btn btn-sm rounded-pill px-4 mt-3 fw-semibold text-white"
                                   style="background: linear-gradient(135deg, #4f46e5, #6366f1); border: none; font-size: 0.78rem;">
                                    <i class="fa-solid fa-plus me-1"></i>
                                    <span x-text="t('tp_req_maintenance')">Crear Solicitud</span>
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Live formatters -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.moment) {
                const el = document.getElementById('portal-moment');
                if (el) el.textContent = window.moment().format('LLLL');

                document.querySelectorAll('.moment-format').forEach(e => {
                    e.textContent = window.moment(e.dataset.date).format('MMM D, YYYY');
                });
                document.querySelectorAll('.moment-from').forEach(e => {
                    e.textContent = '(' + window.moment(e.dataset.date).fromNow() + ')';
                });
            }
        });
    </script>
</x-guest-layout>
