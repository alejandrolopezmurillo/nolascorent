<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-pdf text-rose-600 me-2"></i> {{ ucfirst($document->type) }} — Contrato #{{ $document->lease_id }}
                </h2>
                <p class="text-muted small mb-0">{{ $document->lease->property->name ?? 'Inmueble' }} · {{ $document->lease->tenant->full_name ?? 'Inquilino' }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('documents.download', $document) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-2xs">
                    <i class="fa-solid fa-download me-1"></i> Descargar PDF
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
                <div class="w-16 h-16 rounded-3 bg-rose-50 text-rose-600 d-flex align-items-center justify-content-center fs-2 shadow-2xs">
                    <i class="fa-solid fa-file-pdf"></i>
                </div>
                <div>
                    <h4 class="heading-font fw-bold text-dark mb-1">
                        {{ $document->type === 'lease' ? 'Contrato de Arrendamiento' : ($document->type === 'addendum' ? 'Adenda Contractual' : 'Notificación Legal') }}
                    </h4>
                    <span class="badge bg-light text-dark border small">Archivo: {{ basename($document->file_path) }}</span>
                    <span class="text-muted small ms-2">Generado el {{ $document->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>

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
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                <form method="POST" action="{{ route('documents.destroy', $document) }}" onsubmit="return confirm('¿Eliminar este documento?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="fa-solid fa-trash me-1"></i> Eliminar Documento
                    </button>
                </form>

                <a href="{{ route('documents.download', $document) }}" class="btn btn-primary rounded-pill px-4" style="background: #4f46e5; border-color: #4f46e5;">
                    <i class="fa-solid fa-download me-1"></i> Descargar Documento Oficial (PDF)
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
