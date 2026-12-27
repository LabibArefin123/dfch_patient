@extends('adminlte::page')

@section('title', 'Edit Patient Emergency')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/form_part/form_base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/form_part/form_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/form_part/form_field.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/form_part/form_action.css') }}">
@stop

@section('content')
    <div class="emergency-page">
        <div class="emergency-page-header">
            <div class="emergency-heading">
                <span class="emergency-heading-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75v16.5M3.75 12h16.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 7.5h9v9h-9z" />
                    </svg>
                </span>
                <div>
                    <h1 class="emergency-page-title">Edit Patient Emergency</h1>
                </div>
            </div>
            <a href="{{ route('patient_emergencies.index') }}" class="emergency-back-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" />
                </svg>
                Back
            </a>
        </div>
        <div class="card emergency-form-card">
            <div class="card-body">
                <form action="{{ route('patient_emergencies.update', $patientEmergency) }}" method="POST"
                    data-confirm="update">
                    @csrf
                    @method('PUT')
                    <div class="row emergency-form-section">
                        <div class="form-group col-md-6">
                            <label for="patientSelect">Patient <span class="text-danger">*</span></label>
                            <select id="patientSelect" name="patient_id"
                                class="form-control @error('patient_id') is-invalid @enderror">
                                <option value="">Select Patient</option>
                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}"
                                        data-search="{{ strtolower($patient->patient_name . ' ' . $patient->patient_code) }}"
                                        {{ old('patient_id', $patientEmergency->patient_id) == $patient->id ? 'selected' : '' }}>
                                        {{ $patient->patient_name }} ({{ $patient->patient_code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('patient_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="is_emergency">Emergency Status <span class="text-danger">*</span></label>
                            <select name="is_emergency" id="is_emergency"
                                class="form-control @error('is_emergency') is-invalid @enderror">
                                <option value="1"
                                    {{ old('is_emergency', $patientEmergency->is_emergency) == 1 ? 'selected' : '' }}>Yes
                                </option>
                                <option value="0"
                                    {{ old('is_emergency', $patientEmergency->is_emergency) == 0 ? 'selected' : '' }}>No
                                </option>
                            </select>
                            @error('is_emergency')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="emergency_date">Emergency Date <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="emergency_date" id="emergency_date"
                                value="{{ old('emergency_date', optional($patientEmergency->emergency_date)->format('Y-m-d\TH:i')) }}"
                                class="form-control @error('emergency_date') is-invalid @enderror">
                            @error('emergency_date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-12">
                            <label for="reason">Emergency Reason</label>
                            <textarea name="reason" id="reason" rows="5" class="form-control @error('reason') is-invalid @enderror"
                                placeholder="Write emergency details here...">{{ old('reason', $patientEmergency->reason) }}</textarea>
                            @error('reason')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="emergency-form-actions">
                        <button type="submit" class="btn emergency-submit-btn">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/custom_backend/patient_management/emergency_patient/create_page/patient_list.js') }}">
    </script>
@stop
