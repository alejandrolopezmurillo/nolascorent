<x-app-layout>
    <div class="py-6" x-data="dashboardApp()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Executive Command Hero Banner -->
            <div class="rounded-4 border shadow-sm p-4 p-md-5 mb-4 position-relative overflow-hidden"
                 style="background: #ffffff !important; border-color: #e2e8f0 !important;">
                <div class="position-absolute top-0 start-0 end-0" style="height: 4px; background: linear-gradient(90deg, #4f46e5 0%, #10b981 100%);"></div>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-4 position-relative">
                    <div>
                        <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill"
                             style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                            <span class="live-dot"></span>
                            <span class="fw-bold text-uppercase" style="font-size: 0.72rem; color: #000000 !important; letter-spacing: 0.05em;" x-text="t('dash_badge_live')">
                                SISTEMA EN VIVO · PRODUCCIÓN
                            </span>
                        </div>
                        <h1 class="heading-font fw-bold mb-1"
                            style="font-size: 1.85rem; color: #0f172a !important; line-height: 1.2;">
                            <i class="fa-solid fa-gauge-high me-2" style="color: #4f46e5 !important;"></i> Dashboard — Nolascorent
                        </h1>
                        <p class="mb-0 fw-medium"
                           style="color: #475569 !important; font-size: 0.92rem; max-width: 650px;"
                           x-text="t('dash_subtitle')">
                            Centro de Control Ejecutivo Inmobiliario · Monitoreo y Conciliación en Tiempo Real
                        </p>
                    </div>

                    <div class="d-flex flex-wrap flex-md-column align-items-start align-items-md-end gap-2 shrink-0">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <button type="button" data-bs-toggle="modal" data-bs-target="#sendEmailModal" class="btn btn-sm rounded-pill px-3 py-1.5 shadow-2xs fw-bold text-white border-0" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); font-size: 0.82rem;">
                                <i class="fa-solid fa-paper-plane me-1"></i> <span x-text="t('act_send_email')">Enviar Correo</span>
                            </button>
                            <form action="{{ route('rent.sendReminders') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Deseas procesar y enviar los recordatorios de renta (Se aproxima el pago y No ha pagado) a los inquilinos?');">
                                @csrf
                                <button type="submit" class="btn btn-sm rounded-pill px-3 py-1.5 shadow-2xs fw-bold text-white border-0" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); font-size: 0.82rem;">
                                    <i class="fa-solid fa-bell me-1"></i> <span x-text="t('act_send_reminders')">Enviar Recordatorios Nolasco</span>
                                </button>
                            </form>
                            <form action="{{ route('payments.generateMonthly') }}" method="POST" class="d-inline" onsubmit="return confirm('¿Deseas generar los cobros mensuales (vencimiento día 5) para todos los contratos activos?');">
                                @csrf
                                <button type="submit" class="btn btn-sm rounded-pill px-3 py-1.5 shadow-2xs fw-bold text-dark border bg-white" style="font-size: 0.82rem;">
                                    <i class="fa-solid fa-calendar-check text-indigo-600 me-1"></i> Generar Cobros del Mes (Día 5)
                                </button>
                            </form>
                            <div class="px-3 py-2 rounded-3 border d-flex align-items-center gap-2 shadow-2xs"
                                 style="background: #f8fafc; border-color: #e2e8f0; color: #000000 !important; font-size: 0.8rem; font-weight: 700;">
                                <i class="fa-regular fa-clock" style="color: #4f46e5 !important;"></i>
                                <span id="dash-moment" style="color: #000000 !important;"></span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="px-2.5 py-1 rounded-pill fw-bold"
                                  style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-size: 0.75rem;">
                                <i class="fa-solid fa-door-open me-1 text-emerald-600"></i> {{ $occupied }} <span x-text="t('kpi_occ_short')" style="color: #000000 !important;">ocup.</span>
                            </span>
                            <span class="px-2.5 py-1 rounded-pill fw-bold"
                                  style="background: #eef2ff; border: 1px solid #c7d2fe; color: #000000 !important; font-size: 0.75rem;">
                                <i class="fa-solid fa-key me-1 text-indigo-600"></i> {{ $available }} <span x-text="t('kpi_avail_short')" style="color: #000000 !important;">disp.</span>
                            </span>
                            @php
                                $occRate = $totalProperties > 0 ? (int)round(($occupied / $totalProperties) * 100) : 0;
                            @endphp
                            <span class="px-2.5 py-1 rounded-pill fw-bold"
                                  style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #000000 !important; font-size: 0.75rem;">
                                <i class="fa-solid fa-chart-pie me-1 text-indigo-500"></i> {{ $occRate }}%
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conditional Maintenance Priority Alert Banner -->
            @if(isset($openMaintenance) && $openMaintenance > 0)
                <div class="rounded-4 border p-3 p-md-4 mb-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 shadow-2xs"
                     style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-color: #fde68a !important;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-10 h-10 rounded-circle bg-amber-500 text-white d-flex align-items-center justify-content-center shrink-0 shadow-sm" style="width: 42px; height: 42px;">
                            <i class="fa-solid fa-screwdriver-wrench fa-lg"></i>
                        </div>
                        <div>
                            <strong class="d-block text-dark" style="font-size: 0.95rem;">
                                <span x-text="t('dash_maint_alert_title')">Atención Requerida</span>: {{ $openMaintenance }} <span x-text="t('dash_maint_alert_text')">solicitudes de mantenimiento abiertas o en proceso</span>.
                            </strong>
                            <span class="text-muted small">Atiende o asigna proveedores técnicos para evitar retrasos operativos en las propiedades.</span>
                        </div>
                    </div>
                    <a href="{{ route('maintenance.index') }}" class="btn btn-dark btn-sm rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-2 shadow-2xs shrink-0">
                        <span x-text="t('act_view_maintenance')">Mantenimiento</span> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            @endif

            <!-- Executive Module Metric Cards (Card + Matching Themed Button Directly Underneath) -->
            <div class="row g-3 mb-4">
                <!-- 1. Propiedades (#4f46e5) -->
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                    <div class="bg-white rounded-4 border p-3 shadow-2xs h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                         style="border-top: 4px solid #4f46e5 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; color: #4f46e5; letter-spacing: 0.05em;" x-text="t('kpi_properties')">
                                Propiedades
                            </span>
                            <div class="p-2 rounded-3" style="background: #eef2ff; color: #4f46e5; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-building text-sm"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div id="odometer-props" class="odometer heading-font fw-bold text-slate-900 fs-3 mb-0">{{ $totalProperties }}</div>
                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                <span class="fw-semibold text-emerald-600">{{ $occupied }}</span> <span x-text="t('kpi_occ_short')">ocup.</span> •
                                <span class="fw-semibold text-slate-600">{{ $available }}</span> <span x-text="t('kpi_avail_short')">disp.</span>
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="{{ route('properties.index') }}" class="btn w-100 rounded-3 text-white fw-bold py-2 shadow-2xs d-flex align-items-center justify-content-center gap-2 transition"
                               style="background: #4f46e5; border-color: #4f46e5; font-size: 0.85rem;">
                                <i class="fa-solid fa-building"></i>
                                <span x-text="t('kpi_properties')">Propiedades</span>
                                <i class="fa-solid fa-arrow-right ms-auto" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 2. Inquilinos (#06b6d4) -->
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                    <div class="bg-white rounded-4 border p-3 shadow-2xs h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                         style="border-top: 4px solid #06b6d4 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; color: #06b6d4; letter-spacing: 0.05em;" x-text="t('kpi_tenants')">
                                Inquilinos
                            </span>
                            <div class="p-2 rounded-3" style="background: #ecfeff; color: #06b6d4; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-users text-sm"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div id="odometer-tenants" class="odometer heading-font fw-bold text-slate-900 fs-3 mb-0">{{ $tenants }}</div>
                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                <span x-text="t('kpi_token_access')">Tokens únicos de acceso al portal</span>
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="{{ route('tenants.index') }}" class="btn w-100 rounded-3 text-white fw-bold py-2 shadow-2xs d-flex align-items-center justify-content-center gap-2 transition"
                               style="background: #06b6d4; border-color: #06b6d4; font-size: 0.85rem;">
                                <i class="fa-solid fa-users"></i>
                                <span x-text="t('kpi_tenants')">Inquilinos</span>
                                <i class="fa-solid fa-arrow-right ms-auto" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 3. Contratos (#10b981) -->
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                    <div class="bg-white rounded-4 border p-3 shadow-2xs h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                         style="border-top: 4px solid #10b981 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; color: #10b981; letter-spacing: 0.05em;" x-text="t('kpi_leases')">
                                Contratos
                            </span>
                            <div class="p-2 rounded-3" style="background: #ecfdf5; color: #10b981; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-file-signature text-sm"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div id="odometer-leases" class="odometer heading-font fw-bold text-slate-900 fs-3 mb-0">{{ $activeLeases }}</div>
                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                <span class="fw-semibold text-emerald-700"><i class="fa-solid fa-circle-check me-1"></i> <span x-text="t('kpi_active_contracts')">Vigentes</span></span> • ${{ number_format($monthlyRevenueExpected ?? 0, 2) }}/mes
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="{{ route('leases.index') }}" class="btn w-100 rounded-3 text-white fw-bold py-2 shadow-2xs d-flex align-items-center justify-content-center gap-2 transition"
                               style="background: #10b981; border-color: #10b981; font-size: 0.85rem;">
                                <i class="fa-solid fa-file-signature"></i>
                                <span x-text="t('kpi_leases')">Contratos</span>
                                <i class="fa-solid fa-arrow-right ms-auto" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 4. Pagos (#f59e0b) -->
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                    <div class="bg-white rounded-4 border p-3 shadow-2xs h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                         style="border-top: 4px solid #f59e0b !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; color: #d97706; letter-spacing: 0.05em;" x-text="t('act_nav_payments')">
                                Pagos
                            </span>
                            <div class="p-2 rounded-3" style="background: #fffbeb; color: #d97706; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-money-bill-wave text-sm"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="heading-font fw-bold fs-3 text-amber-700 mb-0">${{ number_format($totalCollected ?? 0, 2) }}</div>
                            <div class="small mt-1" style="font-size: 0.75rem;">
                                @if($overduePayments > 0)
                                    <span class="text-rose-600 fw-bold">{{ $overduePayments }} vencidos</span> • <span class="text-muted">{{ $pendingPayments }} pend.</span>
                                @else
                                    <span class="text-emerald-600 fw-semibold"><i class="fa-solid fa-circle-check me-1"></i> Cartera al día</span>
                                @endif
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="{{ route('payments.index') }}" class="btn w-100 rounded-3 text-white fw-bold py-2 shadow-2xs d-flex align-items-center justify-content-center gap-2 transition"
                               style="background: #f59e0b; border-color: #f59e0b; font-size: 0.85rem;">
                                <i class="fa-solid fa-money-bill-wave"></i>
                                <span x-text="t('act_nav_payments')">Pagos</span>
                                <i class="fa-solid fa-arrow-right ms-auto" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 5. Gastos (#e11d48) -->
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                    <div class="bg-white rounded-4 border p-3 shadow-2xs h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                         style="border-top: 4px solid #e11d48 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; color: #e11d48; letter-spacing: 0.05em;" x-text="t('kpi_expenses')">
                                Gastos
                            </span>
                            <div class="p-2 rounded-3" style="background: #fff1f2; color: #e11d48; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-receipt text-sm"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="heading-font fw-bold fs-3 text-rose-700 mb-0">${{ number_format($totalExpenses ?? 0, 2) }}</div>
                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                <span>{{ $expensesCount ?? 0 }} egresos con comprobante</span>
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="{{ route('expenses.index') }}" class="btn w-100 rounded-3 text-white fw-bold py-2 shadow-2xs d-flex align-items-center justify-content-center gap-2 transition"
                               style="background: #e11d48; border-color: #e11d48; font-size: 0.85rem;">
                                <i class="fa-solid fa-receipt"></i>
                                <span x-text="t('kpi_expenses')">Gastos</span>
                                <i class="fa-solid fa-arrow-right ms-auto" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 6. Documentos (#0284c7) -->
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                    <div class="bg-white rounded-4 border p-3 shadow-2xs h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                         style="border-top: 4px solid #0284c7 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; color: #0284c7; letter-spacing: 0.05em;" x-text="t('kpi_documents')">
                                Documentos
                            </span>
                            <div class="p-2 rounded-3" style="background: #f0f9ff; color: #0284c7; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-folder-open text-sm"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div id="odometer-docs" class="heading-font fw-bold fs-3 text-sky-700 mb-0">{{ $documentsCount ?? 0 }}</div>
                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                <span>Contratos PDF y recibos oficiales con QR</span>
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="{{ route('documents.index') }}" class="btn w-100 rounded-3 text-white fw-bold py-2 shadow-2xs d-flex align-items-center justify-content-center gap-2 transition"
                               style="background: #0284c7; border-color: #0284c7; font-size: 0.85rem;">
                                <i class="fa-solid fa-folder-open"></i>
                                <span x-text="t('kpi_documents')">Documentos</span>
                                <i class="fa-solid fa-arrow-right ms-auto" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 7. Mantenimiento (#ea580c) -->
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                    <div class="bg-white rounded-4 border p-3 shadow-2xs h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                         style="border-top: 4px solid #ea580c !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; color: #ea580c; letter-spacing: 0.05em;" x-text="t('kpi_maintenance')">
                                Mantenimiento
                            </span>
                            <div class="p-2 rounded-3" style="background: #fff7ed; color: #ea580c; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-screwdriver-wrench text-sm"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div id="odometer-maint" class="heading-font fw-bold fs-3 text-orange-700 mb-0">{{ $openMaintenance ?? 0 }}</div>
                            <div class="small mt-1" style="font-size: 0.75rem;">
                                @if(($openMaintenance ?? 0) > 0)
                                    <span class="text-orange-700 fw-bold">Atención requerida</span> • <span class="text-muted">Tickets activos</span>
                                @else
                                    <span class="text-emerald-600 fw-semibold"><i class="fa-solid fa-circle-check me-1"></i> Todo operativo</span>
                                @endif
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="{{ route('maintenance.index') }}" class="btn w-100 rounded-3 text-white fw-bold py-2 shadow-2xs d-flex align-items-center justify-content-center gap-2 transition"
                               style="background: #ea580c; border-color: #ea580c; font-size: 0.85rem;">
                                <i class="fa-solid fa-screwdriver-wrench"></i>
                                <span x-text="t('kpi_maintenance')">Mantenimiento</span>
                                <i class="fa-solid fa-arrow-right ms-auto" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 8. Reportes (#8b5cf6) -->
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-12">
                    <div class="bg-white rounded-4 border p-3 shadow-2xs h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                         style="border-top: 4px solid #8b5cf6 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold text-uppercase tracking-wider" style="font-size: 0.75rem; color: #8b5cf6; letter-spacing: 0.05em;" x-text="t('kpi_reports')">
                                Reportes
                            </span>
                            <div class="p-2 rounded-3" style="background: #f5f3ff; color: #8b5cf6; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-chart-pie text-sm"></i>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="heading-font fw-bold fs-3 text-purple-700 mb-0">${{ number_format($totalBalance ?? 0, 2) }}</div>
                            <div class="small text-muted mt-1 text-truncate" style="font-size: 0.75rem;">
                                <span x-text="t('kpi_due_label')">Exigible:</span> ${{ number_format($totalDue ?? 0, 2) }} • <span>Informes XML</span>
                            </div>
                        </div>
                        <div class="pt-2 border-top">
                            <a href="{{ route('reports.index') }}" class="btn w-100 rounded-3 text-white fw-bold py-2 shadow-2xs d-flex align-items-center justify-content-center gap-2 transition"
                               style="background: #8b5cf6; border-color: #8b5cf6; font-size: 0.85rem;">
                                <i class="fa-solid fa-chart-pie"></i>
                                <span x-text="t('kpi_reports')">Reportes</span>
                                <i class="fa-solid fa-arrow-right ms-auto" style="font-size: 0.72rem; opacity: 0.85;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Toolbar (Real-time reactive + Select2 & jQuery UI) -->
            <div class="bg-white rounded-4 border p-4 shadow-2xs mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4 col-md-5">
                        <label class="form-label small fw-bold text-slate-700 mb-1">
                            <i class="fa-solid fa-filter text-indigo-600 me-1"></i> <span x-text="t('dash_filter_status')">Filtrar por Estado</span>
                        </label>
                        <select class="form-select select2-dash" id="dash-filter" @change="statusFilter = $event.target.value">
                            <option value="all" x-text="t('dash_status_all')">Todos los registros</option>
                            <option value="paid" x-text="t('status_paid')">Pagados (Paid)</option>
                            <option value="pending" x-text="t('status_pending')">Pendientes (Pending)</option>
                            <option value="partial" x-text="t('status_partial')">Parciales (Partial)</option>
                            <option value="overdue" x-text="t('dash_status_overdue')">Pagos Vencidos (Overdue)</option>
                            <option value="available" x-text="t('dash_status_available')">Disponibles (Available)</option>
                            <option value="occupied" x-text="t('dash_status_occupied')">Ocupadas (Occupied)</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4">
                        <label class="form-label small fw-bold text-slate-700 mb-1">
                            <i class="fa-regular fa-calendar text-indigo-600 me-1"></i> <span x-text="t('dash_filter_date')">Rango de Fecha</span>
                        </label>
                        <input type="text" id="dash-date" class="form-control" style="border-radius: 10px;" :placeholder="t('dash_date_placeholder')">
                    </div>
                    <div class="col-lg-3 col-md-3">
                        <label class="form-label small fw-bold text-slate-700 mb-1">
                            <i class="fa-solid fa-magnifying-glass text-indigo-600 me-1"></i> Búsqueda Rápida
                        </label>
                        <input type="text" x-model="searchQuery" class="form-control" style="border-radius: 10px;" placeholder="Buscar inquilino o propiedad...">
                    </div>
                    <div class="col-lg-2 col-md-12">
                        <button class="btn btn-dark w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2 shadow-2xs" style="border-radius: 10px;" id="dash-apply">
                            <i class="fa-solid fa-check"></i>
                            <span x-text="t('dash_filter_apply')">Aplicar Filtros</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Executive Grid: Ledger & Active Leases -->
            <div class="row g-4 mb-4">
                <!-- Left Column: Recent Payments Ledger & Maintenance Tabs -->
                <div class="col-lg-8">
                    <div class="bg-white rounded-4 border shadow-2xs h-100 overflow-hidden d-flex flex-column">
                        <!-- Card Header with Navigation Tabs -->
                        <div class="p-3 px-4 border-bottom bg-light bg-opacity-50 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="activeTab = 'payments'"
                                        class="btn btn-sm rounded-pill px-3 py-1.5 fw-bold transition"
                                        :class="activeTab === 'payments' ? 'btn-primary text-white shadow-2xs' : 'btn-light text-slate-700 border'"
                                        style="font-size: 0.82rem;">
                                    <i class="fa-solid fa-receipt me-1.5"></i>
                                    <span x-text="t('dash_tab_payments')">Últimos Pagos (Ledger)</span>
                                    <span class="badge bg-white text-dark ms-1 rounded-pill" style="font-size: 0.68rem;">{{ $recentPayments->count() }}</span>
                                </button>
                                <button type="button" @click="activeTab = 'maintenance'"
                                        class="btn btn-sm rounded-pill px-3 py-1.5 fw-bold transition"
                                        :class="activeTab === 'maintenance' ? 'btn-warning text-dark shadow-2xs' : 'btn-light text-slate-700 border'"
                                        style="font-size: 0.82rem;">
                                    <i class="fa-solid fa-screwdriver-wrench me-1.5"></i>
                                    <span x-text="t('dash_tab_maintenance')">Incidencias Técnicas</span>
                                    @if(isset($openMaintenance) && $openMaintenance > 0)
                                        <span class="badge bg-danger text-white ms-1 rounded-pill" style="font-size: 0.68rem;">{{ $openMaintenance }}</span>
                                    @endif
                                </button>
                            </div>
                            <div>
                                <a :href="activeTab === 'payments' ? '{{ route('payments.index') }}' : '{{ route('maintenance.index') }}'"
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold small">
                                    <span x-text="t('dash_view_all_payments')">Ver Todos</span> →
                                </a>
                            </div>
                        </div>

                        <!-- Swipe Hint for Mobile -->
                        <div class="table-mobile-hint">
                            <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                            <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
                        </div>

                        <!-- TAB 1: Recent Payments Table -->
                        <div class="table-responsive flex-grow-1" x-show="activeTab === 'payments'">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-muted uppercase small" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                    <tr>
                                        <th class="ps-4" x-text="t('tbl_property_lease')">Inmueble / Contrato</th>
                                        <th x-text="t('tbl_tenant')">Arrendatario</th>
                                        <th x-text="t('tbl_amount')">Monto</th>
                                        <th x-text="t('tbl_status')">Estado</th>
                                        <th x-text="t('tbl_due_date')">Vencimiento</th>
                                        <th class="text-end pe-4" x-text="t('tbl_actions')">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPayments as $payment)
                                        <tr class="clickable-row" onclick="window.location='{{ route('payments.edit', $payment) }}'" x-show="filterPayment('{{ $payment->status }}', '{{ strtolower(($payment->lease->property->name ?? '').' '.($payment->lease->tenant->full_name ?? '')) }}')">
                                            <td class="ps-4">
                                                <a href="{{ route('payments.edit', $payment) }}" class="fw-bold text-dark text-truncate text-decoration-none hover:text-indigo-600 d-block" style="max-width: 180px;">
                                                    {{ $payment->lease->property->name ?? 'Contrato #'.$payment->lease_id }}
                                                </a>
                                                <div class="small text-muted">ID Contrato #{{ $payment->lease_id }}</div>
                                            </td>
                                            <td>
                                                @if($payment->lease && $payment->lease->tenant_id)
                                                    <a href="{{ route('tenants.edit', $payment->lease->tenant_id) }}" onclick="event.stopPropagation()" class="small fw-semibold text-dark text-decoration-none hover:text-indigo-600">
                                                        {{ $payment->lease->tenant->full_name ?? 'Inquilino General' }}
                                                    </a>
                                                @else
                                                    <div class="small fw-semibold text-dark">
                                                        {{ $payment->lease->tenant->full_name ?? 'Inquilino General' }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('payments.edit', $payment) }}" class="fw-bold text-dark heading-font text-decoration-none hover:text-indigo-600">
                                                    ${{ number_format($payment->amount, 2) }}
                                                </a>
                                                @if($payment->late_fee_applied > 0)
                                                    <div class="text-danger small" style="font-size: 0.72rem;">+${{ number_format($payment->late_fee_applied, 2) }} mora</div>
                                                @endif
                                            </td>
                                            <td>
                                                @if($payment->status === 'paid')
                                                    <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                                                        <i class="fa-solid fa-check me-1 text-emerald-600"></i> <span x-text="t('status_paid')" style="color: #000000 !important;">Pagado</span>
                                                    </span>
                                                @elseif($payment->status === 'partial')
                                                    <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;">
                                                        <i class="fa-solid fa-hourglass-half me-1 text-amber-600"></i> <span x-text="t('status_partial')" style="color: #000000 !important;">Parcial</span>
                                                    </span>
                                                @elseif($payment->status === 'overdue')
                                                    <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ffe4e6; border: 1px solid #fecdd3; color: #000000 !important; font-weight: 700;">
                                                        <i class="fa-solid fa-circle-exclamation me-1 text-rose-600"></i> <span style="color: #000000 !important;">Vencido</span>
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill px-2.5 py-1 small" style="background: #eef2ff; border: 1px solid #c7d2fe; color: #000000 !important; font-weight: 700;">
                                                        <i class="fa-solid fa-clock me-1 text-indigo-600"></i> <span x-text="t('status_pending')" style="color: #000000 !important;">Pendiente</span>
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="small text-dark">{{ $payment->due_date ? $payment->due_date->format('d M, Y') : '-' }}</div>
                                                <div class="small text-muted moment-from" data-date="{{ $payment->due_date ? $payment->due_date->toIsoString() : '' }}"></div>
                                            </td>
                                            <td class="text-end pe-4" onclick="event.stopPropagation()">
                                                <div class="d-inline-flex gap-1.5 flex-nowrap">
                                                    <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-dark shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                                        <span x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</span>
                                                    </a>
                                                    <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-indigo-600 shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                                        <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="fa-solid fa-receipt fa-2x mb-2 text-slate-300"></i>
                                                <p class="mb-0 small" x-text="t('dash_no_payments')">No hay pagos registrados aún en el sistema.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- TAB 2: Recent Maintenance Tickets -->
                        <div class="table-responsive flex-grow-1" x-show="activeTab === 'maintenance'" style="display: none;">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-muted uppercase small" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                    <tr>
                                        <th class="ps-4">Incidencia / Solicitud</th>
                                        <th>Inmueble</th>
                                        <th>Inquilino</th>
                                        <th>Prioridad</th>
                                        <th>Estado</th>
                                        <th class="text-end pe-4">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($recentMaintenance) && $recentMaintenance->isNotEmpty())
                                        @foreach($recentMaintenance as $ticket)
                                            <tr class="clickable-row" onclick="window.location='{{ route('maintenance.edit', $ticket) }}'">
                                                <td class="ps-4">
                                                    <a href="{{ route('maintenance.edit', $ticket) }}" class="fw-bold text-dark text-truncate text-decoration-none hover:text-indigo-600 d-block" style="max-width: 200px;">
                                                        {{ $ticket->title }}
                                                    </a>
                                                    <div class="small text-muted text-truncate" style="max-width: 220px;">
                                                        {{ Str::limit($ticket->description, 35) }}
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($ticket->property_id)
                                                        <a href="{{ route('properties.edit', $ticket->property_id) }}" onclick="event.stopPropagation()" class="small fw-semibold text-dark text-decoration-none hover:text-indigo-600">
                                                            {{ $ticket->property->name ?? 'Propiedad General' }}
                                                        </a>
                                                    @else
                                                        <div class="small fw-semibold text-dark">
                                                            {{ $ticket->property->name ?? 'Propiedad General' }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($ticket->tenant_id)
                                                        <a href="{{ route('tenants.edit', $ticket->tenant_id) }}" onclick="event.stopPropagation()" class="small text-muted text-decoration-none hover:text-indigo-600">
                                                            {{ $ticket->tenant->full_name ?? 'Inquilino General' }}
                                                        </a>
                                                    @else
                                                        <div class="small text-muted">
                                                            {{ $ticket->tenant->full_name ?? 'Inquilino General' }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($ticket->priority === 'emergency')
                                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ffe4e6; border: 1px solid #fecdd3; color: #000000 !important; font-weight: 700;">
                                                            Emergencia
                                                        </span>
                                                    @elseif($ticket->priority === 'high')
                                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ffedd5; border: 1px solid #fed7aa; color: #000000 !important; font-weight: 700;">
                                                            Alta
                                                        </span>
                                                    @elseif($ticket->priority === 'medium')
                                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;">
                                                            Media
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #000000 !important; font-weight: 700;">
                                                            Baja
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($ticket->status === 'resolved' || $ticket->status === 'completed')
                                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700;">
                                                            Resuelto
                                                        </span>
                                                    @elseif($ticket->status === 'in_progress')
                                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #eef2ff; border: 1px solid #c7d2fe; color: #000000 !important; font-weight: 700;">
                                                            En Proceso
                                                        </span>
                                                    @else
                                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;">
                                                            Pendiente
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                                        <a href="{{ route('maintenance.show', $ticket) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-dark shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                                            <span x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</span>
                                                        </a>
                                                        <a href="{{ route('maintenance.edit', $ticket) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-indigo-600 shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                                            <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="fa-solid fa-screwdriver-wrench fa-2x mb-2 text-slate-300"></i>
                                                <p class="mb-0 small">No hay solicitudes de mantenimiento registradas.</p>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Portfolio Health & Recent Leases -->
                <div class="col-lg-4">
                    <!-- Portfolio Health Widget -->
                    <div class="bg-white rounded-4 border shadow-2xs mb-4 p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-chart-pie text-purple-600"></i>
                                <span x-text="t('dash_health_title')">Salud del Portafolio</span>
                            </h5>
                            <span class="badge rounded-pill px-2.5 py-1" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700; font-size: 0.72rem;">
                                {{ $occRate }}% Ocupación
                            </span>
                        </div>

                        <!-- Occupancy Bar -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted" x-text="t('dash_occupancy_rate')">Tasa de Ocupación</span>
                                <strong class="text-dark">{{ $occRate }}%</strong>
                            </div>
                            <div class="progress" style="height: 9px; border-radius: 9999px; background: #f1f5f9;">
                                <div class="progress-bar" role="progressbar"
                                     style="width: {{ $occRate }}%; background: linear-gradient(90deg, #10b981 0%, #059669 100%); border-radius: 9999px;"></div>
                            </div>
                        </div>

                        <!-- Summary financial rows -->
                        <div class="d-flex flex-column gap-2 small text-muted pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <span x-text="t('dash_stat_total_balance')">Balance Total Pendiente:</span>
                                <strong class="text-dark fs-6">${{ number_format($totalBalance, 2) }}</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span x-text="t('dash_stat_total_due')">Total Exigible en Cartera:</span>
                                <strong class="text-slate-700">${{ number_format($totalDue, 2) }}</strong>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span x-text="t('dash_kpi_revenue')">Recaudación Cobrada:</span>
                                <strong class="text-emerald-700">${{ number_format($totalCollected ?? 0, 2) }}</strong>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <a href="{{ route('payments.index') }}" class="btn btn-outline-dark rounded-3 fw-semibold small py-2 d-flex align-items-center justify-content-center gap-2 text-decoration-none shadow-2xs">
                                <i class="fa-solid fa-calculator text-indigo-600"></i>
                                <span x-text="t('dash_btn_audit')">Conciliación de Cartera</span>
                            </a>
                            <a href="{{ route('reports.index') }}" class="btn btn-light border rounded-3 fw-semibold small py-2 d-flex align-items-center justify-content-center gap-2 text-decoration-none shadow-2xs hover:bg-slate-100">
                                <i class="fa-solid fa-file-pdf text-rose-500"></i>
                                <span x-text="t('dash_btn_reports')">Centro de Reportes PDF/Excel</span>
                            </a>
                        </div>
                    </div>

                    <!-- Recent Leases Card -->
                    <div class="bg-white rounded-4 border shadow-2xs p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="heading-font fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-file-contract text-emerald-600"></i>
                                <span x-text="t('dash_recent_leases_title')">Contratos Recientes</span>
                            </h5>
                            <a href="{{ route('leases.index') }}" class="small text-decoration-none text-indigo-600 fw-semibold" x-text="t('dash_view_all_leases')">
                                Ver todos
                            </a>
                        </div>

                        <div class="d-flex flex-column gap-3">
                            @forelse($recentLeases as $lease)
                                <div class="p-3 rounded-3 border bg-light bg-opacity-50 clickable-row" onclick="window.location='{{ route('leases.edit', $lease) }}'">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <a href="{{ route('leases.edit', $lease) }}" class="fw-bold text-dark small text-truncate text-decoration-none hover:text-indigo-600 d-block" style="max-width: 160px;">
                                            {{ $lease->property->name ?? 'Propiedad #'.$lease->property_id }}
                                        </a>
                                        <span class="badge rounded-pill small" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #000000 !important; font-weight: 700; font-size: 0.72rem;">
                                            {{ ucfirst($lease->status) }}
                                        </span>
                                    </div>
                                    <div class="small text-muted mb-2">
                                        @if($lease->tenant_id)
                                            <a href="{{ route('tenants.edit', $lease->tenant_id) }}" onclick="event.stopPropagation()" class="text-decoration-none text-muted hover:text-dark">
                                                <i class="fa-solid fa-user me-1 text-slate-400"></i> {{ $lease->tenant->full_name ?? 'Inquilino' }}
                                            </a>
                                        @else
                                            <i class="fa-solid fa-user me-1 text-slate-400"></i> {{ $lease->tenant->full_name ?? 'Inquilino' }}
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top border-slate-200 small">
                                        <span class="fw-bold text-indigo-600">${{ number_format($lease->monthly_rent, 2) }}<span class="text-muted fw-normal">/mo</span></span>
                                        <div class="d-inline-flex gap-2 align-items-center" onclick="event.stopPropagation()">
                                            <a href="{{ route('leases.show', $lease) }}" class="text-decoration-none text-muted hover:text-dark fw-semibold" style="font-size: 0.75rem;">
                                                Detalle <i class="fa-solid fa-angle-right ms-0.5"></i>
                                            </a>
                                            <a href="{{ route('leases.edit', $lease) }}" class="btn btn-xs btn-light border rounded-pill px-2 py-0.5 text-indigo-600 fw-semibold" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> <span x-text="currentLang === 'es' ? 'Editar' : 'Edit'">Editar</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted small">
                                    <p class="mb-0" x-text="t('dash_no_leases')">No hay contratos registrados aún.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Send Email Notification Modal -->
            <div class="modal fade" id="sendEmailModal" tabindex="-1" aria-labelledby="sendEmailModalLabel" aria-hidden="true" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                        <!-- Modal Header with Executive Gradient -->
                        <div class="p-4 text-white position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="w-10 h-10 rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center text-sky-400">
                                        <i class="fa-solid fa-paper-plane fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="heading-font fw-bold mb-0 text-white" id="sendEmailModalLabel" x-text="t('dash_email_modal_title')">
                                            Enviar Correo Electrónico
                                        </h5>
                                        <p class="small text-slate-300 mb-0" x-text="t('dash_email_modal_subtitle')">
                                            Comunicación oficial y avisos automáticos a inquilinos
                                        </p>
                                    </div>
                                </div>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>

                        <!-- Modal Body Form -->
                        <form action="{{ route('dashboard.sendEmail') }}" method="POST" class="p-4 bg-light bg-opacity-25">
                            @csrf

                            <!-- Quick Template Pills -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted text-uppercase tracking-wider" x-text="t('dash_email_template_label')">Plantilla Rápida</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" @click="applyTemplate('reminder')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'reminder' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_reminder')">⏰ Recordatorio Pago</span>
                                    </button>
                                    <button type="button" @click="applyTemplate('overdue')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'overdue' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_overdue')">⚠️ Pago Vencido (No pagó)</span>
                                    </button>
                                    <button type="button" @click="applyTemplate('lease')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'lease' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_lease')">📋 Renovación Contrato</span>
                                    </button>
                                    <button type="button" @click="applyTemplate('maintenance')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'maintenance' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_maint')">🔧 Aviso Mantenimiento</span>
                                    </button>
                                    <button type="button" @click="applyTemplate('general')"
                                            class="btn btn-sm rounded-pill px-3 py-1 fw-semibold transition"
                                            :class="templateType === 'general' ? 'btn-primary shadow-2xs' : 'btn-light border'">
                                        <span x-text="t('dash_email_tpl_custom')">✉️ Personalizado</span>
                                    </button>
                                </div>
                                <input type="hidden" name="template_type" :value="templateType">
                            </div>

                            <!-- Recipient Options -->
                            <div class="mb-3 p-3 rounded-3 border bg-white shadow-2xs">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label small fw-bold text-dark mb-0" x-text="t('dash_email_recipient_type')">Tipo de Destinatario</label>
                                    <div class="d-flex gap-3 small">
                                        <label class="d-flex align-items-center gap-1 cursor-pointer">
                                            <input type="radio" name="recip_opt" value="tenant" x-model="recipientType" class="form-check-input mt-0">
                                            <span x-text="t('dash_email_registered_tenant')">Inquilino Registrado</span>
                                        </label>
                                        <label class="d-flex align-items-center gap-1 cursor-pointer">
                                            <input type="radio" name="recip_opt" value="custom" x-model="recipientType" class="form-check-input mt-0">
                                            <span x-text="t('dash_email_custom_email')">Otro Correo</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Tenant Dropdown if registered tenant -->
                                <div x-show="recipientType === 'tenant'" class="mb-3">
                                    <select class="form-select rounded-3" @change="onTenantChange($event)">
                                        <option value="" x-text="t('dash_email_select_tenant')">Seleccionar Inquilino...</option>
                                        @foreach($tenantsList as $t)
                                            <option value="{{ $t->email }}" data-name="{{ $t->full_name }}">
                                                {{ $t->full_name }} ({{ $t->email }})
                                                @if($t->leases->isNotEmpty())
                                                    — {{ $t->leases->first()->property->name ?? 'Propiedad' }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted mb-1" x-text="t('dash_email_recipient_email')">Correo Electrónico *</label>
                                        <input type="email" name="recipient_email" x-model="recipientEmail" required class="form-control rounded-3" placeholder="inquilino@ejemplo.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted mb-1" x-text="t('dash_email_recipient_name')">Nombre Completo</label>
                                        <input type="text" name="recipient_name" x-model="recipientName" class="form-control rounded-3" placeholder="Nombre del inquilino o destinatario">
                                    </div>
                                </div>
                            </div>

                            <!-- Subject Input -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark" x-text="t('dash_email_subject')">Asunto del Correo *</label>
                                <input type="text" name="subject" x-model="subject" required class="form-control rounded-3" placeholder="Asunto oficial de la comunicación">
                            </div>

                            <!-- Message Body -->
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-dark" x-text="t('dash_email_message')">Cuerpo del Mensaje *</label>
                                <textarea name="message" x-model="message" rows="6" required class="form-control rounded-3" style="font-size: 0.9rem;" placeholder="Escriba el comunicado o mensaje detallado..."></textarea>
                            </div>

                            <!-- Modal Actions -->
                            <div class="d-flex justify-content-end align-items-center gap-2 pt-2 border-top">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal" x-text="t('dash_email_btn_cancel')">
                                    Cancelar
                                </button>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                                    <i class="fa-solid fa-paper-plane me-1.5"></i> <span x-text="t('dash_email_btn_send')">Enviar Correo</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Dashboard Interactive Scripts -->
    <script>
        function dashboardApp() {
            return {
                searchQuery: '',
                statusFilter: 'all',
                activeTab: 'payments',
                recipientType: 'tenant',
                recipientName: '',
                recipientEmail: '',
                templateType: 'reminder',
                subject: '',
                message: '',
                init() {
                    this.applyTemplate('reminder');
                    window.addEventListener('lang-changed', () => {
                        this.applyTemplate(this.templateType);
                    });
                },
                filterPayment(status, text) {
                    if (this.statusFilter !== 'all' && this.statusFilter !== status) {
                        return false;
                    }
                    if (this.searchQuery.trim() !== '') {
                        const q = this.searchQuery.toLowerCase().trim();
                        return text.includes(q);
                    }
                    return true;
                },
                onTenantChange(e) {
                    const opt = e.target.options[e.target.selectedIndex];
                    if (opt && opt.value) {
                        this.recipientEmail = opt.value;
                        this.recipientName = opt.dataset.name || '';
                    } else {
                        this.recipientEmail = '';
                        this.recipientName = '';
                    }
                },
                applyTemplate(type) {
                    this.templateType = type;
                    const lang = localStorage.getItem('nolascorent_lang') || 'es';
                    const isEs = lang === 'es';

                    if (type === 'reminder') {
                        this.subject = isEs 
                            ? 'Recordatorio: Se Aproxima el Pago de Renta — Nolasco Rent' 
                            : 'Upcoming Rent Reminder: Payment Approaching — Nolasco Rent';
                        this.message = isEs
                            ? "Estimado(a) arrendatario(a),\n\nLe recordamos cordialmente que se aproxima la fecha límite de pago correspondiente al canon de arrendamiento de su inmueble en Nolasco Rent. Agradecemos gestionar su abono oportunamente para mantener su cuenta al día y evitar recargos contractuales por mora.\n\nSi ya realizó su pago, por favor ignore este mensaje o adjúntenos el comprobante respectivo.\n\nCordialmente,\nAdministración Nolasco Rent"
                            : "Dear Tenant,\n\nThis is a friendly reminder that your upcoming rent payment deadline for your property at Nolasco Rent is approaching. Please ensure your payment is made on or before the due date to maintain your account in good standing and avoid contractual late fees.\n\nIf you have already submitted payment, please disregard this notice.\n\nBest regards,\nNolasco Rent Management";
                    } else if (type === 'overdue') {
                        this.subject = isEs 
                            ? 'Aviso Urgente: No ha Pagado su Renta (Vencido) — Nolasco Rent' 
                            : 'Urgent Notice: Rent Has Not Been Paid (Past Due) — Nolasco Rent';
                        this.message = isEs
                            ? "Estimado(a) arrendatario(a),\n\nLe notificamos formalmente que a la fecha no ha pagado el canon de arrendamiento correspondiente a su inmueble en Nolasco Rent, encontrándose su pago vencido y pendiente de acreditación. Le solicitamos gestionar la regularización inmediata del saldo pendiente a la mayor brevedad para evitar recargos contractuales por mora o acciones de cobranza.\n\nSi ya realizó su pago recientemente, por favor ignore este aviso o remítanos el comprobante respectivo a la brevedad.\n\nAtentamente,\nAdministración Nolasco Rent"
                            : "Dear Tenant,\n\nPlease be advised that our records indicate you have not paid your rent for your property at Nolasco Rent, and your account is now past due. We kindly request that you settle this outstanding balance immediately to avoid contractual late fees or further collection procedures.\n\nIf you have already submitted your payment recently, please disregard this notice or reply with your payment receipt promptly.\n\nSincerely,\nNolasco Rent Management";
                    } else if (type === 'lease') {
                        this.subject = isEs 
                            ? 'Aviso de Renovación de Contrato de Arrendamiento' 
                            : 'Lease Agreement Renewal Notice';
                        this.message = isEs
                            ? "Estimado(a) arrendatario(a),\n\nNos comunicamos con usted con relación a la proximidad del vencimiento de su contrato de arrendamiento. Nos complacería conversar con usted sobre las condiciones para su renovación por un nuevo período.\n\nPor favor contáctenos a la brevedad para coordinar la formalización de la respectiva adenda o contrato.\n\nAtentamente,\nAdministración Inmobiliaria"
                            : "Dear Tenant,\n\nWe are writing to you regarding the upcoming expiration of your lease agreement. We would welcome the opportunity to discuss renewal terms for a new period.\n\nPlease contact our office at your convenience to coordinate renewal details.\n\nSincerely,\nProperty Management";
                    } else if (type === 'maintenance') {
                        this.subject = isEs 
                            ? 'Notificación de Mantenimiento e Inspección Técnica' 
                            : 'Scheduled Property Maintenance & Inspection Notice';
                        this.message = isEs
                            ? "Estimado(a) arrendatario(a),\n\nLe informamos que se ha programado una visita de mantenimiento e inspección técnica en el inmueble durante los próximos días. El personal técnico acudirá debidamente identificado.\n\nAgradecemos facilitar el acceso o notificarnos en caso de requerir coordinar un horario específico.\n\nGracias por su colaboración."
                            : "Dear Tenant,\n\nPlease be advised that scheduled maintenance and technical inspection will be conducted at the property in the coming days. Technicians will be properly badged.\n\nPlease ensure access or notify us if a schedule adjustment is required.\n\nThank you for your cooperation.";
                    } else {
                        this.subject = '';
                        this.message = '';
                    }
                }
            };
        }

        document.addEventListener('DOMContentLoaded', function(){
            // Live clock formatted via Moment.js
            if (window.moment) {
                const el = document.getElementById('dash-moment');
                if (el) el.textContent = window.moment().format('LLLL');

                const headerEl = document.getElementById('dash-moment-header');
                if (headerEl) headerEl.textContent = window.moment().format('LT · ll');

                document.querySelectorAll('.moment-from').forEach(e => {
                    if (e.dataset.date) {
                        e.textContent = window.moment(e.dataset.date).fromNow();
                    }
                });
            }

            // Select2 + jQuery UI Datepicker initialization
            if (window.$ && window.$.fn && window.$.fn.select2) {
                window.$('.select2-dash').select2({ width: '100%' });
                window.$('#dash-date').datepicker({ dateFormat: 'yy-mm-dd' });

                window.$('#dash-apply').on('click', function(){
                    const filter = window.$('#dash-filter').val();
                    const date = window.$('#dash-date').val();
                    if (window.Swal) {
                        window.Swal.fire({
                            icon: 'success',
                            title: 'Filtro Aplicado',
                            text: `Estado: ${filter} — Fecha: ${date || 'Todas'}`,
                            confirmButtonColor: '#4f46e5',
                            timer: 2000
                        });
                    }
                });
            }

            // Odometer animation
            setTimeout(() => {
                const set = (id, val) => {
                    const e = document.getElementById(id);
                    if (e) e.innerHTML = val;
                };
                set('odometer-props', {{ (int)$totalProperties }});
                set('odometer-leases', {{ (int)$activeLeases }});
                set('odometer-tenants', {{ (int)$tenants }});
                set('odometer-overdue', {{ (int)$overduePayments }});
                set('odometer-pending', {{ (int)$pendingPayments }});
                set('odometer-docs', {{ (int)$documentsCount }});
                set('odometer-maint', {{ (int)$openMaintenance }});
            }, 300);
        });
    </script>
</x-app-layout>
