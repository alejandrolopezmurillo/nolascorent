<x-guest-layout :fullWidth="true">
    <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="heading-font fw-bold fs-3 text-dark mb-0">
                    <i class="fa-solid fa-screwdriver-wrench text-amber-600 me-2"></i> {{ $maintenanceRequest->title }}
                </h2>
                <p class="text-muted small mb-0">Seguimiento de la solicitud de mantenimiento #{{ $maintenanceRequest->id }}</p>
            </div>
            <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Volver
            </a>
        </div>

        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom flex-wrap gap-2">
                <div>
                    <span class="small text-muted d-block">Inmueble:</span>
                    <strong class="text-dark fs-6">{{ $maintenanceRequest->property->name ?? 'Propiedad' }}</strong>
                </div>

                <div class="d-flex gap-2">
                    <span class="badge rounded-pill px-3 py-1.5 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;">
                        Prioridad: {{ ucfirst($maintenanceRequest->priority) }}
                    </span>
                    <span class="badge rounded-pill px-3 py-1.5 small" style="background: #e0f2fe; border: 1px solid #7dd3fc; color: #000000 !important; font-weight: 700;">
                        Estado: {{ ucfirst($maintenanceRequest->status) }}
                    </span>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark small text-uppercase tracking-wider mb-2">Detalle de la Incidencia</h6>
                <div class="p-3 bg-light rounded-3 border text-dark" style="line-height: 1.6;">
                    {{ $maintenanceRequest->description }}
                </div>
            </div>

            <div class="pt-3 border-top d-flex justify-content-between align-items-center text-muted small">
                <span><i class="fa-regular fa-clock me-1"></i> Radicado el {{ $maintenanceRequest->created_at->format('d/m/Y H:i') }}</span>
                <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="btn btn-sm btn-light border rounded-pill px-3">
                    ← Volver a Solicitudes
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
