<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-pdf text-rose-600 me-2"></i> <span x-text="t('docs_title')">Documentos</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('docs_subtitle')">
                    Repositorio oficial de contratos, adendas, recibos y notificaciones en PDF
                </p>
            </div>
            <a href="{{ route('documents.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs" style="background: #4f46e5; border-color: #4f46e5;">
                <i class="fa-solid fa-plus me-1"></i> <span x-text="t('docs_btn_new')">+ Generar Documento</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            <th class="ps-4" x-text="t('docs_tbl_type')">Tipo de Documento</th>
                            <th x-text="t('docs_tbl_lease')">Contrato</th>
                            <th x-text="t('docs_tbl_property')">Inmueble</th>
                            <th x-text="t('docs_tbl_tenant')">Arrendatario</th>
                            <th x-text="t('docs_tbl_date')">Fecha de Emisión</th>
                            <th class="text-end pe-4" x-text="t('docs_tbl_actions')">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $doc)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="w-9 h-9 rounded-3 bg-rose-50 text-rose-600 d-flex align-items-center justify-content-center shrink-0">
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark text-capitalize small">{{ $doc->type === 'lease' ? 'Contrato de Arrendamiento' : ($doc->type === 'addendum' ? 'Adenda Contractual' : 'Notificación Oficial') }}</div>
                                            <div class="text-muted small" style="font-size: 0.72rem;">PDF Certificado</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <a href="{{ route('leases.show', $doc->lease_id) }}" class="badge bg-light text-dark border text-decoration-none fw-semibold">
                                        #{{ $doc->lease_id }}
                                    </a>
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark small">{{ $doc->lease->property->name ?? '—' }}</div>
                                </td>

                                <td>
                                    <div class="small text-dark">{{ $doc->lease->tenant->full_name ?? '—' }}</div>
                                </td>

                                <td>
                                    <div class="small text-muted">{{ $doc->created_at->format('d/m/Y H:i') }}</div>
                                </td>

                                <td class="text-end pe-4">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Descargar' : 'Download'">Descargar</span>
                                        </a>
                                        <a href="{{ route('documents.show', $doc) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-dark shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</span>
                                        </a>
                                        <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('¿Confirmas eliminar este documento PDF?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-danger shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                                <span x-text="currentLang === 'es' ? 'Eliminar' : 'Delete'">Eliminar</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-file-pdf fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold" x-text="t('docs_empty_title')">No hay documentos generados aún.</p>
                                    <a href="{{ route('documents.create') }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;" x-text="t('docs_empty_btn')">
                                        Generar Primer Documento
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($documents->hasPages())
                <div class="p-3 border-top">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
