<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-pen-to-square text-indigo-600 me-2"></i> <span x-text="t('props_edit_title')">Editar Propiedad</span> — {{ $property->name }}
                </h2>
                <p class="text-muted small mb-0" x-text="t('props_edit_subtitle')">Actualizar información y fotografía real del inmueble</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('properties.show', $property) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <i class="fa-solid fa-eye me-1"></i> <span x-text="currentLang === 'es' ? 'Ver' : 'View'">Ver</span>
                </a>
                <a href="{{ route('properties.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="t('props_btn_back')">Volver</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{
        imagePreview: null,
        removeImageFlag: false,
        handleFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.imagePreview = URL.createObjectURL(file);
                this.removeImageFlag = false;
            } else {
                this.imagePreview = null;
            }
        },
        markRemove() {
            this.removeImageFlag = true;
            this.imagePreview = null;
            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
        }
    }">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('properties.update', $property) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <!-- Basic Information -->
                    <div class="col-md-7">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_name')">Nombre de la Propiedad</span> <span class="text-danger">*</span></label>
                        <input name="name" value="{{ old('name', $property->name) }}" class="form-control rounded-3 @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_type')">Tipo de Inmueble</span> <span class="text-danger">*</span></label>
                        <select name="property_type" class="form-select rounded-3">
                            <option value="apartment" @selected(old('property_type', $property->property_type) === 'apartment') x-text="t('props_type_apartment')">Apartamento</option>
                            <option value="house" @selected(old('property_type', $property->property_type) === 'house') x-text="t('props_type_house')">Casa</option>
                            <option value="condo" @selected(old('property_type', $property->property_type) === 'condo') x-text="t('props_type_condo')">Condominio</option>
                            <option value="multifamily" @selected(old('property_type', $property->property_type) === 'multifamily') x-text="t('props_type_multifamily')">Multifamiliar</option>
                            <option value="commercial" @selected(old('property_type', $property->property_type) === 'commercial') x-text="t('props_type_commercial')">Comercial</option>
                            <option value="other" @selected(old('property_type', $property->property_type) === 'other') x-text="t('props_type_other')">Otro</option>
                        </select>
                    </div>

                    <!-- Image Management (Real Image, No Demo Stock) -->
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-camera text-indigo-600 me-1"></i> <span x-text="t('props_lbl_photo')">Fotografía del Inmueble (Imagen Real)</span></span>
                            <span class="text-muted fw-normal" style="font-size: 0.75rem;" x-text="t('props_lbl_photo_help')">JPG, PNG, WEBP (Máx. 5MB)</span>
                        </label>

                        <input type="hidden" name="remove_image" :value="removeImageFlag ? 1 : 0">

                        <div class="border rounded-4 p-4 text-center bg-light bg-opacity-50 position-relative">
                            <!-- Existing image in storage -->
                            @if($property->image_path)
                                <div x-show="!removeImageFlag && !imagePreview" class="mb-3">
                                    <p class="small text-muted mb-2" x-text="t('props_photo_current')">Fotografía actual almacenada:</p>
                                    <div class="position-relative d-inline-block">
                                        <img src="{{ $property->image_url }}" alt="{{ $property->name }}" class="rounded-3 shadow-sm border" style="max-height: 220px; max-width: 100%; object-fit: cover;">
                                        <button type="button" @click="markRemove()" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-pill px-2 py-1 shadow" :title="t('props_photo_remove')">
                                            <i class="fa-solid fa-trash me-1"></i> <span x-text="t('props_photo_remove')">Eliminar</span>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            <!-- Preview of new uploaded image -->
                            <template x-if="imagePreview">
                                <div class="mb-3">
                                    <p class="small text-success fw-bold mb-2" x-text="t('props_photo_selected')">Nueva imagen seleccionada:</p>
                                    <div class="position-relative d-inline-block">
                                        <img :src="imagePreview" alt="Vista previa" class="rounded-3 shadow-sm border" style="max-height: 220px; max-width: 100%; object-fit: cover;">
                                        <button type="button" @click="imagePreview = null; if($refs.fileInput) $refs.fileInput.value = '';" class="btn btn-sm btn-secondary position-absolute top-0 end-0 m-2 rounded-circle shadow">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <div x-show="removeImageFlag" class="alert alert-warning py-2 small mb-3">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> <span x-text="t('props_photo_remove_warn')">La imagen actual se eliminará al guardar los cambios.</span>
                                <button type="button" @click="removeImageFlag = false" class="btn btn-sm btn-link p-0 ms-2 text-decoration-none fw-bold" x-text="t('props_photo_undo')">Deshacer</button>
                            </div>

                            <!-- File upload selector -->
                            <div>
                                <label class="btn btn-sm btn-outline-indigo rounded-pill px-3 mb-1" style="cursor: pointer;">
                                    <i class="fa-solid fa-upload me-1"></i> <span x-text="imagePreview || removeImageFlag ? (currentLang === 'es' ? 'Cambiar archivo' : 'Change file') : t('props_photo_change_btn')">Subir o reemplazar fotografía</span>
                                    <input type="file" name="image" x-ref="fileInput" @change="handleFileChange($event)" accept="image/jpeg,image/png,image/jpg,image/webp" class="d-none">
                                </label>
                                <p class="text-muted small mb-0" style="font-size: 0.75rem;" x-text="currentLang === 'es' ? 'Formatos aceptados: JPEG, PNG o WEBP de alta resolución.' : 'Supported formats: High-res JPEG, PNG or WEBP.'">Formatos aceptados: JPEG, PNG o WEBP de alta resolución.</p>
                            </div>
                        </div>
                        @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <!-- Address Information -->
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_address')">Dirección Completa</span> <span class="text-danger">*</span></label>
                        <input name="address" value="{{ old('address', $property->address) }}" class="form-control rounded-3 @error('address') is-invalid @enderror" required>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_city')">Ciudad</span> <span class="text-danger">*</span></label>
                        <input name="city" value="{{ old('city', $property->city) }}" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_state')">Estado / Región</span> <span class="text-danger">*</span></label>
                        <input name="state" value="{{ old('state', $property->state) }}" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_zip')">Código Postal</span> <span class="text-danger">*</span></label>
                        <input name="zip" value="{{ old('zip', $property->zip) }}" class="form-control rounded-3" required>
                    </div>

                    <!-- Operational details -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_rent')">Renta Mensual ($ USD)</span> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent', $property->monthly_rent) }}" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark" x-text="t('props_lbl_bedrooms')">Habitaciones</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}" class="form-control rounded-3" min="0">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark" x-text="t('props_lbl_bathrooms')">Baños</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" class="form-control rounded-3" min="0">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold small text-dark" x-text="t('props_lbl_status')">Estado</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="available" @selected(old('status', $property->status) === 'available') x-text="t('props_status_avail')">Disponible</option>
                            <option value="occupied" @selected(old('status', $property->status) === 'occupied') x-text="t('props_status_occ')">Ocupada</option>
                            <option value="maintenance" @selected(old('status', $property->status) === 'maintenance') x-text="t('props_status_maint')">Mantenimiento</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark" x-text="t('props_lbl_description')">Descripción</label>
                        <textarea name="description" rows="3" class="form-control rounded-3">{{ old('description', $property->description) }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('properties.index') }}" class="btn btn-light border px-4 rounded-3" x-text="t('props_btn_cancel')">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #12343b; border-color: #12343b;">
                        <i class="fa-solid fa-check me-1"></i> <span x-text="t('props_btn_update')">Actualizar Propiedad</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
