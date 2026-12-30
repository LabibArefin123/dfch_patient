@extends('adminlte::page')

@section('title', 'Register Patient Information')

@section('adminlte_css')
    @include('backend.asset_management.css_part.patient_page.create_page.create')
@stop

@section('content_header')
    @include('backend.patient_management.partial_pages.create_page.header_part')
@stop


@section('content')
    <div class="patient-create-wrapper">
        {{-- Validation --}}
        @if ($errors->any())
            <div class="alert alert-danger shadow-sm border-0">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <strong>Please fix the following errors</strong>
                </div>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Progress --}}
        @include('backend.patient_management.partial_pages.create_page.progress_part')

        <form action="{{ route('patients.store') }}" method="POST" enctype="multipart/form-data" id="patientCreateForm">
            @csrf
            {{-- BASIC INFORMATION --}}
            @include('backend.patient_management.partial_pages.create_page.part_1')
            {{-- ADDRESS --}}
            @include('backend.patient_management.partial_pages.create_page.part_2')
            {{-- REGISTRATION --}}
            @include('backend.patient_management.partial_pages.create_page.part_3')
            {{-- MEDICAL --}}
            @include('backend.patient_management.partial_pages.create_page.part_4')
            {{-- Treatment Part --}}
            @include('backend.patient_management.partial_pages.create_page.part_5')
            {{-- Investigation Part --}}
            @include('backend.patient_management.partial_pages.create_page.part_6')
            @include('backend.patient_management.partial_pages.create_page.part_7')
            @include('backend.patient_management.partial_pages.create_page.part_8')
            @include('backend.patient_management.modals.index_page.patient_future_date_modal')
            {{-- Footer Actions --}}
            @include('backend.patient_management.partial_pages.create_page.footer_part')
        </form>
    </div>
@stop

@section('js')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    @include('backend.asset_management.js_part.patient_page.create_page.create')
@stop
