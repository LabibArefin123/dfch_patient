@extends('adminlte::page')

@section('title', 'Patient Cancer Reports')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_cancer/index_page/cancer_responsive.css') }}">
@stop

@section('content')
    @include('backend.patient_management.patient_cancer.partial_page.index_page.header_part')
    @include('backend.patient_management.modals.patient_cancer.index_page.patient_sync_modal')
    @include('backend.patient_management.modals.patient_cancer.index_page.full_description_modal')
    
    <div class="cancer-page">
        {{-- Summary --}}
        @include('backend.patient_management.patient_cancer.partial_page.index_page.part_1')
        {{-- Main Table --}}
        <div class="cancer-main-card">
            @include('backend.patient_management.patient_cancer.partial_page.index_page.part_2_header')
            {{-- Search Toolbar --}}
            @include('backend.patient_management.patient_cancer.partial_page.index_page.part_2_a')
            {{-- DataTable --}}
            @include('backend.patient_management.patient_cancer.partial_page.index_page.part_2_b')
            {{-- Footer part --}}
            @include('backend.patient_management.patient_cancer.partial_page.index_page.part_2_footer')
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

    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/index_page/cancer_datatable.js') }}">
    </script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/index_page/cancer_description.js') }}">
    </script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/index_page/cancer_actions.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/index_page/cancer_sync.js') }}"></script>
@stop
