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
                    <i class="fa-solid fa-pen-to-square text-rose-600 me-2"></i> <x-tr es="Editar Metadatos de Documento #" en="Edit document #" />{{ $document->id }}
                </h2>
                <p class="text-muted small mb-0">{{ $document->lease->property->name ?? 'Inmueble' }} · {{ $document->lease->tenant->full_name ?? 'Inquilino' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('documents.preview', $document) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 shadow-2xs">
                    <i class="fa-solid fa-eye me-1"></i> <span x-text="currentLang === 'es' ? 'Ver Archivo' : 'View File'">Ver Archivo</span>
                </a>
                <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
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
            <div class="p-4 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #be123c 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="w-12 h-12 rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center text-white fs-4">
                        @if($document->type === 'receipt')
                            <i class="fa-solid fa-qrcode"></i>
                        @elseif($isCamera)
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
                        <h4 class="heading-font fw-bold text-white mb-0">
                            {{ $document->data['original_name'] ?? ($document->type === 'receipt' ? 'Recibo con QR / QR receipt' : ucfirst($document->type)) }}
                        </h4>
                        <p class="small text-white-50 mb-0"><x-tr es="Registrado el" en="Recorded on" /> {{ $document->created_at->format('m/d/Y H:i') }} · <x-tr es="Archivo:" en="File:" /> {{ basename($document->file_path) }}</p>
                    </div>
                </div>
            </div>

            <!-- Preview Card -->
            @if($isImage)
                <div class="p-4 bg-light border-bottom text-center">
                    <img src="{{ route('documents.preview', $document) }}" alt="Documento" class="img-fluid rounded-3 border shadow-2xs" style="max-height: 280px; object-fit: contain;">
                </div>
            @endif

            <!-- Edit Form -->
            <form method="POST" action="{{ route('documents.update', $document) }}" class="p-4 p-md-5">
                @csrf
                @method('PUT')

                <div class="row g-4 mb-4">
                    <!-- Contrato Asociado -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-file-signature text-indigo-600 me-1"></i> <x-tr es="Contrato / Inmueble *" en="Lease / property *" />
                        </label>
                        <select name="lease_id" class="form-select rounded-3" required>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}" @selected(old('lease_id', $document->lease_id) == $lease->id)>
                                    #{{ $lease->id }} — {{ $lease->property->name ?? 'Propiedad' }} ({{ $lease->tenant->full_name ?? 'Inquilino' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Nombre / Título del Archivo -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-heading text-indigo-600 me-1"></i> <x-tr es="Nombre o título" en="Name or title" />
                        </label>
                        <input type="text" name="title" value="{{ old('title', $document->data['original_name'] ?? basename($document->file_path)) }}" class="form-control rounded-3" placeholder="Ej: Contrato Firmado 2026, Foto de Entrega..." :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'E.g. Signed lease 2026, handover photo…' : 'Ej: Contrato Firmado 2026, Foto de Entrega...'">
                    </div>

                    <!-- Notas / Observaciones -->
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-note-sticky text-amber-600 me-1"></i> <x-tr es="Notas y Observaciones del Documento" en="Document notes" />
                        </label>
                        <textarea name="notes" rows="4" class="form-control rounded-3" placeholder="Añade notas sobre el contrato, firmas o anexos..." :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Add notes about the lease, signatures or annexes…' : 'Añade notas sobre el contrato, firmas o anexos...'">{{ old('notes', $document->data['notes'] ?? '') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('documents.index') }}" class="btn btn-light rounded-pill px-4">
                        <x-tr es="Cancelar" en="Cancel" />
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-check me-1.5"></i> <x-tr es="Guardar Cambios" en="Save changes" />
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
