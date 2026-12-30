@extends('adminlte::page')

@section('title', 'Referred Patients')

@section('adminlte_css')
    {{-- Filter Part CSS --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_resp.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/index_page/patient_age.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_refer_part/refer_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_refer_part/refer_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_refer_part/refer_resp.css') }}">
@stop

@section('content')

@section('content')
    <div class="refer-patients-page">
        {{-- Page Header --}}
        <div class="refer-header">
            <div class="refer-heading-content">
                <div class="refer-heading-icon">
                    <i class="fas fa-user-check"></i>
                </div>

                <div>
                    <h1>Referred Patients</h1>
                    <p>Manage and monitor patients marked as referred.</p>
                </div>
            </div>

            <div class="refer-header-actions">

                <a href="{{ route('patients.index') }}" class="refer-btn refer-btn-outline">
                    <i class="fas fa-arrow-left"></i>
                    <span>All Patients</span>
                </a>

                <a href="{{ route('patients.create') }}" class="refer-btn refer-btn-primary">
                    <i class="fas fa-plus"></i>
                    <span>Add Patient</span>
                </a>

                <button id="delete-selected" class="refer-btn refer-btn-danger d-none">
                    <i class="fas fa-trash-alt"></i>
                    <span>Delete Selected</span>
                </button>

            </div>
        </div>

        {{-- Filters --}}
        <div class="refer-filter-wrapper">
            @include('backend.patient_management.filter.filter')
        </div>

        {{-- Patients Table --}}
        <div class="refer-table-card">

            <div class="refer-table-header">
                <div class="refer-table-title">
                    <div class="refer-table-title-icon">
                        <i class="fas fa-users"></i>
                    </div>

                    <div>
                        <h5>Referred Patients List</h5>
                        <small>Patient records and referral information</small>
                    </div>
                </div>

                <div class="refer-table-indicator">
                    <span></span>
                    Referral Records
                </div>
            </div>

            <div class="refer-table-body">
                <div class="table-responsive">

                    <table class="table table-hover text-nowrap w-100" id="patientsRefTable">

                        <thead>
                            <tr>
                                <th width="35">
                                    <input type="checkbox" id="select-all">
                                </th>
                                <th>#</th>
                                <th>Photo</th>
                                <th>Patient Code</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Phone</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Emergency</th>
                                <th>Treatment</th>
                                <th>Investigated</th>
                                <th>Cancer</th>
                                <th>Total Cancer</th>
                                <th>Date Added</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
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
