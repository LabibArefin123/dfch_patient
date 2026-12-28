
@extends('adminlte::page')

@section('title', 'Add Patient Cancer Report')

@section('plugins.Select2', true)

@section('adminlte_css')

    {{-- Patient Selection --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/select_search/patient_search.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/select_search/patient_select.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/select_search/patient_select_selection.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/select_search/patient_select_dropdown.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/select_search/patient_select_states.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/select_search/patient_select_responsive.css') }}">

    {{-- Patient Cancer Information --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/cancer_info/patient_cancer_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/cancer_info/patient_cancer_info_grid.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/cancer_info/patient_cancer_status_docs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/cancer_info/patient_cancer_info_states.css') }}">

    {{-- Create Page --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_uploads.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/create_page/create_resp.css') }}">

@endsection

@section('content')
    @include('backend.patient_management.patient_cancer.partial_page.partials._form', [
        'isEdit' => false,
        'patientCancerPhoto' => null,
        'oldPhotos' => [],
        'photoLastUpdated' => [],
    ])
@stop

@section('js')

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    {{-- CKEditor --}}
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/create_page/patient_cancer_editor.js') }}"></script>

    {{-- X-Ray Image Preview --}}
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/create_page/patient-cancer-image-preview.js') }}"></script>

    {{-- Patient Search --}}
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_init.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_events.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_dropdown.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_helpers.js') }}"></script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_select_search/patient_search_filter.js') }}"></script>

    {{-- Patient Information AJAX --}}
    <script src="{{ asset('js/custom_backend/patient_management/patient_cancer/create_page/patient_cancer_ajax.js') }}"></script>

@endsection
