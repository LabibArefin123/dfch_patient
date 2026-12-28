
@php
    $isEdit = $isEdit ?? false;
    $report = $patientCancerPhoto ?? null;
    $oldPhotos = $oldPhotos ?? [];
    $photoLastUpdated = $photoLastUpdated ?? [];
@endphp

<div class="cancer-create-page">

    {{-- Page Header --}}
    <div class="cancer-page-header">
        <div class="cancer-header-content">
            <div class="cancer-header-icon">
                <i class="fas fa-x-ray"></i>
            </div>

            <div class="cancer-header-text">
                <h1>{{ $isEdit ? 'Edit Patient Cancer Report' : 'Add Patient Cancer Report' }}</h1>
                <p>
                    {{ $isEdit
                        ? 'Update patient cancer information and X-ray findings.'
                        : 'Create a patient report with cancer information and X-ray findings.' }}
                </p>
            </div>
        </div>

        <a href="{{ route('patient-cancer-photos.index') }}" class="cancer-back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Reports
        </a>
    </div>

    <div class="container-fluid">

        {{-- Validation --}}
        @if ($errors->any())
            <div class="cancer-validation-alert">
                <div class="cancer-alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>

                <div class="cancer-alert-content">
                    <h5>Please check the following errors</h5>

                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="cancer-form-card">

            {{-- Form Header --}}
            <div class="cancer-form-card-header">
                <div class="cancer-form-heading">
                    <div class="cancer-form-heading-icon">
                        <i class="fas fa-file-medical"></i>
                    </div>

                    <div>
                        <h3>Cancer Report Information</h3>
                        <p>Patient details, cancer count and medical findings.</p>
                    </div>
                </div>

                <div class="cancer-required-note">
                    <span>*</span> Required fields
                </div>
            </div>

            <form
                action="{{ $isEdit
                    ? route('patient-cancer-photos.update', $report->id)
                    : route('patient-cancer-photos.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="cancer-form-body">

                    {{-- =========================================
                         PATIENT & CANCER INFORMATION
                    ========================================== --}}
                    <div class="row">

                        {{-- Patient Selection and Information --}}
                        <div class="col-lg-7 col-md-12 mb-3">

                            <div class="cancer-section-card">

                                <div class="cancer-section-heading">
                                    <div class="cancer-section-icon patient-icon">
                                        <i class="fas fa-user-injured"></i>
                                    </div>

                                    <div>
                                        <h4>Patient Information</h4>
                                        <p>Select and review the associated patient.</p>
                                    </div>
                                </div>

                                <div class="cancer-field-group">

                                    <label for="patientSelect">
                                        Patient <span class="required-star">*</span>
                                    </label>

                                    <div class="cancer-input-wrapper patient-select-wrapper">

                                        <span class="cancer-input-icon">
                                            <i class="fas fa-user"></i>
                                        </span>

                                        <select
                                            name="{{ $isEdit ? '' : 'patient_id' }}"
                                            id="patientSelect"
                                            class="form-control"
                                            {{ $isEdit ? 'disabled' : '' }}
                                            {{ $isEdit ? '' : 'required' }}
                                        >

                                            @if ($isEdit)
                                                <option value="{{ $report->patient->id }}" selected>
                                                    {{ $report->patient->patient_name }}
                                                    {{ $report->patient->patient_code
                                                        ? ' (' . $report->patient->patient_code . ')'
                                                        : '' }}
                                                </option>
                                            @else
                                                <option value="">Select Patient</option>

                                                @foreach ($patients as $patient)
                                                    <option
                                                        value="{{ $patient->id }}"
                                                        data-name="{{ strtolower($patient->patient_name) }}"
                                                        data-code="{{ strtolower($patient->patient_code ?? '') }}"
                                                        {{ old('patient_id') == $patient->id ? 'selected' : '' }}
                                                    >
                                                        {{ $patient->patient_name }}
                                                        {{ $patient->patient_code
                                                            ? ' (' . $patient->patient_code . ')'
                                                            : '' }}
                                                    </option>
                                                @endforeach
                                            @endif

                                        </select>

                                        @if ($isEdit)
                                            <input
                                                type="hidden"
                                                name="patient_id"
                                                value="{{ $report->patient->id }}"
                                            >
                                        @endif

                                    </div>

                                    <small class="cancer-field-hint">
                                        <i class="fas fa-info-circle"></i>

                                        {{ $isEdit
                                            ? 'The associated patient cannot be changed.'
                                            : 'Search by patient name or patient code.' }}
                                    </small>

                                </div>

                                {{-- Patient Information AJAX --}}
                                <div id="patientInfoCard" class="cancer-patient-information-card">

                                    <div class="card-header">
                                        <strong>Patient Information</strong>
                                    </div>

                                    <div class="card-body">
                                        <div id="patientInformation">

                                            <div class="patient-empty-state">
                                                <div class="patient-empty-state-icon">
                                                    <i class="fas fa-user-injured"></i>
                                                </div>

                                                <h5>
                                                    {{ $isEdit ? 'Patient Information' : 'Select a Patient' }}
                                                </h5>

                                                <p>
                                                    {{ $isEdit
                                                        ? 'Patient information will be loaded here.'
                                                        : 'Search and select a patient to view details.' }}
                                                </p>
                                            </div>

                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- Cancer Count and Date --}}
                        <div class="col-lg-5 col-md-12 mb-3">

                            <div class="cancer-section-card">

                                <div class="cancer-section-heading">
                                    <div class="cancer-section-icon total-icon">
                                        <i class="fas fa-notes-medical"></i>
                                    </div>

                                    <div>
                                        <h4>Cancer Details</h4>
                                        <p>Enter the cancer count and report date.</p>
                                    </div>
                                </div>

                                {{-- Total Cancer --}}
                                <div class="cancer-field-group mb-4">

                                    <label for="total_cancer">
                                        Total Cancer <span class="required-star">*</span>
                                    </label>

                                    <div class="cancer-input-wrapper">

                                        <span class="cancer-input-icon">
                                            <i class="fas fa-calculator"></i>
                                        </span>

                                        <input
                                            type="number"
                                            name="total_cancer"
                                            id="total_cancer"
                                            class="form-control @error('total_cancer') is-invalid @enderror"
                                            min="0"
                                            value="{{ old('total_cancer', $report->total_cancer ?? 1) }}"
                                            placeholder="Enter total cancer count"
                                            required
                                        >

                                    </div>

                                    @error('total_cancer')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                    <small class="cancer-field-hint">
                                        <i class="fas fa-info-circle"></i>
                                        Enter the total number of cancers.
                                    </small>

                                </div>

                                {{-- Cancer Date: Immediately After Total Cancer --}}
                                <div class="cancer-field-group">

                                    <label for="cancer_date">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        Cancer Date <span class="required-star">*</span>
                                    </label>

                                    <div class="cancer-input-wrapper">

                                        <span class="cancer-input-icon">
                                            <i class="fas fa-calendar-check"></i>
                                        </span>

                                        <input
                                            type="date"
                                            name="cancer_date"
                                            id="cancer_date"
                                            class="form-control @error('cancer_date') is-invalid @enderror"
                                            value="{{ old(
                                                'cancer_date',
                                                $report && $report->cancer_date
                                                    ? $report->cancer_date->format('Y-m-d')
                                                    : ''
                                            ) }}"
                                            required
                                        >

                                    </div>

                                    @error('cancer_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                    <small class="cancer-field-hint">
                                        <i class="fas fa-info-circle"></i>
                                        Select the cancer diagnosis/report date.
                                    </small>

                                </div>

                                <div class="cancer-count-note">
                                    <i class="fas fa-shield-alt"></i>

                                    <span>
                                        Please verify the cancer count and date before submitting the report.
                                    </span>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- =========================================
                         CANCER REMARKS
                    ========================================== --}}
                    <div class="cancer-content-section">

                        <div class="cancer-section-heading">
                            <div class="cancer-section-icon remarks-icon">
                                <i class="fas fa-comment-medical"></i>
                            </div>

                            <div>
                                <h4>Patient Cancer Remarks</h4>
                                <p>Additional medical information and observations.</p>
                            </div>
                        </div>

                        <div class="cancer-field-group">

                            <textarea
                                name="cancer_remarks"
                                id="cancer_remarks"
                                class="form-control cancer-textarea"
                                rows="6"
                                placeholder="Enter patient cancer remarks..."
                            >{{ old('cancer_remarks', $report->cancer_remarks ?? '') }}</textarea>

                        </div>

                    </div>

                    {{-- =========================================
                         EXISTING IMAGES - EDIT ONLY
                    ========================================== --}}
                    @if ($isEdit)

                        <div class="cancer-content-section">

                            <div class="cancer-section-heading">
                                <div class="cancer-section-icon upload-icon">
                                    <i class="fas fa-images"></i>
                                </div>

                                <div>
                                    <h4>Existing X-Ray Images</h4>
                                    <p>Review existing images and select unwanted images for deletion.</p>
                                </div>
                            </div>

                            @if (count($oldPhotos))

                                <div class="row" id="existingImageContainer">

                                    @foreach ($oldPhotos as $photoIndex => $photo)

                                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3 existing-image-card">

                                            <div class="card preview-card h-100">

                                                <a
                                                    href="{{ asset($photo) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                >
                                                    <img
                                                        src="{{ asset($photo) }}"
                                                        class="card-img-top preview-image"
                                                        alt="Existing X-Ray image"
                                                    >
                                                </a>

                                                <div class="card-body">

                                                    <small class="text-muted d-block mb-2">
                                                        <i class="fas fa-clock mr-1"></i>

                                                        {{ !empty($photoLastUpdated[$photo])
                                                            ? $photoLastUpdated[$photo]->format('d M Y, h:i A')
                                                            : 'Unknown' }}
                                                    </small>

                                                    <div class="form-check">

                                                        <input
                                                            class="form-check-input delete-image-checkbox"
                                                            type="checkbox"
                                                            name="delete_images[]"
                                                            value="{{ $photo }}"
                                                            id="delete_image_{{ $photoIndex }}"
                                                        >

                                                        <label
                                                            class="form-check-label text-danger"
                                                            for="delete_image_{{ $photoIndex }}"
                                                        >
                                                            Delete Image
                                                        </label>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                <div class="cancer-empty-upload">
                                    <i class="far fa-folder-open"></i>
                                    <span>No existing X-Ray images found.</span>
                                </div>

                            @endif

                        </div>

                    @endif

                    {{-- =========================================
                         UPLOAD NEW IMAGES
                    ========================================== --}}
                    <div class="cancer-content-section">

                        <div class="cancer-section-heading">
                            <div class="cancer-section-icon upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>

                            <div>
                                <h4>
                                    {{ $isEdit ? 'Upload New X-Ray Images' : 'Upload X-Ray Images' }}
                                </h4>

                                <p>
                                    Select one or multiple X-Ray images for this report.
                                </p>
                            </div>
                        </div>

                        <div class="cancer-upload-area">

                            <div class="cancer-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>

                            <div class="cancer-upload-text">
                                <h5>Select X-Ray Images</h5>

                                <p>
                                    JPG, JPEG, PNG and other supported image formats.
                                </p>
                            </div>

                            <input
                                type="file"
                                name="xray_photo[]"
                                id="xray_photo"
                                class="cancer-file-input"
                                multiple
                                accept="image/*"
                            >

                            <small class="cancer-field-hint">
                                <i class="fas fa-info-circle"></i>
                                You can select multiple images. New selections will be previewed below.
                            </small>

                        </div>

                        {{-- Existing JS preview target --}}
                        <div class="cancer-preview-wrapper">

                            <div class="preview-heading">
                                <h5>
                                    <i class="fas fa-images mr-1"></i>
                                    Selected Image Previews
                                </h5>
                            </div>

                            <div class="row" id="previewContainer"></div>

                        </div>

                    </div>

                    {{-- =========================================
                         X-RAY DESCRIPTION
                    ========================================== --}}
                    <div class="cancer-content-section">

                        <div class="cancer-section-heading">
                            <div class="cancer-section-icon description-icon">
                                <i class="fas fa-notes-medical"></i>
                            </div>

                            <div>
                                <h4>X-Ray Description</h4>
                                <p>Write detailed findings from the X-Ray examination.</p>
                            </div>
                        </div>

                        <div class="cancer-field-group">

                            <textarea
                                name="{{ $isEdit ? 'xray_description' : 'xray_description[]' }}"
                                id="xray_description"
                                class="form-control cancer-textarea"
                                rows="7"
                                placeholder="Enter detailed X-Ray description..."
                            >{{ old(
                                $isEdit ? 'xray_description' : 'xray_description.0',
                                $report->xray_description ?? ''
                            ) }}</textarea>

                        </div>

                    </div>

                </div>

                {{-- =========================================
                     FORM FOOTER
                ========================================== --}}
                <div class="cancer-form-footer">

                    <div class="cancer-footer-note">
                        <i class="fas fa-lock"></i>
                        Patient medical information is handled securely.
                    </div>

                    <div class="cancer-footer-actions">

                        <button type="reset" class="cancer-reset-btn">
                            <i class="fas fa-redo"></i>
                            Reset
                        </button>

                        <button type="submit" class="cancer-submit-btn">
                            <i class="fas fa-save"></i>

                            {{ $isEdit ? 'Update Report' : 'Save Report' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
