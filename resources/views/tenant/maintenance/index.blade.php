<x-guest-layout :fullWidth="true">
    <div class="max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="heading-font fw-bold fs-3 text-dark mb-0">
                    <i class="fa-solid fa-screwdriver-wrench text-amber-600 me-2"></i> Solicitudes de Mantenimiento
                </h2>
                <p class="text-muted small mb-0">Historial y estado de reportes técnicos de {{ $tenant->full_name }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs" style="background: #4f46e5; border-color: #4f46e5;">
                    <i class="fa-solid fa-plus me-1"></i> Nueva Solicitud
                </a>
                <a href="{{ route('tenant.portal', $tenant->access_token) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> Volver al Portal
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4">Incidencia / Título</th>
                            <th>Propiedad</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th class="text-end pe-4">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark heading-font">{{ $req->title }}</div>
                                    <div class="small text-muted" style="font-size: 0.75rem;">Reportado el {{ $req->created_at->format('d/m/Y H:i') }}</div>
                                </td>
                                <td>
                                    <span class="small fw-medium text-dark">
                                        <i class="fa-solid fa-building text-slate-400 me-1"></i> {{ $req->property->name ?? 'Inmueble' }}
                                    </span>
                                </td>
                                <td>
                                    @if($req->priority === 'high' || $req->priority === 'urgent')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fee2e2; border: 1px solid #fca5a5; color: #000000 !important; font-weight: 700; font-size: 0.7rem;">
                                            {{ ucfirst($req->priority) }}
                                        </span>
                                    @elseif($req->priority === 'medium')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700; font-size: 0.7rem;">
                                            Media
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #000000 !important; font-weight: 700; font-size: 0.7rem;">
                                            Baja
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($req->status === 'completed' || $req->status === 'resolved')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #000000 !important; font-weight: 700; font-size: 0.7rem;">
                                            <i class="fa-solid fa-circle-check me-1 text-emerald-600"></i> Resuelto
                                        </span>
                                    @elseif($req->status === 'in_progress')
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #e0f2fe; border: 1px solid #7dd3fc; color: #000000 !important; font-weight: 700; font-size: 0.7rem;">
                                            <i class="fa-solid fa-person-digging me-1 text-sky-600"></i> En Proceso
                                        </span>
                                    @else
                                        <span class="badge rounded-pill px-2.5 py-1 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700; font-size: 0.7rem;">
                                            <i class="fa-solid fa-clock me-1 text-amber-600"></i> Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('tenant.maintenance.show', [$tenant->access_token, $req]) }}" class="btn btn-sm btn-light border rounded-pill px-3 shadow-2xs" style="font-size: 0.75rem;">
                                        <i class="fa-solid fa-eye me-1"></i> Ver Detalle
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-clipboard-check fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold">No tienes solicitudes de mantenimiento registradas.</p>
                                    <a href="{{ route('tenant.maintenance.create', $tenant->access_token) }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;">
                                        Crear Primera Solicitud
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="p-3 border-top">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>
    </div>
</x-guest-layout>
