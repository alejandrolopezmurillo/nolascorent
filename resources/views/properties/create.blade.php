<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="heading-font fw-bold text-xl text-dark mb-0">
                    <i class="fa-solid fa-plus text-indigo-600 me-2"></i> <span x-text="t('props_create_title')">Nueva Propiedad</span>
                </h2>
                <p class="text-muted small mb-0" x-text="t('props_create_subtitle')">Registrar un nuevo inmueble en el catálogo con imagen real</p>
            </div>
            <a href="{{ route('properties.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> <span x-text="t('props_btn_back')">Volver</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{
        imagePreview: null,
        handleFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.imagePreview = URL.createObjectURL(file);
            } else {
                this.imagePreview = null;
            }
        },
        removeImage() {
            this.imagePreview = null;
            if (this.$refs.fileInput) this.$refs.fileInput.value = '';
        }
    }">
        <div class="bg-white rounded-4 border shadow-sm p-4 p-md-5">
            <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <!-- Basic Information -->
                    <div class="col-md-7">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_name')">Nombre de la Propiedad</span> <span class="text-danger">*</span></label>
                        <input name="name" value="{{ old('name') }}" class="form-control rounded-3 @error('name') is-invalid @enderror" :placeholder="currentLang === 'es' ? 'Ej: Residencia San Patricio 4B' : 'E.g., St. Patrick Residence 4B'" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_type')">Tipo de Inmueble</span> <span class="text-danger">*</span></label>
                        <select name="property_type" class="form-select rounded-3">
                            <option value="apartment" @selected(old('property_type') === 'apartment') x-text="t('props_type_apartment')">Apartamento</option>
                            <option value="house" @selected(old('property_type') === 'house') x-text="t('props_type_house')">Casa</option>
                            <option value="condo" @selected(old('property_type') === 'condo') x-text="t('props_type_condo')">Condominio</option>
                            <option value="multifamily" @selected(old('property_type') === 'multifamily') x-text="t('props_type_multifamily')">Multifamiliar</option>
                            <option value="commercial" @selected(old('property_type') === 'commercial') x-text="t('props_type_commercial')">Comercial</option>
                            <option value="other" @selected(old('property_type') === 'other') x-text="t('props_type_other')">Otro</option>
                        </select>
                    </div>

                    <!-- Image Upload (Real File Input, No Demo Images) -->
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark d-flex justify-content-between align-items-center">
                            <span><i class="fa-solid fa-camera text-indigo-600 me-1"></i> <span x-text="t('props_lbl_photo')">Fotografía Real del Inmueble (Sin fotos demo)</span></span>
                            <span class="text-muted fw-normal" style="font-size: 0.75rem;" x-text="t('props_lbl_photo_help')">JPG, PNG, WEBP (Máx. 5MB)</span>
                        </label>

                        <div class="border border-2 border-dashed rounded-4 p-4 text-center bg-light bg-opacity-50 position-relative"
                             style="border-color: #cbd5e1 !important;">
                            
                            <template x-if="!imagePreview">
                                <div>
                                    <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 d-inline-flex align-items-center justify-content-center mb-2">
                                        <i class="fa-solid fa-cloud-arrow-up fs-4"></i>
                                    </div>
                                    <p class="small text-dark fw-semibold mb-1" x-text="t('props_photo_dropzone')">Haz clic para seleccionar o arrastra una imagen real aquí</p>
                                    <p class="text-muted small mb-3" style="font-size: 0.78rem;" x-text="t('props_photo_desc')">Esta foto se mostrará directamente en el catálogo y en la administración.</p>
                                    <input type="file" name="image" x-ref="fileInput" @change="handleFileChange($event)" accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control form-control-sm mx-auto" style="max-width: 320px;">
                                </div>
                            </template>

                            <template x-if="imagePreview">
                                <div class="position-relative d-inline-block">
                                    <img :src="imagePreview" alt="Vista previa" class="rounded-3 shadow-sm border" style="max-height: 240px; max-width: 100%; object-fit: cover;">
                                    <button type="button" @click="removeImage()" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle shadow" :title="t('props_photo_remove')">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                            </template>
                        </div>
                        @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <!-- Address Information -->
                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_address')">Dirección Completa</span> <span class="text-danger">*</span></label>
                        <input name="address" value="{{ old('address') }}" class="form-control rounded-3 @error('address') is-invalid @enderror" :placeholder="currentLang === 'es' ? 'Calle, número, urbanización' : 'Street name, number, suite'" required>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-5">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_city')">Ciudad</span> <span class="text-danger">*</span></label>
                        <input name="city" value="{{ old('city') }}" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_state')">Estado / Región</span> <span class="text-danger">*</span></label>
                        <input name="state" value="{{ old('state') }}" class="form-control rounded-3" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_zip')">Código Postal</span> <span class="text-danger">*</span></label>
                        <input name="zip" value="{{ old('zip') }}" class="form-control rounded-3" required>
                    </div>

                    <!-- Operational details -->
                    <div class="col-md-4">
                        <label class="form-label fw-bold small text-dark"><span x-text="t('props_lbl_rent')">Renta Mensual ($ USD)</span> <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="monthly_rent" value="{{ old('monthly_rent') }}" class="form-control" placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark" x-text="t('props_lbl_bedrooms')">Habitaciones</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms') }}" class="form-control rounded-3" min="0">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-dark" x-text="t('props_lbl_bathrooms')">Baños</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms') }}" class="form-control rounded-3" min="0">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-bold small text-dark" x-text="t('props_lbl_status')">Estado</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="available" @selected(old('status') === 'available') x-text="t('props_status_avail')">Disponible</option>
                            <option value="occupied" @selected(old('status') === 'occupied') x-text="t('props_status_occ')">Ocupada</option>
                            <option value="maintenance" @selected(old('status') === 'maintenance') x-text="t('props_status_maint')">Mantenimiento</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-bold small text-dark" x-text="t('props_lbl_description')">Descripción</label>
                        <textarea name="description" rows="3" class="form-control rounded-3" :placeholder="currentLang === 'es' ? 'Detalles de amenidades, estacionamiento, políticas...' : 'Amenities, parking, pet policies, specifications...'">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('properties.index') }}" class="btn btn-light border px-4 rounded-3" x-text="t('props_btn_cancel')">Cancelar</a>
                    <button type="submit" class="btn btn-primary px-4 rounded-3" style="background: #12343b; border-color: #12343b;">
                        <i class="fa-solid fa-check me-1"></i> <span x-text="t('props_btn_save')">Guardar Propiedad</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
