<x-guest-layout :fullWidth="true">
    <div style="max-width: 1100px; margin: 0 auto; padding: 2rem 1.25rem 5rem;">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #fffbeb, #fef3c7); display: flex; align-items: center; justify-content: center; border: 1px solid #fde68a;">
                        <i class="fa-solid fa-screwdriver-wrench" style="color: #d97706; font-size: 0.9rem;"></i>
                    </div>
                    <h2 class="heading-font fw-bold mb-0" style="color: #0f172a; font-size: 1.4rem;">
                        <x-tr es="Solicitudes de Mantenimiento" en="Maintenance requests" />
                    </h2>
                </div>
                <p class="small mb-0" style="color: #94a3b8; margin-left: 44px;"><x-tr es="Historial y estado de reportes técnicos de" en="History and status of requests for" /> {{ $tenant->full_name }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}"
                   class="btn btn-sm rounded-pill px-3 fw-bold text-white d-inline-flex align-items-center gap-1"
                   style="background: linear-gradient(135deg, #12343b, #3d736c); border: none; font-size: 0.8rem; box-shadow: 0 3px 10px rgba(79,70,229,0.3);">
                    <i class="fa-solid fa-plus"></i> <x-tr es="Nueva Solicitud" en="New request" />
                </a>
                <a href="{{ route('tenant.portal', $tenant->access_token) }}"
                   class="btn btn-sm rounded-pill px-3 fw-semibold"
                   style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: 0.8rem;">
                    <i class="fa-solid fa-arrow-left me-1"></i> <x-tr es="Volver al Portal" en="Back to portal" />
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-dismissible fade show rounded-3 mb-4" role="alert"
                 style="background: #f0fdf4; border: 1px solid #a7f3d0; border-left: 4px solid #10b981; color: #065f46;">
                <i class="fa-solid fa-circle-check me-2 text-emerald-600"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Stats Summary -->
        @php
            $statusCounts = $tenant->maintenanceRequests()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
            $openReqs = (int) ($statusCounts['open'] ?? 0);
            $inProgressReqs = (int) ($statusCounts['in_progress'] ?? 0);
            $resolvedReqs = (int) ($statusCounts['completed'] ?? 0) + (int) ($statusCounts['closed'] ?? 0);
        @endphp
        <div class="nr-card mb-4">
            <div class="nr-summary is-4">
                <div>
                    <span class="nr-label" x-text="lang === 'es' ? 'Total' : 'Total'">Total</span>
                    <div class="nr-num">{{ $requests->total() }}</div>
                </div>
                <div>
                    <span class="nr-label" x-text="lang === 'es' ? 'Abiertas' : 'Open'">Abiertas</span>
                    <div class="nr-num" style="color: var(--nr-warn);">{{ $openReqs }}</div>
                </div>
                <div>
                    <span class="nr-label" x-text="lang === 'es' ? 'En proceso' : 'In progress'">En proceso</span>
                    <div class="nr-num" style="color: var(--nr-brand);">{{ $inProgressReqs }}</div>
                </div>
                <div>
                    <span class="nr-label" x-text="lang === 'es' ? 'Resueltas' : 'Resolved'">Resueltas</span>
                    <div class="nr-num" style="color: var(--nr-ok);">{{ $resolvedReqs }}</div>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="rounded-4 overflow-hidden" style="background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15,23,42,0.06);">
            <div class="table-responsive">
                <table class="table align-middle mb-0 nr-stack" style="font-size: 0.85rem;">
                    <thead style="background: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                        <tr style="color: #94a3b8; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em;">
                            <th class="ps-4 py-3 fw-semibold"><x-tr es="Incidencia" en="Request" /></th>
                            <th class="py-3 fw-semibold"><x-tr es="Propiedad" en="Property" /></th>
                            <th class="py-3 fw-semibold"><x-tr es="Prioridad" en="Priority" /></th>
                            <th class="py-3 fw-semibold"><x-tr es="Estado" en="Status" /></th>
                            <th class="py-3 fw-semibold text-end pe-4"><x-tr es="Acción" en="Action" /></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr style="border-bottom: 1px solid #f8fafc; transition: background 0.15s;"
                                onmouseover="this.style.background='#fafbff'"
                                onmouseout="this.style.background=''">
                                <td class="ps-4 py-3">
                                    <div class="fw-bold heading-font" style="color: #0f172a; font-size: 0.9rem;">{{ $req->title }}</div>
                                    <div style="font-size: 0.72rem; color: #94a3b8;"><x-tr es="Radicado" en="Submitted" /> {{ $req->created_at->format('m/d/Y H:i') }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="small fw-medium" style="color: #475569;">
                                        <i class="fa-solid fa-building me-1" style="color: #94a3b8;"></i>{{ $req->property->name ?? 'Inmueble' }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <x-status-chip kind="priority" :value="$req->priority" short />
                                </td>
                                <td class="py-3">
                                    <x-status-chip kind="maintenance" :value="$req->status" />
                                </td>
                                <td class="py-3 text-end pe-4">
                                    <a href="{{ route('tenant.maintenance.show', [$tenant->access_token, $req]) }}"
                                       class="btn btn-sm rounded-pill px-3 fw-semibold"
                                       style="background: #0f172a; color: #fff; border: none; font-size: 0.75rem; transition: all 0.2s;"
                                       onmouseover="this.style.background='#12343b'"
                                       onmouseout="this.style.background='#0f172a'">
                                        <i class="fa-solid fa-eye me-1"></i><x-tr es="Ver Detalle" en="View details" />
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div style="width: 64px; height: 64px; border-radius: 20px; background: #f0fdf4; border: 2px dashed #a7f3d0; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
                                        <i class="fa-solid fa-clipboard-check" style="color: #10b981; font-size: 1.5rem;"></i>
                                    </div>
                                    <p class="mb-2 fw-semibold" style="color: #64748b;"><x-tr es="Sin solicitudes de mantenimiento registradas." en="No maintenance requests yet." /></p>
                                    <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}"
                                       class="btn btn-sm rounded-pill px-4 fw-bold text-white"
                                       style="background: linear-gradient(135deg, #12343b, #3d736c); border: none; font-size: 0.8rem;">
                                        <i class="fa-solid fa-plus me-1"></i><x-tr es="Crear Primera Solicitud" en="Create first request" />
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="p-4" style="border-top: 1px solid #f1f5f9;">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</x-guest-layout>
