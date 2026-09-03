<x-guest-layout :fullWidth="true">
    <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="heading-font fw-bold fs-3 text-dark mb-0">
                    <i class="fa-solid fa-screwdriver-wrench text-amber-600 me-2"></i> Radicar Solicitud de Mantenimiento
                </h2>
                <p class="text-muted small mb-0">Envía un reporte de incidencia a la administración corporativa</p>
            </div>
            <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Volver al Listado
            </a>
        </div>

        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('tenant.maintenance.store', $tenant->access_token) }}">
                @csrf
                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Inmueble Afectado <span class="text-danger">*</span></label>
                        <select name="property_id" class="form-select rounded-3" required>
                            <option value="">Selecciona el inmueble...</option>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->property->id }}">
                                    {{ $lease->property->name }} — {{ $lease->property->address }}, {{ $lease->property->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-bold small text-dark">Título o Resumen de la Incidencia <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control rounded-3" placeholder="Ej: Fuga en grifo de cocina o falla en cerrojo" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark">Nivel de Prioridad <span class="text-danger">*</span></label>
                        <select name="priority" class="form-select rounded-3" required>
                            <option value="low">Baja</option>
                            <option value="medium" selected>Media</option>
                            <option value="high">Alta</option>
                            <option value="emergency">Emergencia Urgente</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Descripción Detallada <span class="text-danger">*</span></label>
                        <textarea name="description" rows="4" class="form-control rounded-3" placeholder="Describe la incidencia, ubicación específica y cualquier observación relevante para el equipo técnico..." required></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}" class="btn btn-light border px-4 rounded-3">
                        Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-paper-plane me-1"></i> Enviar Solicitud
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
