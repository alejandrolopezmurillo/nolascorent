<x-guest-layout :fullWidth="true">
    @php
        $statusLabels = ['active' => 'Activo', 'draft' => 'Borrador', 'expired' => 'Vencido', 'terminated' => 'Terminado'];
        $documentLabels = ['lease' => 'Contrato', 'addendum' => 'Anexo', 'notice' => 'Aviso', 'receipt' => 'Recibo'];
    @endphp
    <div class="nr-portal" x-data="{
        copiedToken: false,
        copyPortalLink() {
            navigator.clipboard.writeText('{{ url('/tenant/'.$tenant->access_token) }}');
            this.copiedToken = true;
            setTimeout(() => this.copiedToken = false, 2500);
        }
    }">

        <!-- Identity band -->
        <div class="nr-portal-band">
            <div class="nr-portal-wrap d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <div class="nr-avatar" aria-hidden="true">
                        {{ strtoupper(substr($tenant->first_name, 0, 1).substr($tenant->last_name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="d-flex align-items-center gap-2 mb-1" style="font-size: 0.8rem; color: #aab4c8;">
                            <span x-text="t('tp_welcome')">Bienvenido/a a tu portal</span>
                            <span class="nr-chip is-plain" style="background: rgba(255,255,255,0.1); color: #dfe5f1;">
                                <i class="fa-solid fa-lock" style="font-size: 0.62rem;"></i>
                                <span x-text="t('tp_badge_live')">Acceso privado</span>
                            </span>
                        </div>
                        <h1 class="heading-font fw-semibold text-white mb-1" style="font-size: clamp(1.5rem, 3vw, 2rem); line-height: 1.15;">
                            {{ $tenant->full_name }}
                        </h1>
                        <div class="d-flex flex-wrap gap-3" style="font-size: 0.84rem; color: #aab4c8;">
                            @if(filled($tenant->owner?->company_name))
                                <span><i class="fa-solid fa-building me-1"></i>{{ $tenant->owner->company_name }}</span>
                            @endif
                            <span><i class="fa-regular fa-envelope me-1"></i>{{ $tenant->email }}</span>
                            @if($tenant->phone)
                                <span><i class="fa-solid fa-phone me-1"></i>{{ $tenant->phone }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button type="button" @click="copyPortalLink()" class="nr-btn" style="background: transparent; border-color: rgba(255,255,255,0.28); color: #ffffff;">
                        <i class="fa-regular" :class="copiedToken ? 'fa-circle-check' : 'fa-copy'"></i>
                        <span x-text="copiedToken ? t('tp_copied') : t('tp_copy_link')">Copiar enlace</span>
                    </button>
                    <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="nr-btn" style="background: #ffffff; border-color: #ffffff; color: var(--nr-ink);">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <span x-text="t('tp_req_maintenance')">Solicitar mantenimiento</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="nr-portal-wrap nr-portal-body">
            @if(session('success'))
                <div class="alert alert-dismissible fade show mb-4" role="alert" style="background: var(--nr-ok-tint); border: 1px solid #bfe6d3; border-radius: var(--nr-radius); color: #0b5c40;">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Leases -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="nr-title" style="font-size: 1.2rem;" x-text="t('tp_my_leases')">Tu vivienda y contrato</h2>
                <span class="nr-label">{{ $leases->count() }} {{ $leases->count() === 1 ? 'contrato' : 'contratos' }}</span>
            </div>

            <div class="d-flex flex-column gap-4 mb-4">
                @forelse($leasesWithBalance as $lease)
                    @php
                        $paidPct = $lease->totalDue > 0 ? (int) round(min(100, ($lease->totalPaid / $lease->totalDue) * 100)) : 100;
                        $hasDebt = $lease->balance > 0;
                    @endphp
                    <div class="nr-card nr-lease overflow-hidden">
                        <div class="nr-lease-photo">
                            @if($lease->property->image_path)
                                <img src="{{ $lease->property->image_url }}" alt="{{ $lease->property->name }}"
                                     onerror="this.hidden = true; this.nextElementSibling.hidden = false;">
                                <div class="nr-photo-fallback" hidden><i class="fa-solid fa-building"></i></div>
                            @else
                                <div class="nr-photo-fallback"><i class="fa-solid fa-building"></i></div>
                            @endif
                        </div>

                        <div class="nr-lease-info">
                            <span class="nr-chip {{ $lease->status === 'active' ? 'is-ok' : '' }} mb-2">{{ $statusLabels[$lease->status] ?? ucfirst($lease->status) }}</span>
                            <h3 class="heading-font fw-semibold mb-1" style="font-size: 1.3rem; color: var(--nr-text);">{{ $lease->property->name }}</h3>
                            <p class="mb-4" style="font-size: 0.88rem; color: var(--nr-muted);">
                                {{ $lease->property->address }}, {{ $lease->property->city }}@if($lease->unit_number) · {{ $lease->unit_number }}@endif
                            </p>

                            <dl class="nr-facts mb-0">
                                <div>
                                    <dt x-text="t('tp_monthly_rent')">Renta mensual</dt>
                                    <dd class="nr-num">${{ number_format($lease->monthly_rent, 2) }}</dd>
                                </div>
                                <div>
                                    <dt x-text="t('tp_period')">Período</dt>
                                    <dd>{{ $lease->start_date->format('m/d/Y') }} – {{ $lease->end_date->format('m/d/Y') }}</dd>
                                </div>
                                <div>
                                    <dt x-text="t('tp_late_fee')">Recargo por mora</dt>
                                    <dd>
                                        @if($lease->late_fee_type === 'none' || ! $lease->late_fee_type)
                                            <x-tr es="Sin recargos" en="No late fees" />
                                        @elseif($lease->late_fee_type === 'fixed')
                                            ${{ number_format((float) $lease->late_fee_amount, 2) }} <x-tr es="tras" en="after" /> {{ $lease->grace_period_days }} <x-tr es="días" en="days" />
                                        @elseif($lease->late_fee_type === 'daily')
                                            ${{ number_format((float) $lease->late_fee_amount, 2) }} <x-tr es="por día tras" en="per day after" /> {{ $lease->grace_period_days }} <x-tr es="días" en="days" />
                                        @else
                                            {{ rtrim(rtrim(number_format((float) $lease->late_fee_amount, 2), '0'), '.') }}% <x-tr es="tras" en="after" /> {{ $lease->grace_period_days }} <x-tr es="días" en="days" />
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div class="nr-lease-balance">
                            <span class="nr-label" x-text="t('tp_balance')">Saldo pendiente</span>
                            <div class="nr-num" style="font-size: 2.2rem; margin-top: 4px; color: {{ $hasDebt ? 'var(--nr-bad)' : 'var(--nr-ok)' }};">
                                ${{ number_format($lease->balance, 2) }}
                            </div>
                            <div class="mt-1" style="font-size: 0.82rem; color: var(--nr-muted);">
                                @if($hasDebt)
                                    {{ $paidPct }}<x-tr es="% pagado" en="% paid" />
                                @else
                                    <i class="fa-solid fa-circle-check me-1" style="color: var(--nr-ok);"></i><span x-text="t('tp_current')">Al día</span>
                                @endif
                            </div>
                            <div class="nr-meter is-ok my-3" role="progressbar" aria-valuenow="{{ $paidPct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Porcentaje pagado">
                                <span style="width: {{ $paidPct }}%;"></span>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size: 0.84rem;">
                                <span style="color: var(--nr-muted);" x-text="t('tp_total_paid')">Pagado</span>
                                <strong class="nr-num" style="font-size: 0.92rem;">${{ number_format($lease->totalPaid, 2) }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mt-1" style="font-size: 0.84rem;">
                                <span style="color: var(--nr-muted);" x-text="t('tp_total_due')">Total cobrado</span>
                                <strong class="nr-num" style="font-size: 0.92rem;">${{ number_format($lease->totalDue, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="nr-card nr-empty">
                        <i class="fa-solid fa-file-contract"></i>
                        <strong class="d-block" style="color: var(--nr-text);"><x-tr es="Aún no tienes un contrato vinculado" en="You don't have a linked lease yet" /></strong>
                        <x-tr es="Pide a tu arrendador que asocie tu contrato a este portal." en="Ask your landlord to link your lease to this portal." />
                    </div>
                @endforelse
            </div>

            <!-- Payments -->
            <div class="nr-card overflow-hidden mb-4">
                <div class="nr-card-head">
                    <h2 class="nr-title" x-text="t('tp_payments_title')">Pagos y recibos</h2>
                </div>
                <div class="table-responsive">
                    <table class="nr-table" style="min-width: 640px;">
                        <thead>
                            <tr>
                                <th x-text="t('tp_tbl_due')">Vencimiento</th>
                                <th><x-tr es="Propiedad" en="Property" /></th>
                                <th class="text-end" x-text="t('tp_tbl_amount')">Renta</th>
                                <th class="text-end" x-text="t('tp_tbl_late')">Mora</th>
                                <th class="text-end" x-text="t('tp_tbl_total')">Total</th>
                                <th x-text="t('tp_tbl_status')">Estado</th>
                                <th class="text-end" x-text="t('tp_tbl_receipt')">Recibo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $hasAnyPayments = false; @endphp
                            @foreach($leasesWithBalance as $lease)
                                @foreach($lease->payments->sortByDesc('due_date') as $pay)
                                    @php $hasAnyPayments = true; @endphp
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">{{ $pay->due_date->format('m/d/Y') }}</span>
                                            <span class="nr-sub nr-from-now" data-date="{{ $pay->due_date->format('Y-m-d') }}"></span>
                                        </td>
                                        <td style="color: var(--nr-muted);">{{ $lease->property->name }}</td>
                                        <td class="text-end"><span class="nr-num" style="font-size: 0.9rem; font-weight: 500;">${{ number_format($pay->amount, 2) }}</span></td>
                                        <td class="text-end">
                                            <span class="nr-num" style="font-size: 0.9rem; font-weight: 500; color: {{ $pay->late_fee_applied > 0 ? 'var(--nr-bad)' : 'var(--nr-faint)' }};">${{ number_format($pay->late_fee_applied, 2) }}</span>
                                        </td>
                                        <td class="text-end"><span class="nr-num" style="font-size: 0.95rem;">${{ number_format($pay->amount + $pay->late_fee_applied, 2) }}</span></td>
                                        <td>
                                            @if($pay->status === 'paid')
                                                <span class="nr-chip is-ok"><x-tr es="Pagado" en="Paid" /></span>
                                            @elseif($pay->status === 'partial')
                                                <span class="nr-chip is-warn"><x-tr es="Parcial" en="Partial" /></span>
                                            @elseif($pay->status === 'overdue')
                                                <span class="nr-chip is-bad"><x-tr es="Vencido" en="Overdue" /></span>
                                            @else
                                                <span class="nr-chip is-brand"><x-tr es="Pendiente" en="Pending" /></span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('payments.receipt', ['payment' => $pay->id, 'sig' => $pay->verificationHash()]) }}" target="_blank" rel="noopener"
                                               class="nr-btn" style="padding: 5px 10px; font-size: 0.78rem;" title="Descargar recibo en PDF con código QR" :title="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Download PDF receipt with QR code' : 'Descargar recibo en PDF con código QR'">
                                                <i class="fa-solid fa-file-arrow-down"></i> PDF
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach

                            @if(! $hasAnyPayments)
                                <tr>
                                    <td colspan="7" class="nr-empty">
                                        <i class="fa-solid fa-receipt"></i>
                                        <x-tr es="Todavía no hay cobros emitidos para tu contrato." en="There are no charges for your lease yet." />
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Documents & maintenance -->
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="nr-card overflow-hidden h-100">
                        <div class="nr-card-head">
                            <h2 class="nr-title" x-text="t('tp_documents_title')">Documentos</h2>
                        </div>
                        @php $hasDocs = false; @endphp
                        @foreach($leasesWithBalance as $lease)
                            @foreach($lease->documents as $doc)
                                @php $hasDocs = true; @endphp
                                <div class="nr-row">
                                    <div class="d-flex align-items-center gap-3 nr-row-main">
                                        <span class="nr-module-icon" style="--m: var(--nr-brand); --mt: var(--nr-brand-tint);"><i class="fa-solid fa-file-lines"></i></span>
                                        <div class="nr-row-main">
                                            <span class="nr-row-title">{{ $documentLabels[$doc->type] ?? ucfirst($doc->type) }} · {{ $lease->property->name }}</span>
                                            <span class="nr-row-meta">{{ $doc->created_at->format('m/d/Y') }}</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('tenant.documents.download', [$tenant->access_token, $doc]) }}" class="nr-btn flex-shrink-0" style="padding: 5px 10px; font-size: 0.78rem;">
                                        <i class="fa-solid fa-download"></i>
                                        <span x-text="t('tp_download_pdf')">Descargar</span>
                                    </a>
                                </div>
                            @endforeach
                        @endforeach

                        @if(! $hasDocs)
                            <div class="nr-empty">
                                <i class="fa-regular fa-folder-open"></i>
                                <span x-text="t('tp_no_docs')">Tu arrendador aún no ha compartido documentos.</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="nr-card overflow-hidden h-100">
                        <div class="nr-card-head">
                            <h2 class="nr-title" x-text="t('tp_maintenance_title')">Mantenimiento</h2>
                            <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="text-decoration-none fw-semibold" style="font-size: 0.82rem; color: var(--nr-brand);" x-text="t('tp_view_all')">Ver todas</a>
                        </div>
                        @forelse($maintenanceRequests as $req)
                            <a href="{{ route('tenant.maintenance.show', [$tenant->access_token, $req]) }}" class="nr-row">
                                <div class="nr-row-main">
                                    <span class="nr-row-title">{{ $req->title }}</span>
                                    <span class="nr-row-meta">{{ $req->property->name ?? 'Propiedad' }} · {{ $req->created_at->format('m/d/Y') }}</span>
                                </div>
                                @if($req->priority === 'emergency')
                                    <span class="nr-chip is-bad flex-shrink-0"><x-tr es="Urgente" en="Urgent" /></span>
                                @elseif($req->priority === 'high')
                                    <span class="nr-chip is-warn flex-shrink-0"><x-tr es="Alta" en="High" /></span>
                                @elseif($req->priority === 'medium')
                                    <span class="nr-chip is-brand flex-shrink-0"><x-tr es="Media" en="Medium" /></span>
                                @else
                                    <span class="nr-chip flex-shrink-0"><x-tr es="Baja" en="Low" /></span>
                                @endif
                            </a>
                        @empty
                            <div class="nr-empty">
                                <i class="fa-solid fa-clipboard-check"></i>
                                <span class="d-block mb-3" x-text="t('tp_no_maint')">No tienes solicitudes abiertas.</span>
                                <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="nr-btn is-primary">
                                    <i class="fa-solid fa-plus"></i>
                                    <span x-text="t('tp_req_maintenance')">Solicitar mantenimiento</span>
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lang = localStorage.getItem('nolascorent_lang') === 'en' ? 'en' : 'es';
            const relative = new Intl.RelativeTimeFormat(lang, { numeric: 'auto' });

            document.querySelectorAll('.nr-from-now').forEach(function (el) {
                const days = Math.round((new Date(el.dataset.date + 'T00:00:00') - new Date().setHours(0, 0, 0, 0)) / 86400000);
                const abs = Math.abs(days);

                el.textContent = abs < 31
                    ? relative.format(days, 'day')
                    : abs < 365
                        ? relative.format(Math.round(days / 30), 'month')
                        : relative.format(Math.round(days / 365), 'year');
            });
        });
    </script>
</x-guest-layout>
