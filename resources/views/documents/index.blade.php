<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-file-pdf text-indigo-600 me-2"></i> <span x-text="t('docs_title')">Documentos</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('docs_subtitle')">
                    Repositorio oficial de contratos, adendas, recibos y notificaciones en PDF
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#uploadContractModal">
                    <i class="fa-solid fa-cloud-arrow-up me-1"></i>
                    <span x-text="currentLang === 'es' ? 'Subir o Tomar Foto al Contrato' : 'Upload or Photo Contract'">Subir o Tomar Foto al Contrato</span>
                </button>
                <a href="{{ route('documents.create') }}" class="btn btn-sm btn-primary rounded-pill px-3 shadow-2xs" style="background: #4f46e5; border-color: #4f46e5;">
                    <i class="fa-solid fa-plus me-1"></i> <span x-text="t('docs_btn_new')">Generar Documento</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-2xs mb-4" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="bg-white rounded-4 border shadow-sm overflow-hidden">
            <div class="table-mobile-hint">
                <i class="fa-solid fa-arrows-left-right text-indigo-500"></i>
                <span x-text="currentLang === 'es' ? 'Desliza horizontalmente para ver la tabla completa' : 'Swipe horizontally to view full table'">Desliza horizontalmente para ver la tabla completa</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 nr-stack">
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
                            @php
                                $source = $doc->data['source'] ?? null;
                                $isCamera = $source === 'camera_photo';
                                $isUpload = $source === 'file_upload';
                                $isImage = preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $doc->file_path);
                            @endphp
                            <tr class="clickable-row" onclick="window.location='{{ route('documents.edit', $doc) }}'">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('documents.edit', $doc) }}" class="text-decoration-none">
                                            <div class="w-9 h-9 rounded-3 {{ $doc->type === 'receipt' ? 'bg-emerald-50 text-emerald-600' : ($isCamera ? 'bg-emerald-50 text-emerald-600' : ($isUpload ? 'bg-indigo-50 text-indigo-600' : 'bg-rose-50 text-rose-600')) }} d-flex align-items-center justify-content-center shrink-0">
                                                @if($doc->type === 'receipt')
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
                                        </a>
                                        <div>
                                            <a href="{{ route('documents.edit', $doc) }}" class="fw-bold text-dark text-decoration-none hover:text-indigo-600 text-capitalize small d-block">
                                                @if($doc->type === 'receipt')
                                                    <span><x-tr es="Recibo de Pago Bilingüe con QR" en="Bilingual payment receipt with QR" /></span>
                                                @elseif($isCamera)
                                                    <span><x-tr es="Fotografía de Contrato" en="Lease photo" /></span>
                                                @elseif($isUpload)
                                                    <span><x-tr es="Contrato Digitalizado" en="Scanned lease" /></span>
                                                @else
                                                    <x-tr :es="$doc->type === 'lease' ? 'Contrato de Arrendamiento' : ($doc->type === 'addendum' ? 'Adenda Contractual' : 'Notificación Oficial')" :en="$doc->type === 'lease' ? 'Lease agreement' : ($doc->type === 'addendum' ? 'Lease addendum' : 'Official notice')" />
                                                @endif
                                            </a>
                                            <div class="text-muted small" style="font-size: 0.72rem;">
                                                @if(!empty($doc->data['reference']))
                                                    <span class="badge bg-slate-100 text-dark border me-1 font-monospace">{{ $doc->data['reference'] }}</span>
                                                    <span>${{ number_format($doc->data['amount'] ?? 0, 2) }} USD</span>
                                                @elseif(!empty($doc->data['original_name']))
                                                    <span class="text-truncate d-inline-block" style="max-width: 220px;" title="{{ $doc->data['original_name'] }}">
                                                        {{ $doc->data['original_name'] }}
                                                    </span>
                                                @else
                                                    <span><x-tr es="PDF Oficial" en="Official PDF" /></span>
                                                @endif
                                                @if(!empty($doc->data['file_size']))
                                                    · {{ number_format($doc->data['file_size'] / 1024, 1) }} KB
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <a href="{{ route('leases.edit', $doc->lease_id) }}" onclick="event.stopPropagation()" class="badge bg-light text-dark border text-decoration-none fw-semibold">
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
                                    <div class="small text-muted">{{ $doc->created_at->format('m/d/Y H:i') }}</div>
                                </td>

                                <td class="text-end pe-4" onclick="event.stopPropagation()">
                                    <div class="d-inline-flex gap-1.5 flex-nowrap">
                                        <a href="{{ route('documents.edit', $doc) }}" class="nr-icon-btn" :title="currentLang === 'es' ? 'Editar' : 'Edit'" aria-label="Editar"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                        <a href="{{ route('documents.preview', $doc) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 shadow-2xs fw-semibold" style="font-size: 0.78rem;" title="Ver archivo en nueva pestaña" :title="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Open file in a new tab' : 'Ver archivo en nueva pestaña'">
                                            <i class="fa-solid fa-eye me-1"></i>
                                            <span x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</span>
                                        </a>
                                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Descargar' : 'Download'">Descargar</span>
                                        </a>
                                        <a href="{{ route('documents.show', $doc) }}" class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-dark shadow-2xs fw-semibold" style="font-size: 0.78rem;">
                                            <span x-text="currentLang === 'es' ? 'Ficha' : 'Details'">Ficha</span>
                                        </a>
                                        <form method="POST" action="{{ route('documents.destroy', $doc) }}" onsubmit="return confirm('¿Eliminar este documento? / Delete this document?')" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nr-icon-btn is-danger" :title="currentLang === 'es' ? 'Eliminar' : 'Delete'" aria-label="Eliminar"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-file-pdf fa-2x mb-2 text-slate-300"></i>
                                    <p class="mb-2 fw-semibold" x-text="t('docs_empty_title')">No hay documentos registrados aún en el almacén.</p>
                                    <div class="d-flex justify-content-center gap-2 mt-3">
                                        <button type="button" class="btn btn-sm btn-light border px-3" data-bs-toggle="modal" data-bs-target="#uploadContractModal">
                                            <i class="fa-solid fa-cloud-arrow-up me-1"></i> <x-tr es="Subir o Tomar Foto al Contrato" en="Upload or photograph a lease" />
                                        </button>
                                        <a href="{{ route('documents.create') }}" class="btn btn-sm btn-primary rounded-pill px-3" style="background: #4f46e5; border-color: #4f46e5;" x-text="t('docs_empty_btn')">
                                            Generar Primer Documento
                                        </a>
                                    </div>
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

    <!-- Modal: Subir Contrato o Tomar Foto -->
    <div class="modal fade" id="uploadContractModal" tabindex="-1" aria-labelledby="uploadContractModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-xl overflow-hidden" x-data="contractUploadModal()">
                <div class="modal-header border-0 py-3 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-circle bg-emerald-500 bg-opacity-20 text-emerald-400">
                            <i class="fa-solid fa-file-contract fs-5"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-white mb-0" id="uploadContractModalLabel">
                                <x-tr es="Guardar Contrato en el Almacén del Sistema" en="Store a lease document" />
                            </h5>
                            <small class="text-slate-300" style="font-size: 0.75rem;"><x-tr es="Sube un archivo digital o toma una fotografía con la cámara" en="Upload a file or take a photo with the camera" /></small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" @click="stopCamera()"></button>
                </div>

                <form method="POST" action="{{ route('documents.upload') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 bg-white">
                        <!-- 1. Relacionar con Contrato -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-dark mb-1">
                                <i class="fa-solid fa-file-signature text-indigo-600 me-1"></i> <x-tr es="Contrato de Arrendamiento a Relacionar" en="Lease to link" /> <span class="text-danger">*</span>
                            </label>
                            @if(isset($leases) && $leases->isNotEmpty())
                                <select name="lease_id" class="form-select rounded-3 shadow-2xs" required>
                                    <option value="" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Select the lease\u2026' : 'Selecciona el contrato correspondiente...'">Selecciona el contrato correspondiente...</option>
                                    @foreach($leases as $l)
                                        <option value="{{ $l->id }}">
                                            Contrato #{{ $l->id }} — {{ $l->property->name ?? 'Propiedad' }} ({{ $l->tenant->full_name ?? '—' }}) — [{{ ucfirst($l->status) }}]
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text small text-muted"><x-tr es="El archivo o foto quedará almacenado y asociado a este contrato y a su inquilino." en="The file or photo is stored with this lease and its tenant." /></div>
                            @else
                                <div class="alert alert-warning small mb-0 rounded-3">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> <x-tr es="No se encontraron contratos activos en tu portafolio. Primero crea un contrato para poder asociarle documentos." en="No active leases found. Create a lease first to attach documents to it." />
                                </div>
                            @endif
                        </div>

                        <!-- 2. Tipo de Documento -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-dark mb-1">
                                <i class="fa-solid fa-tag text-indigo-600 me-1"></i> <x-tr es="Tipo de Documento Legal" en="Document type" />
                            </label>
                            <select name="type" class="form-select rounded-3 shadow-2xs" required>
                                <option value="lease" selected x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Lease agreement (signed / paper / digital)' : 'Contrato de Arrendamiento (Firmado / F\u00edsico / Digital)'">Contrato de Arrendamiento (Firmado / Físico / Digital)</option>
                                <option value="addendum" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Lease addendum or annex' : 'Adenda o Anexo Contractual'">Adenda o Anexo Contractual</option>
                                <option value="notice" x-text="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'Official notice / handover record' : 'Notificaci\u00f3n Oficial / Acta de Entrega'">Notificación Oficial / Acta de Entrega</option>
                            </select>
                        </div>

                        <!-- 3. Selector de Método: Subir Archivo vs Tomar Foto con Cámara -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-dark mb-1">
                                <i class="fa-solid fa-photo-film text-indigo-600 me-1"></i> <x-tr es="Método de Captura del Contrato" en="How to add the document" />
                            </label>
                            <div class="d-flex gap-2 p-1 bg-light rounded-3 border mb-3">
                                <button type="button" class="btn btn-sm flex-fill rounded-2 fw-semibold transition"
                                        :class="tab === 'file' ? 'bg-white shadow-2xs text-indigo-600 font-bold' : 'text-slate-600'"
                                        @click="switchTab('file')">
                                    <i class="fa-solid fa-file-arrow-up me-1"></i> <x-tr es="Subir Archivo (PDF / Imagen)" en="Upload file (PDF / image)" />
                                </button>
                                <button type="button" class="btn btn-sm flex-fill rounded-2 fw-semibold transition"
                                        :class="tab === 'camera' ? 'bg-white shadow-2xs text-emerald-600 font-bold' : 'text-slate-600'"
                                        @click="switchTab('camera')">
                                    <i class="fa-solid fa-camera me-1"></i> <x-tr es="Tomar Foto con la Cámara" en="Take a photo with the camera" />
                                </button>
                            </div>

                            <!-- Pestaña 1: Subir Archivo -->
                            <div x-show="tab === 'file'" x-cloak class="p-3 border rounded-3 bg-light">
                                <label class="form-label fw-bold small text-dark mb-1"><x-tr es="Seleccionar archivo desde el equipo:" en="Choose a file from your device:" /></label>
                                <input type="file" name="file" id="contractFileInput" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx" class="form-control rounded-3" @change="onFileSelected($event)">
                                <div class="form-text small text-muted mt-1">
                                    <i class="fa-solid fa-circle-info me-1"></i> <x-tr es="Formatos aceptados: PDF, JPG, PNG, WEBP, DOC, DOCX. Tamaño máx.: 20 MB." en="Accepted formats: PDF, JPG, PNG, WEBP, DOC, DOCX. Max size: 20 MB." />
                                </div>

                                <template x-if="fileInfo">
                                    <div class="mt-3 p-2 bg-white rounded-3 border d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center gap-2">
                                            <template x-if="fileInfo.isImage">
                                                <img :src="fileInfo.preview" class="rounded object-fit-cover" style="width: 44px; height: 44px;">
                                            </template>
                                            <template x-if="!fileInfo.isImage">
                                                <div class="w-10 h-10 rounded bg-rose-50 text-rose-600 d-flex align-items-center justify-content-center">
                                                    <i class="fa-solid fa-file-pdf"></i>
                                                </div>
                                            </template>
                                            <div>
                                                <strong class="small text-dark d-block text-truncate" style="max-width: 260px;" x-text="fileInfo.name"></strong>
                                                <span class="text-muted small" x-text="fileInfo.size"></span>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm text-danger" @click="clearFile()"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </template>
                            </div>

                            <!-- Pestaña 2: Tomar Foto con Cámara -->
                            <div x-show="tab === 'camera'" x-cloak class="p-3 border rounded-3 bg-light">
                                <!-- Botón para Cámara de Teléfono Móvil / Tablet (Atributo capture) -->
                                <div class="mb-3">
                                    <button type="button" class="btn btn-outline-success w-100 py-2.5 rounded-3 fw-semibold shadow-2xs" onclick="document.getElementById('mobileCameraInput').click()">
                                        <i class="fa-solid fa-camera-retro me-1.5 fs-5 align-middle"></i>
                                        <span><x-tr es="Abrir Cámara del Dispositivo (Móvil / Tablet)" en="Open device camera (phone / tablet)" /></span>
                                    </button>
                                    <input type="file" id="mobileCameraInput" accept="image/*" capture="environment" class="d-none" @change="onMobileCameraSelected($event)">
                                    <div class="text-center text-muted small mt-1" style="font-size: 0.75rem;">
                                        <x-tr es="En celulares o tablets abre la cámara principal al instante para fotografiar el contrato." en="On phones and tablets this opens the main camera to photograph the lease." />
                                    </div>
                                </div>

                                <div class="position-relative my-2 text-center">
                                    <hr class="text-slate-300 my-2">
                                    <span class="position-absolute top-50 start-50 translate-middle bg-light px-2 text-muted small" style="font-size: 0.72rem;"><x-tr es="O USAR CÁMARA WEB EN VIVO" en="OR USE A LIVE WEBCAM" /></span>
                                </div>

                                <!-- Contenedor de Video Webcam en Vivo -->
                                <div class="text-center">
                                    <template x-if="errorMessage">
                                        <div class="alert alert-warning small py-2 mb-2" x-text="errorMessage"></div>
                                    </template>

                                    <!-- Video stream -->
                                    <div x-show="isCameraRunning" class="rounded-3 overflow-hidden bg-black mb-2 shadow-sm position-relative">
                                        <video id="contractWebcamVideo" autoplay playsinline class="w-100" style="max-height: 280px; object-fit: contain;"></video>
                                        <div class="position-absolute bottom-2 start-50 translate-middle-x">
                                            <button type="button" class="btn btn-danger rounded-pill px-4 py-2 shadow fw-bold" @click="capturePhoto()">
                                                <i class="fa-solid fa-circle-dot me-1"></i> <x-tr es="Capturar Fotografía" en="Take photo" />
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Botones de Control Webcam -->
                                    <div class="d-flex justify-content-center gap-2 mb-2" x-show="!capturedPhoto && !isCameraRunning">
                                        <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" style="background: #4f46e5; border-color: #4f46e5;" @click="startCamera()">
                                            <i class="fa-solid fa-video me-1.5"></i>
                                            <span x-text="isCameraStarting ? 'Iniciando Cámara...' : 'Activar Cámara Web'">Activar Cámara Web</span>
                                        </button>
                                    </div>

                                    <!-- Foto Capturada Preview -->
                                    <template x-if="capturedPhoto">
                                        <div class="p-3 bg-white rounded-3 border text-center">
                                            <span class="badge bg-emerald-100 text-emerald-800 mb-2 px-3 py-1.5 rounded-pill">
                                                <i class="fa-solid fa-circle-check me-1"></i> <x-tr es="Fotografía del contrato capturada con éxito" en="Lease photo captured" />
                                            </span>
                                            <div>
                                                <img :src="capturedPhoto" class="img-fluid rounded border shadow-sm" style="max-height: 240px; object-fit: contain;">
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill mt-3 px-3" @click="retakePhoto()">
                                                <i class="fa-solid fa-rotate-left me-1"></i> <x-tr es="Tomar Otra Foto" en="Take another photo" />
                                            </button>
                                        </div>
                                    </template>

                                    <input type="hidden" name="camera_photo" id="contractCameraPhotoInput" value="">
                                </div>
                            </div>
                        </div>

                        <!-- 4. Notas o Descripción Adicional -->
                        <div class="mb-2">
                            <label class="form-label fw-bold small text-dark mb-1">
                                <i class="fa-solid fa-comment-dots text-indigo-600 me-1"></i> <x-tr es="Notas o Descripción (Opcional)" en="Notes or description (optional)" />
                            </label>
                            <input type="text" name="notes" class="form-control rounded-3" placeholder="Ej: Contrato físico firmado con cédulas autenticadas ante notaría..." :placeholder="(((typeof currentLang !== 'undefined' && currentLang) || (typeof lang !== 'undefined' && lang) || 'es') === 'en') ? 'E.g. signed paper lease, notarized…' : 'Ej: Contrato físico firmado con cédulas autenticadas ante notaría...'">
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-0 py-3">
                        <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal" @click="stopCamera()">
                            <x-tr es="Cancelar" en="Cancel" />
                        </button>
                        <button type="submit" class="btn btn-success rounded-3 px-4 fw-semibold shadow-sm" style="background: #059669; border-color: #059669;">
                            <i class="fa-solid fa-cloud-arrow-up me-1.5"></i> <x-tr es="Guardar en Almacén del Sistema" en="Save document" />
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script de soporte para la cámara y carga de contratos -->
    <script>
        function contractUploadModal() {
            return {
                tab: 'file',
                stream: null,
                isCameraStarting: false,
                isCameraRunning: false,
                capturedPhoto: null,
                fileInfo: null,
                errorMessage: null,
                switchTab(newTab) {
                    this.tab = newTab;
                    this.errorMessage = null;
                    if (newTab !== 'camera') {
                        this.stopCamera();
                    }
                },
                async startCamera() {
                    this.errorMessage = null;
                    this.isCameraStarting = true;
                    try {
                        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                            throw new Error('La cámara no está disponible o requiere protocolo seguro (HTTPS). En móviles puedes usar el botón de arriba.');
                        }
                        this.stream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: { ideal: 'environment' },
                                width: { ideal: 1280 },
                                height: { ideal: 720 }
                            }
                        });
                        const videoEl = document.getElementById('contractWebcamVideo');
                        if (videoEl) {
                            videoEl.srcObject = this.stream;
                            await videoEl.play();
                        }
                        this.isCameraRunning = true;
                    } catch (err) {
                        console.error(err);
                        this.errorMessage = err.message || 'No se pudo acceder a la cámara.';
                        this.isCameraRunning = false;
                    } finally {
                        this.isCameraStarting = false;
                    }
                },
                capturePhoto() {
                    const videoEl = document.getElementById('contractWebcamVideo');
                    if (!videoEl || !this.isCameraRunning) return;
                    const canvas = document.createElement('canvas');
                    canvas.width = videoEl.videoWidth || 640;
                    canvas.height = videoEl.videoHeight || 480;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);
                    const dataUrl = canvas.toDataURL('image/jpeg', 0.92);
                    this.capturedPhoto = dataUrl;
                    const photoInput = document.getElementById('contractCameraPhotoInput');
                    if (photoInput) photoInput.value = dataUrl;
                    this.stopCamera();
                },
                retakePhoto() {
                    this.capturedPhoto = null;
                    const photoInput = document.getElementById('contractCameraPhotoInput');
                    if (photoInput) photoInput.value = '';
                    this.startCamera();
                },
                stopCamera() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(track => track.stop());
                        this.stream = null;
                    }
                    this.isCameraRunning = false;
                },
                onMobileCameraSelected(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.capturedPhoto = e.target.result;
                        const photoInput = document.getElementById('contractCameraPhotoInput');
                        if (photoInput) photoInput.value = e.target.result;
                        this.stopCamera();
                    };
                    reader.readAsDataURL(file);
                },
                onFileSelected(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.fileInfo = {
                            name: file.name,
                            size: (file.size / 1024).toFixed(1) + ' KB',
                            isImage: file.type.startsWith('image/'),
                            preview: file.type.startsWith('image/') ? URL.createObjectURL(file) : null
                        };
                    } else {
                        this.fileInfo = null;
                    }
                },
                clearFile() {
                    const input = document.getElementById('contractFileInput');
                    if (input) input.value = '';
                    this.fileInfo = null;
                }
            };
        }

        document.addEventListener('DOMContentLoaded', () => {
            const modalEl = document.getElementById('uploadContractModal');
            if (modalEl) {
                modalEl.addEventListener('hidden.bs.modal', () => {
                    const alpineComponent = modalEl.querySelector('[x-data]');
                    if (alpineComponent && alpineComponent.__x) {
                        alpineComponent.__x.$data.stopCamera();
                    }
                });
            }
        });
    </script>
</x-app-layout>
