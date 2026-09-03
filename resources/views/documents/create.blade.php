<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-circle-plus text-rose-600 me-2"></i> <span x-text="t('docs_create_title')">Generar Nuevo Documento</span>
                </h2>
                <p class="text-muted small mb-0">Compilar y emitir contratos, adendas o avisos legales en formato PDF</p>
            </div>
            <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="currentLang === 'es' ? 'Volver' : 'Back'">Volver</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('documents.store') }}">
                @csrf

                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Contrato de Arrendamiento <span class="text-danger">*</span></label>
                        <select name="lease_id" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
                            <option value="">Selecciona un contrato...</option>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}" @selected(old('lease_id') == $lease->id)>
                                    Contrato #{{ $lease->id }} — {{ $lease->property->name }} ({{ $lease->tenant->full_name }})
                                </option>
                            @endforeach
                        </select>
                        @error('lease_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Tipo de Documento Legal <span class="text-danger">*</span></label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="p-3 rounded-3 border w-100 d-flex align-items-center gap-3 cursor-pointer bg-light">
                                    <input type="radio" name="type" value="lease" checked class="form-check-input mt-0">
                                    <div>
                                        <strong class="d-block text-dark small">Contrato de Arrendamiento</strong>
                                        <span class="text-muted" style="font-size: 0.72rem;">Acuerdo formal completo</span>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="p-3 rounded-3 border w-100 d-flex align-items-center gap-3 cursor-pointer bg-light">
                                    <input type="radio" name="type" value="addendum" class="form-check-input mt-0">
                                    <div>
                                        <strong class="d-block text-dark small">Adenda Contractual</strong>
                                        <span class="text-muted" style="font-size: 0.72rem;">Modificación o anexo</span>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="p-3 rounded-3 border w-100 d-flex align-items-center gap-3 cursor-pointer bg-light">
                                    <input type="radio" name="type" value="notice" class="form-check-input mt-0">
                                    <div>
                                        <strong class="d-block text-dark small">Notificación Legal</strong>
                                        <span class="text-muted" style="font-size: 0.72rem;">Aviso de cobro o término</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark">Cláusulas Especiales o Notas Adicionales (Opcional)</label>
                        <textarea name="data[notes]" rows="4" class="form-control rounded-3" placeholder="Ingresa texto adicional para incorporar en el documento PDF..."></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('documents.index') }}" class="btn btn-light border px-4 rounded-3">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #4f46e5; border-color: #4f46e5;">
                        <i class="fa-solid fa-file-pdf me-1"></i> Generar PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
