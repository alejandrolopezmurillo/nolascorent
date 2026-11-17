<x-guest-layout :fullWidth="true">
    <div style="max-width: 820px; margin: 0 auto; padding: 2rem 1.25rem 5rem;">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <div style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #94a3b8; margin-bottom: 4px;">
                    <x-tr es="Solicitud #" en="Request #" />{{ $maintenanceRequest->id }}
                </div>
                <h2 class="heading-font fw-bold mb-0" style="color: #0f172a; font-size: 1.4rem;">
                    {{ $maintenanceRequest->title }}
                </h2>
                <p class="small mb-0 mt-1" style="color: #94a3b8;">
                    <i class="fa-solid fa-building me-1"></i>{{ $maintenanceRequest->property->name ?? 'Propiedad' }}
                </p>
            </div>
            <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}"
               class="btn btn-sm rounded-pill px-3 fw-semibold"
               style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: 0.8rem;">
                <i class="fa-solid fa-arrow-left me-1"></i> <x-tr es="Volver" en="Back" />
            </a>
        </div>

        <!-- Status Badges -->
        <div class="d-flex gap-2 mb-4 flex-wrap">
            @php
                $priorityConfig = [
                    'emergency' => ['bg' => '#fff1f2', 'border' => '#fecdd3', 'color' => '#be123c', 'icon' => '🚨', 'label' => 'Emergencia'],
                    'high' => ['bg' => '#fff7ed', 'border' => '#fed7aa', 'color' => '#c2410c', 'icon' => '⚠', 'label' => 'Alta'],
                    'medium' => ['bg' => '#fffbeb', 'border' => '#fde68a', 'color' => '#92400e', 'icon' => '●', 'label' => 'Media'],
                    'low' => ['bg' => '#f1f5f9', 'border' => '#e2e8f0', 'color' => '#475569', 'icon' => '○', 'label' => 'Baja'],
                ];
                $pc = $priorityConfig[$maintenanceRequest->priority] ?? $priorityConfig['low'];
                $statusConfig = [
                    'pending' => ['bg' => '#fffbeb', 'border' => '#fde68a', 'color' => '#92400e', 'icon' => 'fa-clock', 'iconColor' => '#f59e0b', 'label' => 'Pendiente'],
                    'in_progress' => ['bg' => '#eff6ff', 'border' => '#bfdbfe', 'color' => '#1e40af', 'icon' => 'fa-person-digging', 'iconColor' => '#3b82f6', 'label' => 'En Proceso'],
                    'completed' => ['bg' => '#ecfdf5', 'border' => '#a7f3d0', 'color' => '#065f46', 'icon' => 'fa-circle-check', 'iconColor' => '#10b981', 'label' => 'Resuelto'],
                    'resolved' => ['bg' => '#ecfdf5', 'border' => '#a7f3d0', 'color' => '#065f46', 'icon' => 'fa-circle-check', 'iconColor' => '#10b981', 'label' => 'Resuelto'],
                ];
                $sc = $statusConfig[$maintenanceRequest->status] ?? $statusConfig['pending'];
            @endphp

            <span class="rounded-pill fw-bold" style="background: {{ $pc['bg'] }}; border: 1px solid {{ $pc['border'] }}; color: {{ $pc['color'] }}; font-size: 0.75rem; padding: 5px 12px;">
                {{ $pc['icon'] }} <x-tr es="Prioridad" en="Priority" /> {{ $pc['label'] }}
            </span>
            <span class="rounded-pill fw-bold" style="background: {{ $sc['bg'] }}; border: 1px solid {{ $sc['border'] }}; color: {{ $sc['color'] }}; font-size: 0.75rem; padding: 5px 12px;">
                <i class="fa-solid {{ $sc['icon'] }} me-1" style="color: {{ $sc['iconColor'] }};"></i>{{ $sc['label'] }}
            </span>
        </div>

        <!-- Timeline Visual -->
        <div class="rounded-4 overflow-hidden mb-4" style="background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15,23,42,0.06);">

            <!-- Top color strip based on status -->
            <div style="height: 4px; background: {{ $maintenanceRequest->status === 'completed' || $maintenanceRequest->status === 'resolved' ? 'linear-gradient(90deg, #10b981, #34d399)' : ($maintenanceRequest->status === 'in_progress' ? 'linear-gradient(90deg, #3b82f6, #60a5fa)' : 'linear-gradient(90deg, #f59e0b, #fcd34d)') }};"></div>

            <div class="p-4 p-md-5">

                <!-- Status Timeline -->
                <div class="mb-4 pb-4" style="border-bottom: 1px solid #f1f5f9;">
                    <h6 class="fw-bold small text-uppercase mb-3" style="color: #94a3b8; letter-spacing: 0.06em;">
                        <i class="fa-solid fa-timeline me-1"></i> <x-tr es="Estado del Proceso" en="Status" />
                    </h6>
                    <div class="d-flex align-items-center gap-0">
                        @php
                            $steps = [
                                ['key' => 'pending', 'label' => 'Radicado', 'icon' => 'fa-file-circle-plus'],
                                ['key' => 'in_progress', 'label' => 'En Proceso', 'icon' => 'fa-person-digging'],
                                ['key' => 'completed', 'label' => 'Resuelto', 'icon' => 'fa-circle-check'],
                            ];
                            $statusOrder = ['pending' => 0, 'in_progress' => 1, 'completed' => 2, 'resolved' => 2];
                            $currentStep = $statusOrder[$maintenanceRequest->status] ?? 0;
                        @endphp
                        @foreach($steps as $idx => $step)
                            @php
                                $stepIdx = $idx;
                                $isDone = $currentStep > $stepIdx;
                                $isCurrent = $currentStep === $stepIdx;
                            @endphp
                            <div class="d-flex flex-column align-items-center" style="min-width: 80px;">
                                <div style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1rem; transition: all 0.3s;
                                    {{ $isDone ? 'background: linear-gradient(135deg, #10b981, #34d399); color: white; box-shadow: 0 4px 10px rgba(16,185,129,0.3);' : ($isCurrent ? 'background: linear-gradient(135deg, #12343b, #3d736c); color: white; box-shadow: 0 4px 10px rgba(79,70,229,0.3);' : 'background: #f1f5f9; color: #cbd5e1;') }}">
                                    <i class="fa-solid {{ $step['icon'] }}"></i>
                                </div>
                                <span style="font-size: 0.65rem; margin-top: 6px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: {{ $isCurrent ? '#12343b' : ($isDone ? '#10b981' : '#cbd5e1') }};">
                                    {{ $step['label'] }}
                                </span>
                            </div>
                            @if($idx < count($steps) - 1)
                                <div style="flex: 1; height: 2px; margin-bottom: 20px; background: {{ $currentStep > $idx ? 'linear-gradient(90deg, #10b981, #34d399)' : '#f1f5f9' }}; transition: all 0.5s;"></div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <h6 class="fw-bold small text-uppercase mb-2" style="color: #94a3b8; letter-spacing: 0.06em;">
                        <i class="fa-solid fa-file-lines me-1"></i> <x-tr es="Detalle de la Incidencia" en="Request details" />
                    </h6>
                    <div class="rounded-3 p-3" style="background: #f8fafc; border: 1px solid #f1f5f9; color: #0f172a; line-height: 1.7; font-size: 0.9rem;">
                        {{ $maintenanceRequest->description }}
                    </div>
                </div>

                <!-- Meta Info -->
                <div class="d-flex justify-content-between align-items-center pt-3 flex-wrap gap-2" style="border-top: 1px solid #f1f5f9; font-size: 0.8rem; color: #94a3b8;">
                    <div class="d-flex align-items-center gap-1">
                        <i class="fa-regular fa-clock"></i>
                        <span><x-tr es="Radicado el" en="Submitted on" /> {{ $maintenanceRequest->created_at->format('m/d/Y H:i') }}</span>
                    </div>
                    <a href="{{ route('tenant.maintenance.index', $tenant->access_token) }}"
                       class="btn btn-sm rounded-pill px-3 fw-semibold"
                       style="background: #f1f5f9; border: 1px solid #e2e8f0; color: #475569; font-size: 0.75rem;">
                        <x-tr es="← Volver a Solicitudes" en="← Back to requests" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
