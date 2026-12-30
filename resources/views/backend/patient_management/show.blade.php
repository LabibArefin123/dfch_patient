@extends('adminlte::page')

@section('title', 'Patient Details')

@section('adminlte_css')
    @include('backend.asset_management.css_part.patient_page.show_page.show')
@stop

@section('content')
    @include('backend.patient_management.partial_pages.show_page.header_part')
    <div class="patient-show-page">
        {{-- PATIENT PROFILE HEADER --}}
        @include('backend.patient_management.partial_pages.show_page.profile_part')
        {{-- MAIN PATIENT INFORMATION --}}
        {{-- PERSONAL INFORMATION --}}
        @include('backend.patient_management.partial_pages.show_page.part_1')
        {{-- CONTACT INFORMATION --}}
        @include('backend.patient_management.partial_pages.show_page.part_2')
        {{-- CALL MODAL --}}
        @include('backend.patient_management.modals.show_page.call_confirm_modal')
        {{-- LOCATION --}}
        @include('backend.patient_management.partial_pages.show_page.part_3')
        {{-- REFERRED PART --}}
        @include('backend.patient_management.partial_pages.show_page.part_4')
        {{-- TREATMENT PART --}}
        @include('backend.patient_management.partial_pages.show_page.part_5')
        {{-- INVESTIGATION PART --}}
        @include('backend.patient_management.partial_pages.show_page.part_6')
        {{-- MEDICAL INFORMATION PART --}}
        @include('backend.patient_management.partial_pages.show_page.part_7')
        @include('backend.patient_management.partial_pages.show_page.part_8')
    </div>
@stop


@section('js')
    {{-- Existing JS kept unchanged --}}
    <script src="{{ asset('js/custom_backend/patient_management/patient_phone_whatsapp.js') }}"></script>
@endsection
