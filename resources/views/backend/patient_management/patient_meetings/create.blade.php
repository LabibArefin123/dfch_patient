@extends('adminlte::page')

@section('title', 'Schedule Patient Meeting')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/create_page/create_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/create_page/create_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/create_page/create_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/create_page/create_sections.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/create_page/create_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/create_page/create_resp.css') }}">
@stop

@section('content')
    <div class="meeting-create-page">
        {{-- Page Header --}}
        <div class="meeting-page-header">
            <div class="meeting-header-content">
                <div class="meeting-header-icon">
                    <i class="fas fa-calendar-plus"></i>
                </div>

                <div>
                    <h1>Schedule Patient Meeting</h1>
                    <p>
                        Create a consultation, follow-up, report review, or patient appointment.
                    </p>
                </div>
            </div>

            <a href="{{ route('patient_meetings.index') }}" class="meeting-back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Schedule</span>
            </a>
        </div>

        {{-- Form --}}
        <form action="{{ route('patient_meetings.store') }}" method="POST" class="meeting-form">
            @csrf

            {{-- Participants --}}
            <div class="meeting-section">
                <div class="meeting-section-header">
                    <div class="meeting-section-heading">
                        <div class="meeting-section-icon participants-icon">
                            <i class="fas fa-users"></i>
                        </div>

                        <div>
                            <h3>Meeting Participants</h3>
                            <p>Select the patient and assigned specialist.</p>
                        </div>
                    </div>

                    <span class="meeting-section-step">01</span>
                </div>

                <div class="meeting-section-body">
                    <div class="row">
                        {{-- Patient --}}
                        <div class="form-group col-md-6">
                            <label for="patient_id">
                                <i class="fas fa-user-injured field-icon patient-field-icon"></i>
                                Patient
                                <span class="required-mark">*</span>
                            </label>

                            <select name="patient_id" id="patient_id"
                                class="form-control @error('patient_id') is-invalid @enderror">
                                <option value="">Select Patient</option>

                                @foreach ($patients as $patient)
                                    <option value="{{ $patient->id }}"
                                        {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                        {{ $patient->patient_name }} — {{ $patient->patient_code }}
                                    </option>
                                @endforeach
                            </select>

                            @error('patient_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Specialist --}}
                        <div class="form-group col-md-6">
                            <label for="specialist_id">
                                <i class="fas fa-user-md field-icon specialist-field-icon"></i>
                                Specialist / Doctor
                                <span class="required-mark">*</span>
                            </label>

                            <select name="specialist_id" id="specialist_id"
                                class="form-control @error('specialist_id') is-invalid @enderror">
                                <option value="">Select Specialist</option>

                                @foreach ($specialists as $specialist)
                                    <option value="{{ $specialist->id }}"
                                        {{ old('specialist_id') == $specialist->id ? 'selected' : '' }}>
                                        {{ $specialist->name }} — {{ $specialist->designation }}
                                    </option>
                                @endforeach
                            </select>

                            @error('specialist_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Meeting Information --}}
            <div class="meeting-section">
                <div class="meeting-section-header">
                    <div class="meeting-section-heading">
                        <div class="meeting-section-icon information-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>

                        <div>
                            <h3>Meeting Information</h3>
                            <p>Provide the meeting title, type, and purpose.</p>
                        </div>
                    </div>

                    <span class="meeting-section-step">02</span>
                </div>

                <div class="meeting-section-body">
                    <div class="row">
                        {{-- Title --}}
                        <div class="form-group col-md-8">
                            <label for="title">
                                <i class="fas fa-heading field-icon"></i>
                                Meeting Title
                            </label>

                            <input type="text" name="title" id="title"
                                value="{{ old('title') }}"
                                class="form-control @error('title') is-invalid @enderror"
                                placeholder="e.g. Cancer Report Review">

                            @error('title')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Meeting Type --}}
                        <div class="form-group col-md-4">
                            <label for="meeting_type">
                                <i class="fas fa-stethoscope field-icon"></i>
                                Meeting Type
                                <span class="required-mark">*</span>
                            </label>

                            <select name="meeting_type" id="meeting_type"
                                class="form-control @error('meeting_type') is-invalid @enderror">
                                <option value="">Select Meeting Type</option>
                                <option value="consultation"
                                    {{ old('meeting_type') == 'consultation' ? 'selected' : '' }}>
                                    Consultation
                                </option>
                                <option value="follow_up"
                                    {{ old('meeting_type') == 'follow_up' ? 'selected' : '' }}>
                                    Follow Up
                                </option>
                                <option value="report_review"
                                    {{ old('meeting_type') == 'report_review' ? 'selected' : '' }}>
                                    Report Review
                                </option>
                                <option value="emergency"
                                    {{ old('meeting_type') == 'emergency' ? 'selected' : '' }}>
                                    Emergency
                                </option>
                                <option value="other"
                                    {{ old('meeting_type') == 'other' ? 'selected' : '' }}>
                                    Other
                                </option>
                            </select>

                            @error('meeting_type')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="form-group col-12">
                            <label for="description">
                                <i class="fas fa-align-left field-icon"></i>
                                Meeting Description
                            </label>

                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Describe the purpose of this meeting...">{{ old('description') }}</textarea>

                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Schedule Details --}}
            <div class="meeting-section">
                <div class="meeting-section-header">
                    <div class="meeting-section-heading">
                        <div class="meeting-section-icon schedule-icon">
                            <i class="fas fa-clock"></i>
                        </div>

                        <div>
                            <h3>Schedule Details</h3>
                            <p>Choose the meeting date and expected duration.</p>
                        </div>
                    </div>

                    <span class="meeting-section-step">03</span>
                </div>

                <div class="meeting-section-body">
                    <div class="row">
                        {{-- Date --}}
                        <div class="form-group col-md-4">
                            <label for="meeting_date">
                                <i class="fas fa-calendar-day field-icon schedule-field-icon"></i>
                                Meeting Date
                                <span class="required-mark">*</span>
                            </label>

                            <input type="date" name="meeting_date" id="meeting_date"
                                value="{{ old('meeting_date', now()->format('Y-m-d')) }}"
                                class="form-control @error('meeting_date') is-invalid @enderror">

                            @error('meeting_date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Start Time --}}
                        <div class="form-group col-md-4">
                            <label for="start_time">
                                <i class="fas fa-hourglass-start field-icon"></i>
                                Start Time
                                <span class="required-mark">*</span>
                            </label>

                            <input type="time" name="start_time" id="start_time"
                                value="{{ old('start_time') }}"
                                class="form-control @error('start_time') is-invalid @enderror">

                            @error('start_time')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- End Time --}}
                        <div class="form-group col-md-4">
                            <label for="end_time">
                                <i class="fas fa-hourglass-end field-icon"></i>
                                End Time
                            </label>

                            <input type="time" name="end_time" id="end_time"
                                value="{{ old('end_time') }}"
                                class="form-control @error('end_time') is-invalid @enderror">

                            @error('end_time')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status & Notes --}}
            <div class="meeting-section">
                <div class="meeting-section-header">
                    <div class="meeting-section-heading">
                        <div class="meeting-section-icon status-icon">
                            <i class="fas fa-tasks"></i>
                        </div>

                        <div>
                            <h3>Status & Additional Notes</h3>
                            <p>Set the current meeting status and add internal notes.</p>
                        </div>
                    </div>

                    <span class="meeting-section-step">04</span>
                </div>

                <div class="meeting-section-body">
                    <div class="row">
                        {{-- Status --}}
                        <div class="form-group col-md-4">
                            <label for="status">
                                <i class="fas fa-flag field-icon"></i>
                                Meeting Status
                                <span class="required-mark">*</span>
                            </label>

                            <select name="status" id="status"
                                class="form-control @error('status') is-invalid @enderror">
                                <option value="scheduled"
                                    {{ old('status', 'scheduled') == 'scheduled' ? 'selected' : '' }}>
                                    Scheduled
                                </option>
                                <option value="confirmed"
                                    {{ old('status') == 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>
                                <option value="completed"
                                    {{ old('status') == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>
                                <option value="cancelled"
                                    {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>
                                <option value="no_show"
                                    {{ old('status') == 'no_show' ? 'selected' : '' }}>
                                    No Show
                                </option>
                            </select>

                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Notes --}}
                        <div class="form-group col-md-8">
                            <label for="notes">
                                <i class="fas fa-sticky-note field-icon"></i>
                                Additional Notes
                            </label>

                            <textarea name="notes" id="notes" rows="3"
                                class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Add any additional notes...">{{ old('notes') }}</textarea>

                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="meeting-form-actions">
                <div class="meeting-action-note">
                    <i class="fas fa-info-circle"></i>
                    <span>Review the meeting details before scheduling.</span>
                </div>

                <div class="meeting-action-buttons">
                    <a href="{{ route('patient_meetings.index') }}" class="meeting-cancel-btn">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit" class="meeting-submit-btn">
                        <i class="fas fa-calendar-check"></i>
                        Schedule Meeting
                    </button>
                </div>
            </div>

        </form>
    </div>
@stop