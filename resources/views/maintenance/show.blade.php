<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-screwdriver-wrench text-amber-600 me-2"></i> {{ $maintenanceRequest->title }}
                </h2>
                <p class="text-muted small mb-0">Incidencia técnica #{{ $maintenanceRequest->id }} · {{ $maintenanceRequest->property->name ?? 'Inmueble' }}</p>
            </div>
            <a href="{{ route('maintenance.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5 mb-4">
            <!-- Header Badges -->
            <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4 flex-wrap gap-2">
                <div>
                    <h4 class="heading-font fw-bold text-dark mb-1">{{ $maintenanceRequest->title }}</h4>
                    <span class="text-muted small">Reportado el {{ $maintenanceRequest->created_at->format('d/m/Y H:i') }}</span>
                </div>

                <div class="d-flex gap-2">
                    <span class="badge rounded-pill px-3 py-1.5 small" style="background: #fef3c7; border: 1px solid #fde68a; color: #000000 !important; font-weight: 700;">
                        Prioridad: {{ ucfirst($maintenanceRequest->priority) }}
                    </span>
                    <span class="badge rounded-pill px-3 py-1.5 small" style="background: #e0f2fe; border: 1px solid #7dd3fc; color: #000000 !important; font-weight: 700;">
                        Estado: {{ ucfirst(str_replace('_', ' ', $maintenanceRequest->status)) }}
                    </span>
                </div>
            </div>

            <!-- Property & Tenant Association -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border h-100">
                        <span class="text-muted small d-block mb-1">Inmueble Afectado:</span>
                        <h6 class="fw-bold text-dark mb-1">{{ $maintenanceRequest->property->name ?? '—' }}</h6>
                        <p class="text-muted small mb-0">{{ $maintenanceRequest->property->address }}, {{ $maintenanceRequest->property->city }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border h-100">
                        <span class="text-muted small d-block mb-1">Arrendatario / Solicitante:</span>
                        <h6 class="fw-bold text-dark mb-1">{{ $maintenanceRequest->tenant->full_name ?? '—' }}</h6>
                        <p class="text-muted small mb-0">{{ $maintenanceRequest->tenant->email }} · {{ $maintenanceRequest->tenant->phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <h6 class="fw-bold text-dark small text-uppercase tracking-wider mb-2">Descripción de la Falla Técnica</h6>
                <div class="p-3.5 bg-light rounded-3 border text-dark" style="line-height: 1.6;">
                    {{ $maintenanceRequest->description }}
                </div>
            </div>

            <!-- Update Status & Priority Form -->
            <div class="p-4 rounded-3 border bg-light bg-opacity-60 mb-4">
                <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-indigo-600"></i> Gestión Operativa y Cuadrilla Técnica
                </h6>

                <form method="POST" action="{{ route('maintenance.update', $maintenanceRequest) }}">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-dark">Actualizar Estado</label>
                            <select name="status" class="form-select rounded-3">
                                @foreach(['open' => 'Pendiente / Abierto', 'in_progress' => 'En Curso / Asignado', 'completed' => 'Completado / Resuelto', 'closed' => 'Cerrado'] as $key => $label)
                                    <option value="{{ $key }}" @selected($maintenanceRequest->status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-dark">Nivel de Prioridad</label>
                            <select name="priority" class="form-select rounded-3">
                                @foreach(['low' => 'Baja', 'medium' => 'Media', 'high' => 'Alta', 'emergency' => 'Emergencia Urgente'] as $pk => $pl)
                                    <option value="{{ $pk }}" @selected($maintenanceRequest->priority === $pk)>{{ $pl }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary rounded-3 w-100" style="background: #4f46e5; border-color: #4f46e5;">
                                <i class="fa-solid fa-check me-1"></i> Actualizar
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <form method="POST" action="{{ route('maintenance.destroy', $maintenanceRequest) }}" onsubmit="return confirm('¿Confirmas eliminar esta solicitud técnica?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="fa-solid fa-trash me-1"></i> Eliminar Incidencia
                    </button>
                </form>

                <a href="{{ route('maintenance.index') }}" class="btn btn-sm btn-light border rounded-pill px-3">
                    ← Volver al Listado
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
