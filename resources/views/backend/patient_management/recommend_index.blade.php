@extends('adminlte::page')

@section('title', 'Referred Patients')

@section('adminlte_css')
    {{-- Filter Part CSS --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_resp.css') }}">
@stop

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-0 text-success">
                <i class="fas fa-star"></i> Referred Patients
            </h1>
            <small class="text-muted">
                Patients marked as referred
            </small>
        </div>

        <div class="d-flex gap-2">

            {{-- Back to All Patients --}}
            <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> All Patients
            </a>
            {{-- Add Patient --}}
            <a href="{{ route('patients.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Add Patient
            </a>

            <button id="delete-selected" class="btn btn-danger btn-sm d-none">
                <i class="fas fa-trash"></i> Delete Selected
            </button>
        </div>
    </div>
    {{-- Filter --}}
    @include('backend.patient_management.filter.filter')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/index_page/patient_age.css') }}">

    {{-- Table --}}
    <div class="card shadow-sm border-success">
        <div class="card-header bg-success text-white">
            <strong>Referred Patients List</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped table-hover text-nowrap w-100" id="patientsRefTable">
                <thead class="table-dark">
                    <tr>
                        <th width="30">
                            <input type="checkbox" id="select-all">
                        </th>
                        <th>#</th>
                        <th>Phone</th>
                        <th>Patient Code</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Is Emergency?</th>
                        <th>Is Treatment?</th>
                        <th>Is Investigated?</th>
                        <th>Is Cancer?</th>
                        <th>Total Cancer</th>
                        <th>Date Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <div style="height: 50px;"></div>

    <iframe id="downloadFrame" style="display:none;"></iframe>
    @include('backend.patient_management.modals.index_page.select_modal')
@stop

@section('js')
    <script>
        window.recommendRoutes = {
            recommend: "{{ route('patients.recommend') }}"
        };
    </script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_filter_age.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_shared_filter.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_ref_ajax_file.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_ref_ajax_filter.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_all.js') }}"></script>
@stop
