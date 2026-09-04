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
                        Solicitudes de Mantenimiento
                    </h2>
                </div>
                <p class="small mb-0" style="color: #94a3b8; margin-left: 44px;">Historial y estado de reportes técnicos de {{ $tenant->full_name }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}"
                   class="btn btn-sm rounded-pill px-3 fw-bold text-white d-inline-flex align-items-center gap-1"
                   style="background: linear-gradient(135deg, #4f46e5, #6366f1); border: none; font-size: 0.8rem; box-shadow: 0 3px 10px rgba(79,70,229,0.3);">
                    <i class="fa-solid fa-plus"></i> Nueva Solicitud
                </a>
                <a href="{{ route('tenant.portal', $tenant->access_token) }}"
                   class="btn btn-sm rounded-pill px-3 fw-semibold"
                   style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: 0.8rem;">
                    <i class="fa-solid fa-arrow-left me-1"></i> Volver al Portal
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
            $totalReqs = $requests->total();
            $pendingReqs = $requests->getCollection()->where('status', 'pending')->count();
            $inProgressReqs = $requests->getCollection()->where('status', 'in_progress')->count();
            $resolvedReqs = $requests->getCollection()->whereIn('status', ['completed', 'resolved'])->count();
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="rounded-3 p-3 text-center" style="background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(15,23,42,0.04);">
                    <div class="fw-bold fs-4" style="color: #0f172a;">{{ $requests->total() }}</div>
                    <div style="font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Total</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="rounded-3 p-3 text-center" style="background: #fffbeb; border: 1px solid #fde68a; box-shadow: 0 2px 8px rgba(245,158,11,0.06);">
                    <div class="fw-bold fs-4" style="color: #92400e;">{{ $pendingReqs }}</div>
                    <div style="font-size: 0.72rem; color: #d97706; text-transform: uppercase; letter-spacing: 0.05em;">Pendientes</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="rounded-3 p-3 text-center" style="background: #eff6ff; border: 1px solid #bfdbfe; box-shadow: 0 2px 8px rgba(59,130,246,0.06);">
                    <div class="fw-bold fs-4" style="color: #1e40af;">{{ $inProgressReqs }}</div>
                    <div style="font-size: 0.72rem; color: #3b82f6; text-transform: uppercase; letter-spacing: 0.05em;">En Proceso</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="rounded-3 p-3 text-center" style="background: #f0fdf4; border: 1px solid #a7f3d0; box-shadow: 0 2px 8px rgba(16,185,129,0.06);">
                    <div class="fw-bold fs-4" style="color: #065f46;">{{ $resolvedReqs }}</div>
                    <div style="font-size: 0.72rem; color: #10b981; text-transform: uppercase; letter-spacing: 0.05em;">Resueltos</div>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="rounded-4 overflow-hidden" style="background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15,23,42,0.06);">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="font-size: 0.85rem;">
                    <thead style="background: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                        <tr style="color: #94a3b8; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em;">
                            <th class="ps-4 py-3 fw-semibold">Incidencia</th>
                            <th class="py-3 fw-semibold">Propiedad</th>
                            <th class="py-3 fw-semibold">Prioridad</th>
                            <th class="py-3 fw-semibold">Estado</th>
                            <th class="py-3 fw-semibold text-end pe-4">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr style="border-bottom: 1px solid #f8fafc; transition: background 0.15s;"
                                onmouseover="this.style.background='#fafbff'"
                                onmouseout="this.style.background=''">
                                <td class="ps-4 py-3">
                                    <div class="fw-bold heading-font" style="color: #0f172a; font-size: 0.9rem;">{{ $req->title }}</div>
                                    <div style="font-size: 0.72rem; color: #94a3b8;">Radicado {{ $req->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="small fw-medium" style="color: #475569;">
                                        <i class="fa-solid fa-building me-1" style="color: #94a3b8;"></i>{{ $req->property->name ?? 'Inmueble' }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    @if($req->priority === 'emergency')
                                        <span class="rounded-pill fw-bold" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; font-size: 0.68rem; padding: 3px 8px;">🚨 Emergencia</span>
                                    @elseif($req->priority === 'high' || $req->priority === 'urgent')
                                        <span class="rounded-pill fw-bold" style="background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; font-size: 0.68rem; padding: 3px 8px;">⚠ Alta</span>
                                    @elseif($req->priority === 'medium')
                                        <span class="rounded-pill fw-bold" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 0.68rem; padding: 3px 8px;">● Media</span>
                                    @else
                                        <span class="rounded-pill fw-bold" style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: 0.68rem; padding: 3px 8px;">○ Baja</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @if($req->status === 'completed' || $req->status === 'resolved')
                                        <span class="rounded-pill fw-bold" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.68rem; padding: 3px 8px;">
                                            <i class="fa-solid fa-circle-check me-1" style="color: #10b981;"></i>Resuelto
                                        </span>
                                    @elseif($req->status === 'in_progress')
                                        <span class="rounded-pill fw-bold" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; font-size: 0.68rem; padding: 3px 8px;">
                                            <i class="fa-solid fa-person-digging me-1" style="color: #3b82f6;"></i>En Proceso
                                        </span>
                                    @else
                                        <span class="rounded-pill fw-bold" style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 0.68rem; padding: 3px 8px;">
                                            <i class="fa-solid fa-clock me-1" style="color: #f59e0b;"></i>Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 text-end pe-4">
                                    <a href="{{ route('tenant.maintenance.show', [$tenant->access_token, $req]) }}"
                                       class="btn btn-sm rounded-pill px-3 fw-semibold"
                                       style="background: #0f172a; color: #fff; border: none; font-size: 0.75rem; transition: all 0.2s;"
                                       onmouseover="this.style.background='#4f46e5'"
                                       onmouseout="this.style.background='#0f172a'">
                                        <i class="fa-solid fa-eye me-1"></i>Ver Detalle
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div style="width: 64px; height: 64px; border-radius: 20px; background: #f0fdf4; border: 2px dashed #a7f3d0; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
                                        <i class="fa-solid fa-clipboard-check" style="color: #10b981; font-size: 1.5rem;"></i>
                                    </div>
                                    <p class="mb-2 fw-semibold" style="color: #64748b;">Sin solicitudes de mantenimiento registradas.</p>
                                    <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}"
                                       class="btn btn-sm rounded-pill px-4 fw-bold text-white"
                                       style="background: linear-gradient(135deg, #4f46e5, #6366f1); border: none; font-size: 0.8rem;">
                                        <i class="fa-solid fa-plus me-1"></i>Crear Primera Solicitud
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
