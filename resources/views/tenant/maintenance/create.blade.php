<x-guest-layout :fullWidth="true">
    <div style="max-width: 820px; margin: 0 auto; padding: 2rem 1.25rem 5rem;">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #fffbeb, #fef3c7); display: flex; align-items: center; justify-content: center; border: 1px solid #fde68a;">
                        <i class="fa-solid fa-screwdriver-wrench" style="color: #d97706; font-size: 0.9rem;"></i>
                    </div>
                    <h2 class="heading-font fw-bold mb-0" style="color: #0f172a; font-size: 1.4rem;">
                        <x-tr es="Radicar Solicitud de Mantenimiento" en="Submit a maintenance request" />
                    </h2>
                </div>
                <p class="small mb-0" style="color: #94a3b8; margin-left: 44px;"><x-tr es="Envía un reporte de incidencia a la administración" en="Report a problem to management" /></p>
            </div>
            <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}"
               class="btn btn-sm rounded-pill px-3 fw-semibold"
               style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: 0.8rem;">
                <i class="fa-solid fa-arrow-left me-1"></i> <x-tr es="Volver al Listado" en="Back to list" />
            </a>
        </div>

        <!-- Form Card -->
        <div class="rounded-4 overflow-hidden" style="background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 8px 30px rgba(15,23,42,0.08);">

            <!-- Form Card Header Strip -->
            <div style="height: 4px; background: linear-gradient(90deg, #f59e0b, #d97706, #f59e0b); background-size: 200% 100%;"></div>

            <div class="p-4 p-md-5">
                <form method="POST" action="{{ route('tenant.maintenance.store', $tenant->access_token) }}">
                    @csrf
                    <div class="row g-4">

                        <!-- Property -->
                        <div class="col-12">
                            <label class="form-label fw-bold small" style="color: #0f172a;">
                                <x-tr es="Inmueble Afectado" en="Property" /> <span style="color: #ef4444;">*</span>
                            </label>
                            <select name="property_id" class="form-select rounded-3" required
                                    style="border: 1.5px solid #e2e8f0; padding: 11px 14px; font-size: 0.9rem; transition: all 0.2s; outline: none;"
                                    onfocus="this.style.borderColor='#12343b'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)'"
                                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                <option value="" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Select the property\u2026' : 'Selecciona el inmueble...'">Selecciona el inmueble...</option>
                                @foreach($leases as $lease)
                                    <option value="{{ $lease->property->id }}">
                                        {{ $lease->property->name }} — {{ $lease->property->address }}, {{ $lease->property->city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Title -->
                        <div class="col-md-8">
                            <label class="form-label fw-bold small" style="color: #0f172a;">
                                <x-tr es="Título o Resumen de la Incidencia" en="Title or short summary" /> <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="title" class="form-control rounded-3" required
                                   placeholder="Ej: Fuga en grifo de cocina o falla en cerrojo" :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'E.g. leaking kitchen faucet or broken lock' : 'Ej: Fuga en grifo de cocina o falla en cerrojo'"
                                   style="border: 1.5px solid #e2e8f0; padding: 11px 14px; font-size: 0.9rem; transition: all 0.2s;"
                                   onfocus="this.style.borderColor='#12343b'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)'"
                                   onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                        </div>

                        <!-- Priority -->
                        <div class="col-md-4">
                            <label class="form-label fw-bold small" style="color: #0f172a;">
                                <x-tr es="Nivel de Prioridad" en="Priority" /> <span style="color: #ef4444;">*</span>
                            </label>
                            <div class="d-flex flex-column gap-2 mt-1">
                                @php
                                    $priorities = [
                                        'low' => ['label' => 'Baja', 'icon' => '○', 'bg' => '#f1f5f9', 'border' => '#e2e8f0', 'color' => '#64748b'],
                                        'medium' => ['label' => 'Media', 'icon' => '●', 'bg' => '#fffbeb', 'border' => '#fde68a', 'color' => '#92400e'],
                                        'high' => ['label' => 'Alta', 'icon' => '⚠', 'bg' => '#fff7ed', 'border' => '#fed7aa', 'color' => '#c2410c'],
                                        'emergency' => ['label' => 'Emergencia', 'icon' => '🚨', 'bg' => '#fff1f2', 'border' => '#fecdd3', 'color' => '#be123c'],
                                    ];
                                @endphp
                                <select name="priority" class="form-select rounded-3" required
                                        style="border: 1.5px solid #e2e8f0; padding: 11px 14px; font-size: 0.9rem; transition: all 0.2s;"
                                        onfocus="this.style.borderColor='#12343b'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)'"
                                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                    <option value="low" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? '\u25cb Low' : '\u25cb Baja'">○ Baja</option>
                                    <option value="medium" selected x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? '\u25cf Medium' : '\u25cf Media'">● Media</option>
                                    <option value="high" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? '\u26a0 High' : '\u26a0 Alta'">⚠ Alta</option>
                                    <option value="emergency" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? '\ud83d\udea8 Emergency' : '\ud83d\udea8 Emergencia Urgente'">🚨 Emergencia Urgente</option>
                                </select>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label class="form-label fw-bold small" style="color: #0f172a;">
                                <x-tr es="Descripción Detallada" en="Detailed description" /> <span style="color: #ef4444;">*</span>
                            </label>
                            <textarea name="description" rows="4" class="form-control rounded-3" required
                                      placeholder="Describe la incidencia, ubicación específica y cualquier observación relevante para el equipo técnico..." :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Describe the problem, where it is, and anything the repair team should know…' : 'Describe la incidencia, ubicación específica y cualquier observación relevante para el equipo técnico...'"
                                      style="border: 1.5px solid #e2e8f0; padding: 11px 14px; font-size: 0.9rem; transition: all 0.2s; resize: vertical;"
                                      onfocus="this.style.borderColor='#12343b'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)'"
                                      onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"></textarea>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-4" style="border-top: 1px solid #f1f5f9;">
                        <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}"
                           class="btn rounded-pill px-4 fw-semibold"
                           style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: 0.85rem;">
                            <x-tr es="Cancelar" en="Cancel" />
                        </a>
                        <button type="submit"
                                class="btn rounded-pill px-5 fw-bold text-white d-inline-flex align-items-center gap-2"
                                style="background: linear-gradient(135deg, #12343b 0%, #3d736c 100%); border: none; font-size: 0.85rem; box-shadow: 0 4px 14px rgba(79,70,229,0.35); transition: all 0.2s;"
                                onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 20px rgba(79,70,229,0.45)'"
                                onmouseout="this.style.transform=''; this.style.boxShadow='0 4px 14px rgba(79,70,229,0.35)'">
                            <i class="fa-solid fa-paper-plane"></i> <x-tr es="Enviar Solicitud" en="Send request" />
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
