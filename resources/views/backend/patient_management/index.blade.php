@extends('adminlte::page')

@section('title', 'Patients List')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/index_page/patient_lost_data.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/index_page/patient_image.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/index_page/patient_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/index_page/patient_search.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/index_page/patient_age.css') }}">
    {{-- Filter Part CSS --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/filter_part/filter_resp.css') }}">
@stop

@section('content')
    @include('backend.patient_management.partial_pages.index_page.header_part')
    {{-- Filter Form --}}
    @include('backend.patient_management.filter.filter')

    <div class="patient-table-card">

        <div class="card-body">

            <div class="patient-table-scroll">

                <table class="table table-striped table-hover text-nowrap w-100" id="patientsTable">

                    <thead>
                        <tr>
                            <th width="30">
                                <input type="checkbox" id="select-all">
                            </th>
                            <th>#</th>
                            <th>Photo</th>
                            <th width="90">Status</th>
                            <th>Patient Code</th>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Location</th>
                            <th>Referred</th>
                            <th>Treatment</th>
                            <th>Investigation</th>
                            <th>Old Cancer</th>
                            <th>Cancer Report</th>
                            <th>Date Added</th>
                            <th width="170">Actions</th>
                        </tr>
                    </thead>

                </table>

            </div>

        </div>

    </div>

    @include('backend.patient_management.modals.index_page.patient_emergency_modal')
    @include('backend.patient_management.modals.index_page.import_file_modal')
    @include('backend.patient_management.modals.index_page.no_filter_modal')
    @include('backend.patient_management.modals.index_page.progress_modal')
    @include('backend.patient_management.modals.index_page.select_modal')
    @include('backend.patient_management.modals.index_page.patient_photo_info_modal')
    @include('backend.patient_management.modals.index_page.patient_summary_modal')
    @include('backend.patient_management.modals.index_page.patient_summary_document_overlay')
    @include('backend.patient_management.modals.index_page.patient_summary_cancer_overlay')
    @include('backend.patient_management.modals.index_page.patient_view_modal')
    @include('backend.patient_management.modals.index_page.patient_view_modal_animation')
    @include('backend.patient_management.modals.index_page.patient_notification_modal')
    @include('backend.patient_management.modals.index_page.patient_close_modal')
    <iframe id="downloadFrame" style="display:none;"></iframe>
    <div style="height: 50px;"></div>
@stop

@section('js')
    @include('backend.asset_management.js_part.patient_page.index_page.index')
@endsection
