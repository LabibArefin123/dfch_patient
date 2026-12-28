@extends('adminlte::page')

@section('title', 'Patient Cancer Report Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/show_page/show_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/show_page/show_sections.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/show_page/show_footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/show_page/show_patient.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/show_page/show_clinical.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/show_page/show_report.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_cancer_part/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="patient-cancer-show" id="patientCancerShow">
        @include('backend.patient_management.patient_cancer.partial_page.show_page.show_header')

        <div class="container-fluid px-0">
            @include('backend.patient_management.patient_cancer.partial_page.show_page.show_patient_overview')
            @include('backend.patient_management.patient_cancer.partial_page.show_page.show_clinical_status')
            @include('backend.patient_management.patient_cancer.partial_page.show_page.show_report_info')
            @include('backend.patient_management.patient_cancer.partial_page.show_page.show_xray_records')
            <div class="pcs-footer-note">
                <div class="pcs-footer-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>

                <div>
                    <strong>Medical Record Review</strong>
                    <p class="mb-0">
                        Review the patient information, clinical findings and supporting
                        documents before making any report updates.
                    </p>
                </div>
            </div>
        </div>
    </div>

@stop
