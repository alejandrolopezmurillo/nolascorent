<x-app-layout>
    <x-slot name="header">
        @php
            $source = $document->data['source'] ?? null;
            $isCamera = $source === 'camera_photo';
            $isUpload = $source === 'file_upload';
            $isImage = preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $document->file_path);
        @endphp
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    @if($isCamera)
                        <i class="fa-solid fa-camera text-emerald-600 me-2"></i> Fotografía de Contrato — Contrato #{{ $document->lease_id }}
                    @elseif($isUpload)
                        <i class="fa-solid fa-file-arrow-up text-indigo-600 me-2"></i> Contrato Digitalizado — Contrato #{{ $document->lease_id }}
                    @else
                        <i class="fa-solid fa-file-pdf text-rose-600 me-2"></i> {{ ucfirst($document->type) }} — Contrato #{{ $document->lease_id }}
                    @endif
                </h2>
                <p class="text-muted small mb-0">{{ $document->lease->property->name ?? 'Inmueble' }} · {{ $document->lease->tenant->full_name ?? 'Inquilino' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-2xs">
                    <i class="fa-solid fa-download me-1"></i> Descargar Documento
                </a>
                <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <div class="d-flex align-items-center gap-4 border-bottom pb-4 mb-4">
                <div class="w-16 h-16 rounded-3 {{ $isCamera ? 'bg-emerald-50 text-emerald-600' : ($isUpload ? 'bg-indigo-50 text-indigo-600' : 'bg-rose-50 text-rose-600') }} d-flex align-items-center justify-content-center fs-2 shadow-2xs">
                    @if($isCamera)
                        <i class="fa-solid fa-camera"></i>
                    @elseif($isImage)
                        <i class="fa-solid fa-image"></i>
                    @elseif($isUpload)
                        <i class="fa-solid fa-file-arrow-up"></i>
                    @else
                        <i class="fa-solid fa-file-pdf"></i>
                    @endif
                </div>
                <div>
                    <h4 class="heading-font fw-bold text-dark mb-1">
                        @if($isCamera)
                            Fotografía de Contrato Almacenada
                        @elseif($isUpload)
                            Contrato Digitalizado en Almacén
                        @else
                            {{ $document->type === 'lease' ? 'Contrato de Arrendamiento' : ($document->type === 'addendum' ? 'Adenda Contractual' : 'Notificación Legal') }}
                        @endif
                    </h4>
                    <span class="badge bg-light text-dark border small">Archivo: {{ $document->data['original_name'] ?? basename($document->file_path) }}</span>
                    <span class="text-muted small ms-2">Almacenado el {{ $document->created_at->format('d/m/Y H:i') }}</span>
                    @if(!empty($document->data['file_size']))
                        <span class="badge bg-slate-100 text-slate-600 ms-1">{{ number_format($document->data['file_size'] / 1024, 1) }} KB</span>
                    @endif
                </div>
            </div>

            <!-- Vista Previa del Documento / Fotografía -->
            @if($isImage)
                <div class="p-3 bg-light rounded-3 border text-center mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                        <span class="fw-bold small text-dark"><i class="fa-solid fa-camera text-emerald-600 me-1"></i> Imagen del Contrato Almacenado</span>
                        <a href="{{ route('documents.preview', $document) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 0.75rem;">
                            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Ver en Pantalla Completa
                        </a>
                    </div>
                    <img src="{{ route('documents.preview', $document) }}" alt="Fotografía del Contrato" class="img-fluid rounded border shadow-sm" style="max-height: 520px; object-fit: contain;">
                </div>
            @elseif(str_ends_with(strtolower($document->file_path), '.pdf'))
                <div class="p-3 bg-light rounded-3 border mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                        <span class="fw-bold small text-dark"><i class="fa-solid fa-file-pdf text-rose-600 me-1"></i> Vista Previa del Documento PDF</span>
                        <a href="{{ route('documents.preview', $document) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 0.75rem;">
                            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Abrir en Pestaña Nueva
                        </a>
                    </div>
                    <div class="rounded overflow-hidden border bg-white shadow-2xs" style="height: 480px;">
                        <iframe src="{{ route('documents.preview', $document) }}" class="w-100 h-100 border-0"></iframe>
                    </div>
                </div>
            @endif

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted small d-block">Inmueble Asociado:</span>
                        <strong class="text-dark">{{ $document->lease->property->name ?? '—' }}</strong>
                        <p class="text-muted small mb-0">{{ $document->lease->property->address }}, {{ $document->lease->property->city }}</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border">
                        <span class="text-muted small d-block">Arrendatario:</span>
                        <strong class="text-dark">{{ $document->lease->tenant->full_name ?? '—' }}</strong>
                        <p class="text-muted small mb-0">{{ $document->lease->tenant->email }}</p>
                    </div>
                </div>

                @if(!empty($document->data['notes']))
                    <div class="col-12">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block">Notas o Cláusulas Especiales:</span>
                            <p class="text-dark small mb-0">{{ $document->data['notes'] }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('¿Eliminar este documento del almacén?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="fa-solid fa-trash me-1"></i> Eliminar Documento
                    </button>
                </form>

                <div class="d-flex gap-2">
                    <a href="{{ route('documents.preview', $document) }}" target="_blank" class="btn btn-outline-secondary rounded-pill px-3">
                        <i class="fa-solid fa-eye me-1"></i> Visualizar Archivo
                    </a>
                    <a href="{{ route('documents.download', $document) }}" class="btn btn-primary rounded-pill px-4" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-download me-1"></i> Descargar Documento
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
