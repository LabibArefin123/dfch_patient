@extends('adminlte::page')

@section('title', 'Patient Emergency Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/show_page/form_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/show_page/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/show_page/show_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/show_page/show_details.css') }}">
@stop

@section('content')
<div class="emergency-page">
    {{-- Page Header --}}
    <div class="emergency-page-header">
        <div class="emergency-heading">
            <span class="emergency-heading-icon">
                <i class="fas fa-notes-medical fa-lg"></i>
            </span>

            <div>
                <h1 class="emergency-page-title">Patient Emergency Details </h1>
                <p class="emergency-page-subtitle"> View patient emergency information and status </p>
            </div>

        </div>

        <div class="emergency-header-actions">
            <a href="{{ route('patient_emergencies.edit', $patientEmergency) }}"
                class="emergency-edit-btn">
                <i class="fas fa-edit"></i>
                Edit
            </a>

            <a href="{{ route('patient_emergencies.index') }}"
                class="emergency-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back
            </a>
        </div>
    </div>


    <div class="row emergency-show-row">
        {{-- Patient Profile --}}
        <div class="col-lg-4 mb-4">
            <div class="card emergency-profile-card h-100">
                <div class="card-body">
                    <div class="emergency-profile-image-wrapper">
                        <img src="{{ !empty($patientEmergency->patient->patient_image)
                            ? asset('uploads/images/patients/' . $patientEmergency->patient->patient_image)
                            : asset('uploads/images/default.jpg') }}"
                            alt="Patient Image"
                            class="emergency-profile-image">
                    </div>

                    <h4 class="emergency-profile-name"> {{ $patientEmergency->patient->patient_name }}   </h4>
                    <p class="emergency-profile-code"> {{ $patientEmergency->patient->patient_code }}  </p>

                    @if ($patientEmergency->is_emergency)
                        <span class="emergency-status-badge emergency-status-danger">
                            <i class="fas fa-ambulance"></i>
                            Emergency Patient
                        </span>
                    @else
                        <span class="emergency-status-badge emergency-status-success">
                            <i class="fas fa-check-circle"></i>
                            Normal Patient
                        </span>
                    @endif

                    <div class="emergency-profile-divider"></div>
                    <div class="emergency-profile-meta">
                        <div class="emergency-meta-item">
                            <span>Patient ID</span>
                            <strong>#{{ $patientEmergency->patient->id }}</strong>
                        </div>

                        <div class="emergency-meta-item">
                            <span>Emergency Record</span>
                            <strong>#{{ $patientEmergency->id }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Emergency Information --}}
        <div class="col-lg-8 mb-4">
            <div class="card emergency-details-card h-100">
                <div class="card-header emergency-details-header">
                    <div class="emergency-details-heading-icon">
                        <i class="fas fa-notes-medical"></i>
                    </div>

                    <div>
                        <h5>Emergency Information</h5>
                        <p>Patient emergency record overview</p>
                    </div>
                </div>


                <div class="card-body">
                    <div class="row">
                        {{-- Patient Name --}}
                        <div class="col-md-6 mb-4">
                            <div class="emergency-detail-item">
                                <span class="emergency-detail-label">Patient Name</span>
                                <div class="emergency-detail-value">  {{ $patientEmergency->patient->patient_name }}   </div>
                            </div>
                        </div>


                        {{-- Patient Code --}}
                        <div class="col-md-6 mb-4">
                            <div class="emergency-detail-item">
                                <span class="emergency-detail-label">  Patient Code </span>
                                <div class="emergency-detail-value"> {{ $patientEmergency->patient->patient_code }}</div>
                            </div>
                        </div>

                        {{-- Emergency Status --}}
                        <div class="col-md-6 mb-4">
                            <div class="emergency-detail-item">
                                <span class="emergency-detail-label">
                                    Emergency Status
                                </span>
                                <div class="emergency-detail-value">
                                    @if ($patientEmergency->is_emergency)
                                        <span class="emergency-inline-status emergency-inline-danger">
                                            <i class="fas fa-exclamation-circle"></i>
                                            YES
                                        </span>
                                    @else
                                        <span class="emergency-inline-status emergency-inline-success">
                                            <i class="fas fa-check-circle"></i>
                                            NO
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Emergency Date --}}
                        <div class="col-md-6 mb-4">
                            <div class="emergency-detail-item">
                                <span class="emergency-detail-label"> Emergency Date </span>
                                <div class="emergency-detail-value">
                                    <i class="far fa-calendar-alt emergency-detail-icon"></i>
                                    {{ optional($patientEmergency->emergency_date)->format('d M Y, h:i A') ?? 'Not available' }}
                                </div>
                            </div>
                        </div>

                        {{-- Emergency Reason --}}
                        <div class="col-12">
                            <div class="emergency-reason-wrapper">
                                <div class="emergency-reason-heading">
                                    <i class="fas fa-file-medical-alt"></i>
                                    Emergency Reason
                                </div>

                                <div class="emergency-reason-content">
                                    @if ($patientEmergency->reason)
                                        {!! nl2br(e($patientEmergency->reason)) !!}
                                    @else
                                        <span class="emergency-empty-reason">
                                            <i class="fas fa-info-circle"></i>
                                            No emergency reason provided.
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop