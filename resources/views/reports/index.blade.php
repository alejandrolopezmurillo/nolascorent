<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-chart-pie text-indigo-600 me-2"></i> <span x-text="t('reports_title')">Reportes Financieros y Operativos</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('reports_subtitle')">
                    Compilación y exportación ejecutiva mensual, anual o por rango en formatos PDF y Excel
                </p>
            </div>
            <div class="d-inline-flex align-items-center gap-2 bg-light px-3 py-1.5 rounded-pill border small">
                <i class="fa-solid fa-language text-indigo-600"></i>
                <span class="text-muted" style="font-size: 0.75rem;" x-text="currentLang === 'es' ? 'Exportación en Español activa' : 'English export active'">Exportación en Español activa</span>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{
        periodType: 'monthly',
        selectedMonth: '{{ $currentMonth }}',
        selectedYear: '{{ $currentYear }}',
        startDate: '{{ now()->startOfMonth()->format('Y-m-d') }}',
        endDate: '{{ now()->endOfMonth()->format('Y-m-d') }}',
        exportLang: localStorage.getItem('nolascorent_lang') || 'es',
        submitExport(format) {
            this.exportLang = localStorage.getItem('nolascorent_lang') || 'es';
            document.getElementById('report_format').value = format;
            document.getElementById('report_lang').value = this.exportLang;
            document.getElementById('report_form').submit();
        }
    }">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Filter & Generator Console -->
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5 mb-5">
            <h5 class="heading-font fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-sliders text-indigo-600"></i>
                <span x-text="t('reports_config_title')">Consola de Generación de Reportes</span>
            </h5>

            <form id="report_form" method="POST" action="{{ route('reports.generate') }}">
                @csrf
                <input type="hidden" name="format" id="report_format" value="pdf">
                <input type="hidden" name="language" id="report_lang" :value="exportLang">
                <input type="hidden" name="period_type" :value="periodType">

                <!-- Whole portfolio or a single tenant -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6 col-lg-5">
                        <label for="report_tenant" class="form-label fw-bold small text-dark" x-text="currentLang === 'es' ? 'Inquilino' : 'Tenant'">Inquilino</label>
                        <select id="report_tenant" name="tenant_id" class="form-select rounded-3">
                            <option value="" x-text="currentLang === 'es' ? 'Todos los inquilinos (reporte general)' : 'All tenants (portfolio report)'">Todos los inquilinos (reporte general)</option>
                            @foreach($tenants as $reportTenant)
                                <option value="{{ $reportTenant->id }}" @selected($selectedTenantId === $reportTenant->id)>{{ $reportTenant->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Period Type Pill Selector -->
                <div class="d-flex flex-wrap gap-2 mb-4 p-1.5 bg-light rounded-3 border d-inline-flex">
                    <button type="button" @click="periodType = 'monthly'" class="btn btn-sm rounded-pill px-3 py-1.5 transition"
                            :class="periodType === 'monthly' ? 'btn-primary shadow-2xs' : 'btn-light border-0 text-muted'"
                            style="font-size: 0.8rem;">
                        <i class="fa-regular fa-calendar me-1"></i> <span x-text="t('reports_type_monthly')">Reporte Mensual</span>
                    </button>
                    <button type="button" @click="periodType = 'yearly'" class="btn btn-sm rounded-pill px-3 py-1.5 transition"
                            :class="periodType === 'yearly' ? 'btn-primary shadow-2xs' : 'btn-light border-0 text-muted'"
                            style="font-size: 0.8rem;">
                        <i class="fa-regular fa-calendar-days me-1"></i> <span x-text="t('reports_type_yearly')">Reporte Anual</span>
                    </button>
                    <button type="button" @click="periodType = 'custom'" class="btn btn-sm rounded-pill px-3 py-1.5 transition"
                            :class="periodType === 'custom' ? 'btn-primary shadow-2xs' : 'btn-light border-0 text-muted'"
                            style="font-size: 0.8rem;">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i> <span x-text="t('reports_type_custom')">Rango Específico</span>
                    </button>
                </div>

                <!-- Dynamic Filter Controls -->
                <div class="row g-3 align-items-end mb-4">
                    <!-- Monthly Fields -->
                    <template x-if="periodType === 'monthly'">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark" x-text="t('reports_lbl_month')">Mes a Evaluar</label>
                            <select name="month" x-model="selectedMonth" class="form-select rounded-3">
                                <option value="1">01 — Enero / January</option>
                                <option value="2">02 — Febrero / February</option>
                                <option value="3">03 — Marzo / March</option>
                                <option value="4">04 — Abril / April</option>
                                <option value="5">05 — Mayo / May</option>
                                <option value="6">06 — Junio / June</option>
                                <option value="7">07 — Julio / July</option>
                                <option value="8">08 — Agosto / August</option>
                                <option value="9">09 — Septiembre / September</option>
                                <option value="10">10 — Octubre / October</option>
                                <option value="11">11 — Noviembre / November</option>
                                <option value="12">12 — Diciembre / December</option>
                            </select>
                        </div>
                    </template>

                    <!-- Year Field (for monthly or yearly) -->
                    <template x-if="periodType === 'monthly' || periodType === 'yearly'">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-dark" x-text="t('reports_lbl_year')">Año Fiscal</label>
                            <select name="year" x-model="selectedYear" class="form-select rounded-3">
                                @for($y = (int)date('Y') + 1; $y >= 2024; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </template>

                    <!-- Custom Range Fields -->
                    <template x-if="periodType === 'custom'">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark" x-text="t('reports_lbl_from')">Fecha Inicial</label>
                            <input type="date" name="start_date" x-model="startDate" class="form-control rounded-3" required>
                        </div>
                    </template>

                    <template x-if="periodType === 'custom'">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark" x-text="t('reports_lbl_to')">Fecha Final</label>
                            <input type="date" name="end_date" x-model="endDate" class="form-control rounded-3" required>
                        </div>
                    </template>

                    <!-- Export Buttons (PDF and Excel) -->
                    <div class="col-md-5 d-flex gap-2">
                        <button type="button" @click="submitExport('pdf')" class="btn btn-primary px-3 py-2 flex-grow-1 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-file-pdf"></i>
                            <span class="fw-semibold small" x-text="t('reports_btn_pdf')">Descargar PDF</span>
                        </button>

                        <button type="button" @click="submitExport('excel')" class="btn btn-light border px-3 py-2 flex-grow-1 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-file-excel"></i>
                            <span class="fw-semibold small" x-text="t('reports_btn_excel')">Descargar Excel (.xls)</span>
                        </button>
                    </div>
                </div>

                <div class="small text-muted d-flex align-items-center gap-2 pt-2 border-top">
                    <i class="fa-solid fa-circle-info text-indigo-500"></i>
                    <span x-text="t('reports_lang_notice')">El reporte se descargará con la terminología y encabezados traducidos según el idioma activo seleccionado en la cabecera.</span>
                </div>
            </form>
        </div>

        <!-- Live Preview Cards (Current Month) -->
        <div class="mb-5">
            <h5 class="heading-font fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-chart-line text-indigo-600"></i>
                <span x-text="t('reports_preview_title')">Resumen Consolidado del Mes Actual (Vista Previa)</span>
            </h5>

            <div class="nr-card">
                <div class="nr-summary is-4">
                    <div>
                        <span class="nr-label" x-text="currentLang === 'es' ? 'Cobrado' : 'Collected'">Cobrado</span>
                        <div class="nr-num" style="color: var(--nr-ok);">${{ number_format($previewData['finances']['totalCollected'], 2) }}</div>
                        <small x-text="currentLang === 'es' ? 'Cuotas pagadas este mes' : 'Rent paid this month'">Cuotas pagadas este mes</small>
                    </div>
                    <div>
                        <span class="nr-label" x-text="currentLang === 'es' ? 'Pendiente' : 'Pending'">Pendiente</span>
                        <div class="nr-num" style="color: var(--nr-warn);">${{ number_format($previewData['finances']['totalPending'], 2) }}</div>
                        <small x-text="currentLang === 'es' ? 'Por cobrar' : 'Still to collect'">Por cobrar</small>
                    </div>
                    <div>
                        <span class="nr-label" x-text="currentLang === 'es' ? 'Ocupación' : 'Occupancy'">Ocupación</span>
                        <div class="nr-num">{{ $previewData['properties']['occupancyRate'] }}%</div>
                        <small>{{ $previewData['properties']['occupied'] }} / {{ $previewData['properties']['total'] }}</small>
                    </div>
                    <div>
                        <span class="nr-label" x-text="currentLang === 'es' ? 'Contratos activos' : 'Active leases'">Contratos activos</span>
                        <div class="nr-num">{{ $previewData['leases']['activeCount'] }}</div>
                        <small x-text="currentLang === 'es' ? 'Vigentes en el período' : 'Running this period'">Vigentes en el período</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Every tenant, with its own report one click away (current month) -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden mb-5">
            <div class="p-4 border-bottom">
                <h5 class="heading-font fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-users text-indigo-600"></i> <x-tr es="Reportes por inquilino" en="Reports by tenant" />
                </h5>
                <p class="small text-muted mb-0"><x-tr es="Mes actual. Descargue el estado de cuenta de cada inquilino; para otro período use el generador de arriba." en="Current month. Download each tenant's statement; for another period use the generator above." /></p>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0 nr-stack">
                    <thead class="table-light">
                        <tr class="small text-muted">
                            <th class="ps-4"><x-tr es="Inquilino" en="Tenant" /></th>
                            <th><x-tr es="Inmueble" en="Property" /></th>
                            <th class="text-end"><x-tr es="Cobrado" en="Charged" /></th>
                            <th class="text-end"><x-tr es="Pagado" en="Paid" /></th>
                            <th class="text-end"><x-tr es="Mora" en="Late fees" /></th>
                            <th class="text-end"><x-tr es="Saldo" en="Balance" /></th>
                            <th class="text-end pe-4"><x-tr es="Reporte" en="Report" /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($previewData['byTenant'] as $row)
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">{{ $row['tenant'] }}</td>
                                <td class="small text-muted">{{ $row['property'] }}</td>
                                <td class="text-end">${{ number_format($row['charged'], 2) }}</td>
                                <td class="text-end text-success">${{ number_format($row['paid'], 2) }}</td>
                                <td class="text-end">${{ number_format($row['lateFees'], 2) }}</td>
                                <td class="text-end fw-bold {{ $row['owed'] > 0 ? 'text-danger' : 'text-success' }}">${{ number_format($row['owed'], 2) }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1.5">
                                        @foreach(['pdf' => 'fa-file-pdf', 'excel' => 'fa-file-excel'] as $rowFormat => $rowIcon)
                                            <form method="POST" action="{{ route('reports.generate') }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="period_type" value="monthly">
                                                <input type="hidden" name="month" value="{{ $currentMonth }}">
                                                <input type="hidden" name="year" value="{{ $currentYear }}">
                                                <input type="hidden" name="tenant_id" value="{{ $row['tenantId'] }}">
                                                <input type="hidden" name="format" value="{{ $rowFormat }}">
                                                <input type="hidden" name="language" :value="localStorage.getItem('nolascorent_lang') || 'es'">
                                                <button type="submit" class="nr-icon-btn" title="{{ strtoupper($rowFormat) }}" aria-label="{{ strtoupper($rowFormat) }} — {{ $row['tenant'] }}"><i class="fa-solid {{ $rowIcon }}" aria-hidden="true"></i></button>
                                            </form>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4"><x-tr es="No hay inquilinos con contrato este mes." en="No tenants with a lease this month." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Generated Reports History / Archive -->
        <div class="bg-white rounded-4 border shadow-sm overflow-hidden mb-4">
            <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-indigo-600"></i>
                        <span x-text="t('reports_history_title')">Historial de Reportes Generados</span>
                    </h5>
                    <p class="text-muted small mb-0"><x-tr es="Archivos compilados guardados en almacenamiento para consulta inmediata" en="Generated files, saved for later download" /></p>
                </div>
            </div>

            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4"><x-tr es="Reporte" en="Report" /></th>
                            <th><x-tr es="Período" en="Period" /></th>
                            <th><x-tr es="Formato" en="Format" /></th>
                            <th><x-tr es="Idioma" en="Language" /></th>
                            <th><x-tr es="Fecha Emisión" en="Issued" /></th>
                            <th class="text-end pe-4"><x-tr es="Acciones" en="Actions" /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $rpt)
                            <tr class="clickable-row" onclick="window.location='{{ route('reports.download', $rpt) }}'">
                                <td class="ps-4">
                                    <a href="{{ route('reports.download', $rpt) }}" class="fw-bold text-dark heading-font small text-decoration-none hover:text-indigo-600 d-block">
                                        {{ $rpt->title }}
                                    </a>
                                    <div class="text-muted small" style="font-size: 0.7rem;">
                                        @if(isset($rpt->summary['totalCollected']))
                                            <x-tr es="Cobrado:" en="Collected:" /> ${{ number_format($rpt->summary['totalCollected'], 2) }}
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border small text-capitalize">
                                        <x-tr :es="['monthly' => 'Mensual', 'yearly' => 'Anual', 'custom' => 'Rango'][$rpt->period_type] ?? $rpt->period_type" :en="['monthly' => 'Monthly', 'yearly' => 'Yearly', 'custom' => 'Custom range'][$rpt->period_type] ?? $rpt->period_type" />
                                    </span>
                                </td>

                                <td>
                                    @if($rpt->format === 'pdf')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ffe4e6; border: 1px solid #fecdd3; color: #000000 !important; font-weight: 700;">
                                            <i class="fa-solid fa-file-pdf text-rose-600 me-1"></i> PDF
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                                            <i class="fa-solid fa-file-excel text-emerald-600 me-1"></i> Excel
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-light text-muted border text-uppercase" style="font-size: 0.7rem;">
                                        {{ $rpt->language === 'es' ? '🇪🇸 ES' : '🇺🇸 EN' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="small text-muted">{{ $rpt->created_at->format('m/d/Y H:i') }}</div>
                                </td>

                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('reports.download', $rpt) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Descargar' : 'Download'" aria-label="Descargar"><i class="fa-solid fa-download" aria-hidden="true"></i></a>

                                        <form method="POST" action="{{ route('reports.destroy', $rpt) }}" onsubmit="return confirm('¿Eliminar este reporte? / Delete this report?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nr-icon-btn is-danger" :title="currentLang === 'es' ? 'Eliminar' : 'Delete'" aria-label="Eliminar"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-0 fw-semibold"><x-tr es="No se han generado reportes históricos aún." en="No reports generated yet." /></p>
                                    <span class="small text-muted"><x-tr es="Utiliza la consola superior para generar tu primer informe en PDF o Excel." en="Use the generator above to create your first PDF or Excel report." /></span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($reports->hasPages())
                <div class="p-3 border-top">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
