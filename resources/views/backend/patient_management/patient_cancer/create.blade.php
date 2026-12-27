@extends('adminlte::page')

@section('title', 'Add Patient Cancer Report')

@section('plugins.Select2', true)

@section('adminlte_css')
    {{-- Existing patient selection and page styles --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/patient_search.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/patient_select.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/patient_select_selection.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/patient_select_dropdown.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/patient_select_states.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/patient_select_responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/patient_cancer_info.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_uploads.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_resp.css') }}">

    {{-- New cancer tabs styles --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/cancer_tabs.css') }}">
@endsection

@section('content')
    <div class="cancer-create-page">

        {{-- Page Header --}}
        <div class="cancer-page-header">
            <div class="cancer-header-content">
                <div class="cancer-header-icon">
                    <i class="fas fa-x-ray"></i>
                </div>

                <div class="cancer-header-text">
                    <h1>Add Patient Cancer Report</h1>
                    <p>Create a patient report with individual cancer records and X-ray findings.</p>
                </div>
            </div>

            <a href="{{ route('patient-cancer-photos.index') }}" class="cancer-back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Reports</span>
            </a>
        </div>

        <div class="container-fluid px-0">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="cancer-validation-alert">
                    <div class="cancer-alert-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>

                    <div class="cancer-alert-content">
                        <h5>Validation Error</h5>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="cancer-form-card">

                <div class="cancer-form-card-header">
                    <div class="cancer-form-heading">
                        <div class="cancer-form-heading-icon">
                            <i class="fas fa-file-medical-alt"></i>
                        </div>

                        <div>
                            <h3>Cancer Report Information</h3>
                            <p>Enter patient details and individual cancer findings.</p>
                        </div>
                    </div>

                    <span class="cancer-required-note">
                        <span>*</span> Required fields
                    </span>
                </div>

                <form action="{{ route('patient-cancer-photos.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    id="cancerReportForm">

                    @csrf

                    <div class="cancer-form-body">

                        {{-- Patient and Total Cancer --}}
                        <div class="row">

                            {{-- Patient Selection --}}
                            <div class="col-lg-7 col-md-12 mb-4">

                                <div class="cancer-section-card patient-select-card">
                                    <div class="cancer-section-heading">
                                        <div class="cancer-section-icon patient-icon">
                                            <i class="fas fa-user-injured"></i>
                                        </div>

                                        <div>
                                            <h4>Patient Selection</h4>
                                            <p>Choose the patient for this cancer report.</p>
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

                                            <select name="patient_id"
                                                id="patientSelect"
                                                class="form-control"
                                                required>

                                                <option value="">Select Patient</option>

                                                @foreach ($patients as $patient)
                                                    <option value="{{ $patient->id }}"
                                                        data-name="{{ strtolower($patient->patient_name) }}"
                                                        data-code="{{ strtolower($patient->patient_code) }}"
                                                        {{ old('patient_id') == $patient->id ? 'selected' : '' }}>

                                                        {{ $patient->patient_name }}

                                                        {{ $patient->patient_code
                                                            ? ' (' . $patient->patient_code . ')'
                                                            : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <small class="cancer-field-hint">
                                            <i class="fas fa-search"></i>
                                            Search by patient name or patient code.
                                        </small>
                                    </div>
                                </div>

                                {{-- Patient Information --}}
                                <div class="cancer-patient-info-card mt-3" id="patientInfoCard">

                                    <div class="cancer-patient-info-header">
                                        <div class="cancer-patient-info-icon">
                                            <i class="fas fa-id-card"></i>
                                        </div>

                                        <div>
                                            <h4>Patient Information</h4>
                                            <p>Selected patient details will appear here.</p>
                                        </div>
                                    </div>

                                    <div class="cancer-patient-info-body" id="patientInformation">
                                        <div class="patient-empty-state">
                                            <div class="patient-empty-state-icon">
                                                <i class="fas fa-user"></i>
                                            </div>

                                            <h5>Select a Patient</h5>
                                            <p>Search and select a patient to view details.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Total Cancer --}}
                            <div class="col-lg-5 col-md-12 mb-4">

                                <div class="cancer-section-card total-cancer-card h-100">
                                    <div class="cancer-section-heading">
                                        <div class="cancer-section-icon total-icon">
                                            <i class="fas fa-notes-medical"></i>
                                        </div>

                                        <div>
                                            <h4>Cancer Information</h4>
                                            <p>Set the number of individual cancer records.</p>
                                        </div>
                                    </div>

                                    <div class="cancer-field-group">
                                        <label for="total_cancer">
                                            Total Cancer <span class="required-star">*</span>
                                        </label>

                                        <div class="cancer-input-wrapper">
                                            <span class="cancer-input-icon">
                                                <i class="fas fa-calculator"></i>
                                            </span>

                                            <input type="number"
                                                name="total_cancer"
                                                id="total_cancer"
                                                class="form-control"
                                                min="1"
                                                max="50"
                                                value="{{ old('total_cancer', 1) }}"
                                                placeholder="Enter total cancer count"
                                                required>
                                        </div>

                                        <small class="cancer-field-hint">
                                            <i class="fas fa-info-circle"></i>
                                            Enter the number of cancers. One tab will be generated for each cancer.
                                        </small>
                                    </div>

                                    <div class="cancer-count-note">
                                        <i class="fas fa-shield-alt"></i>
                                        <span>Each cancer record will have its own date, X-ray images and description.</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- General Patient Remarks --}}
                        <div class="cancer-content-section">

                            <div class="cancer-section-heading">
                                <div class="cancer-section-icon remarks-icon">
                                    <i class="fas fa-comment-medical"></i>
                                </div>

                                <div>
                                    <h4>Patient Cancer Remarks</h4>
                                    <p>Add general clinical notes or relevant observations.</p>
                                </div>
                            </div>

                            <div class="cancer-field-group">
                                <label for="cancer_remarks">General Remarks</label>

                                <textarea name="cancer_remarks"
                                    id="cancer_remarks"
                                    class="form-control cancer-textarea"
                                    rows="6"
                                    placeholder="Enter patient cancer remarks...">{{ old('cancer_remarks') }}</textarea>
                            </div>
                        </div>

                        {{-- Dynamic Cancer Records --}}
                        <div class="cancer-record-section">

                            <div class="cancer-record-heading">
                                <div>
                                    <h4>
                                        <i class="fas fa-layer-group"></i>
                                        Individual Cancer Records
                                    </h4>

                                    <p>Each cancer has its own date, X-ray images and description.</p>
                                </div>

                                <span class="cancer-record-count" id="cancerRecordCount">
                                    1 Record
                                </span>
                            </div>

                            {{-- Generated tab buttons --}}
                            <div class="cancer-tabs-navigation"
                                id="cancerTabsNavigation"
                                role="tablist">
                            </div>

                            {{-- Generated cancer forms --}}
                            <div class="cancer-tabs-content"
                                id="cancerTabsContent">
                            </div>

                        </div>

                    </div>

                    {{-- Form Footer --}}
                    <div class="cancer-form-footer">

                        <div class="cancer-footer-note">
                            <i class="fas fa-lock"></i>
                            <span>Please review all cancer records before saving.</span>
                        </div>

                        <div class="cancer-footer-actions">

                            <button type="reset" class="cancer-reset-btn">
                                <i class="fas fa-redo"></i>
                                Reset
                            </button>

                            <button type="submit" class="cancer-submit-btn">
                                <i class="fas fa-save"></i>
                                Save Report
                            </button>

                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        window.oldCancerEntries = @json(old('cancers', []));
    </script>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    {{-- General remarks editor --}}
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/create_page/patient_cancer_editor.js') }}"></script>

    {{-- Dynamic cancer tabs and image previews --}}
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/create_page/cancer_tabs.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/create_page/cancer_image_preview.js') }}"></script>

    {{-- Existing patient search --}}
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_init.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_events.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_dropdown.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_helpers.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_filter.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/create_page/patient_cancer_ajax.js') }}"></script>
@endsection