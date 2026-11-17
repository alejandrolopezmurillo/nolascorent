<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-circle-plus text-rose-600 me-2"></i> <span x-text="t('docs_create_title')">Generar Nuevo Documento</span>
                </h2>
                <p class="text-muted small mb-0"><x-tr es="Compilar y emitir contratos, adendas o avisos legales en formato PDF" en="Create leases, addenda or legal notices as PDF" /></p>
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
                        <label class="form-label fw-bold small text-dark"><x-tr es="Contrato de Arrendamiento" en="Lease agreement" /> <span class="text-danger">*</span></label>
                        <select name="lease_id" class="form-select rounded-3 @error('lease_id') is-invalid @enderror" required>
                            <option value="" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Select a lease\u2026' : 'Selecciona un contrato...'">Selecciona un contrato...</option>
                            @foreach($leases as $lease)
                                <option value="{{ $lease->id }}" @selected(old('lease_id') == $lease->id)>
                                    #{{ $lease->id }} — {{ $lease->property->name }} ({{ $lease->tenant->full_name }})
                                </option>
                            @endforeach
                        </select>
                        @error('lease_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Tipo de Documento Legal" en="Document type" /> <span class="text-danger">*</span></label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="p-3 rounded-3 border w-100 d-flex align-items-center gap-3 cursor-pointer bg-light">
                                    <input type="radio" name="type" value="lease" checked class="form-check-input mt-0">
                                    <div>
                                        <strong class="d-block text-dark small"><x-tr es="Contrato de Arrendamiento" en="Lease agreement" /></strong>
                                        <span class="text-muted" style="font-size: 0.72rem;"><x-tr es="Acuerdo formal completo" en="Full formal agreement" /></span>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="p-3 rounded-3 border w-100 d-flex align-items-center gap-3 cursor-pointer bg-light">
                                    <input type="radio" name="type" value="addendum" class="form-check-input mt-0">
                                    <div>
                                        <strong class="d-block text-dark small"><x-tr es="Adenda Contractual" en="Lease addendum" /></strong>
                                        <span class="text-muted" style="font-size: 0.72rem;"><x-tr es="Modificación o anexo" en="Change or annex" /></span>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <label class="p-3 rounded-3 border w-100 d-flex align-items-center gap-3 cursor-pointer bg-light">
                                    <input type="radio" name="type" value="notice" class="form-check-input mt-0">
                                    <div>
                                        <strong class="d-block text-dark small"><x-tr es="Notificación Legal" en="Legal notice" /></strong>
                                        <span class="text-muted" style="font-size: 0.72rem;"><x-tr es="Aviso de cobro o término" en="Payment or termination notice" /></span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark"><x-tr es="Cláusulas Especiales o Notas Adicionales (Opcional)" en="Special clauses or extra notes (optional)" /></label>
                        <textarea name="data[notes]" rows="4" class="form-control rounded-3" placeholder="Ingresa texto adicional para incorporar en el documento PDF..." :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Extra text to include in the PDF…' : 'Ingresa texto adicional para incorporar en el documento PDF...'"></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('documents.index') }}" class="btn btn-light border px-4 rounded-3"><x-tr es="Cancelar" en="Cancel" /></a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #12343b; border-color: #12343b;">
                        <i class="fa-solid fa-file-pdf me-1"></i> <x-tr es="Generar PDF" en="Generate PDF" />
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
