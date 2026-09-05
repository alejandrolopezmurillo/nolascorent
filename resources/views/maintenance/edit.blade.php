<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-pen-to-square text-amber-600 me-2"></i> Editar Incidencia Técnica #{{ $maintenanceRequest->id }}
                </h2>
                <p class="text-muted small mb-0">{{ $maintenanceRequest->property->name ?? 'Inmueble' }} · {{ $maintenanceRequest->tenant->full_name ?? 'Inquilino' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('maintenance.show', $maintenanceRequest) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-2xs">
                    <i class="fa-solid fa-eye me-1"></i> <span x-text="currentLang === 'es' ? 'Ver Ficha' : 'View Details'">Ver Ficha</span>
                </a>
                <a href="{{ route('maintenance.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="bg-white rounded-4 border shadow-sm overflow-hidden mb-4">
            <div class="p-4 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #d97706 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center text-white fs-4">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>
                    <div>
                        <h4 class="heading-font fw-bold text-white mb-0">{{ $maintenanceRequest->title }}</h4>
                        <p class="small text-white-50 mb-0">Reportado el {{ $maintenanceRequest->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Property & Tenant Association Info -->
            <div class="p-4 bg-light bg-opacity-50 border-bottom">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded-3 border">
                            <span class="text-muted small d-block mb-1">Inmueble Afectado:</span>
                            <strong class="text-dark">{{ $maintenanceRequest->property->name ?? '—' }}</strong>
                            <p class="text-muted small mb-0">{{ $maintenanceRequest->property->address }}, {{ $maintenanceRequest->property->city }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded-3 border">
                            <span class="text-muted small d-block mb-1">Arrendatario / Solicitante:</span>
                            <strong class="text-dark">{{ $maintenanceRequest->tenant->full_name ?? '—' }}</strong>
                            <p class="text-muted small mb-0">{{ $maintenanceRequest->tenant->email }} · {{ $maintenanceRequest->tenant->phone ?? 'Sin teléfono' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <form method="POST" action="{{ route('maintenance.update', $maintenanceRequest) }}" class="p-4 p-md-5">
                @csrf
                @method('PATCH')

                <div class="row g-4 mb-4">
                    <!-- Título -->
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-heading text-indigo-600 me-1"></i> Título de la Incidencia *
                        </label>
                        <input type="text" name="title" value="{{ old('title', $maintenanceRequest->title) }}" class="form-control rounded-3" required>
                    </div>

                    <!-- Estado -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-circle-check text-emerald-600 me-1"></i> Estado Operativo *
                        </label>
                        <select name="status" class="form-select rounded-3" required>
                            <option value="open" @selected(old('status', $maintenanceRequest->status) === 'open')>Pendiente / Abierto</option>
                            <option value="in_progress" @selected(old('status', $maintenanceRequest->status) === 'in_progress')>En Curso / Asignado</option>
                            <option value="completed" @selected(old('status', $maintenanceRequest->status) === 'completed')>Completado / Resuelto</option>
                            <option value="closed" @selected(old('status', $maintenanceRequest->status) === 'closed')>Cerrado Definitivamente</option>
                        </select>
                    </div>

                    <!-- Prioridad -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-triangle-exclamation text-amber-600 me-1"></i> Nivel de Prioridad *
                        </label>
                        <select name="priority" class="form-select rounded-3" required>
                            <option value="low" @selected(old('priority', $maintenanceRequest->priority) === 'low')>Baja (Atención Regular)</option>
                            <option value="medium" @selected(old('priority', $maintenanceRequest->priority) === 'medium')>Media (Prioridad Estándar)</option>
                            <option value="high" @selected(old('priority', $maintenanceRequest->priority) === 'high')>Alta (Urgente)</option>
                            <option value="emergency" @selected(old('priority', $maintenanceRequest->priority) === 'emergency')>Emergencia Crítica (Inmediata)</option>
                        </select>
                    </div>

                    <!-- Descripción Detallada -->
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-align-left text-slate-500 me-1"></i> Descripción de la Falla y Acciones Técnicas
                        </label>
                        <textarea name="description" rows="5" class="form-control rounded-3" required>{{ old('description', $maintenanceRequest->description) }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('maintenance.index') }}" class="btn btn-light rounded-pill px-4">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1.5"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
