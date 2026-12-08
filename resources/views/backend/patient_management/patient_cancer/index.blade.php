
@extends('adminlte::page')

@section('title', 'Patient Cancer Reports')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_responsive.css') }}">
@stop

@section('content_header')
    @include('backend.patient_management.patient_cancer.partial_page.index_page.header_part')
@stop

@section('content')

    @include('backend.patient_management.modals.patient_cancer.index_page.patient_sync_modal')
    @include('backend.patient_management.modals.patient_cancer.index_page.full_description_modal')

    <div class="cancer-page">

        {{-- Summary --}}
        <div class="row cancer-summary-row">

            <div class="col-md-6 col-xl-3">
                <div class="cancer-summary-card">
                    <div class="cancer-summary-icon reports">
                        <i class="fas fa-file-medical-alt"></i>
                    </div>
                    <div>
                        <span>Total Reports</span>
                        <h3>{{ number_format($totalReports) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="cancer-summary-card">
                    <div class="cancer-summary-icon patients">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <span>Patients With Reports</span>
                        <h3>{{ number_format($patientsWithReports) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="cancer-summary-card">
                    <div class="cancer-summary-icon images">
                        <i class="fas fa-x-ray"></i>
                    </div>
                    <div>
                        <span>Report Management</span>
                        <h3>Active</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="cancer-summary-card">
                    <div class="cancer-summary-icon sync">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div>
                        <span>Patient Sync</span>
                        <h3>Available</h3>
                    </div>
                </div>
            </div>

        </div>

        {{-- Main Table --}}
        <div class="cancer-main-card">

            <div class="cancer-table-header">

                <div>
                    <h5>
                        <i class="fas fa-folder-open"></i>
                        Cancer Report Records
                    </h5>
                    <p>Browse and manage patient cancer history and X-ray records.</p>
                </div>

                <div class="cancer-table-status">
                    <span class="cancer-status-dot"></span>
                    Live Records
                </div>

            </div>

            {{-- Search Toolbar --}}
            <div class="cancer-toolbar">

                <div class="cancer-search-wrapper">
                    <i class="fas fa-search"></i>

                    <input type="text"
                        id="patientCancerSearch"
                        class="form-control"
                        placeholder="Search patient name, code or remarks...">

                    <button type="button" id="clearCancerSearch" title="Clear search">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="cancer-toolbar-info">
                    <i class="fas fa-info-circle"></i>
                    Search updates automatically
                </div>

            </div>

            {{-- DataTable --}}
            <div class="cancer-table-wrapper">

                <table class="table cancer-data-table"
                    id="cancerReportsTable"
                    width="100%">

                    <thead>
                        <tr>
                            <th width="55">#</th>
                            <th>Patient</th>
                            <th width="110">Total Cancer</th>
                            <th width="145">X-Ray Images</th>
                            <th>Description</th>
                            <th>Remarks</th>
                            <th width="125">Date</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>

                    <tbody></tbody>

                </table>

            </div>

            <div class="cancer-table-footer">
                <span>
                    <i class="fas fa-shield-alt"></i>
                    Patient medical records are managed securely.
                </span>
            </div>

        </div>

    </div>

    {{-- Image Preview Modal --}}
    <div class="modal fade" id="cancerImageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content cancer-image-modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-x-ray text-danger mr-2"></i>
                        X-Ray Image Preview
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body text-center">
                    <img src=""
                        id="cancerImagePreview"
                        class="cancer-large-image"
                        alt="X-Ray Preview">
                </div>

            </div>
        </div>
    </div>

@stop

@section('js')

    <script>
        window.PatientCancerConfig = {
            dataUrl: @json(route('patient-cancer-photos.index')),
            syncUrl: @json(route('patient-cancer-photos.sync')),
            showUrl: @json(route('patient-cancer-photos.show', '__ID__')),
            editUrl: @json(route('patient-cancer-photos.edit', '__ID__')),
            destroyUrl: @json(route('patient-cancer-photos.destroy', '__ID__')),
            csrf: @json(csrf_token())
        };
    </script>

    <script src="{{ asset('js/backend/patient_management/patient_cancer/index_page/cancer_datatable.js') }}"></script>
    <script src="{{ asset('js/backend/patient_management/patient_cancer/index_page/cancer_description.js') }}"></script>
    <script src="{{ asset('js/backend/patient_management/patient_cancer/index_page/cancer_actions.js') }}"></script>
    <script src="{{ asset('js/backend/patient_management/patient_cancer/index_page/cancer_sync.js') }}"></script>

@stop
