@extends('adminlte::page')

@section('title', 'Edit Patient Meeting')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/edit_page/edit_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/edit_page/edit_sections.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/edit_page/edit_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/edit_page/edit_responsive.css') }}">
@stop

@section('content')
    <div class="meeting-edit-page">

        {{-- Page Header --}}
        <div class="meeting-edit-header">
            <div class="meeting-edit-header-content">
                <div class="meeting-edit-header-icon">
                    <i class="fas fa-calendar-plus"></i>
                </div>

                <div>
                    <h1>Edit Patient Meeting</h1>
                    <p>Update patient details, meeting information, schedule, and status.</p>
                </div>
            </div>

            <a href="{{ route('patient_meetings.index') }}" class="meeting-edit-back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Schedule</span>
            </a>
        </div>

        {{-- Form --}}
        <form action="{{ route('patient_meetings.update', $patientMeeting) }}" method="POST" class="meeting-edit-form">
            @csrf
            @method('PUT')

            {{-- Participants --}}
            <div class="meeting-edit-section">
                <div class="meeting-edit-section-header">
                    <div class="meeting-edit-section-heading">
                        <div class="meeting-edit-section-icon participants-icon">
                            <i class="fas fa-users"></i>
                        </div>

                        <div>
                            <h3>Meeting Participants</h3>
                            <p>Update the patient and assigned specialist.</p>
                        </div>
                    </div>

                    <span class="meeting-edit-step">01</span>
                </div>

                <div class="meeting-edit-section-body">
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
                                        {{ old('patient_id', $patientMeeting->patient_id) == $patient->id ? 'selected' : '' }}>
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
                                        {{ old('specialist_id', $patientMeeting->specialist_id) == $specialist->id ? 'selected' : '' }}>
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
            <div class="meeting-edit-section">
                <div class="meeting-edit-section-header">
                    <div class="meeting-edit-section-heading">
                        <div class="meeting-edit-section-icon information-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>

                        <div>
                            <h3>Meeting Information</h3>
                            <p>Update the meeting title, type, and purpose.</p>
                        </div>
                    </div>

                    <span class="meeting-edit-step">02</span>
                </div>

                <div class="meeting-edit-section-body">
                    <div class="row">
                        {{-- Title --}}
                        <div class="form-group col-md-8">
                            <label for="title">
                                <i class="fas fa-heading field-icon"></i>
                                Meeting Title
                            </label>

                            <input type="text" name="title" id="title"
                                value="{{ old('title', $patientMeeting->title) }}"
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
                                    {{ old('meeting_type', $patientMeeting->meeting_type) == 'consultation' ? 'selected' : '' }}>
                                    Consultation
                                </option>

                                <option value="follow_up"
                                    {{ old('meeting_type', $patientMeeting->meeting_type) == 'follow_up' ? 'selected' : '' }}>
                                    Follow Up
                                </option>

                                <option value="report_review"
                                    {{ old('meeting_type', $patientMeeting->meeting_type) == 'report_review' ? 'selected' : '' }}>
                                    Report Review
                                </option>

                                <option value="emergency"
                                    {{ old('meeting_type', $patientMeeting->meeting_type) == 'emergency' ? 'selected' : '' }}>
                                    Emergency
                                </option>

                                <option value="other"
                                    {{ old('meeting_type', $patientMeeting->meeting_type) == 'other' ? 'selected' : '' }}>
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
                                placeholder="Describe the purpose of this meeting...">{{ old('description', $patientMeeting->description) }}</textarea>

                            @error('description')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Schedule Details --}}
            <div class="meeting-edit-section">
                <div class="meeting-edit-section-header">
                    <div class="meeting-edit-section-heading">
                        <div class="meeting-edit-section-icon schedule-icon">
                            <i class="fas fa-clock"></i>
                        </div>

                        <div>
                            <h3>Schedule Details</h3>
                            <p>Modify the meeting date and expected duration.</p>
                        </div>
                    </div>

                    <span class="meeting-edit-step">03</span>
                </div>

                <div class="meeting-edit-section-body">
                    <div class="row">
                        {{-- Date --}}
                        <div class="form-group col-md-4">
                            <label for="meeting_date">
                                <i class="fas fa-calendar-day field-icon schedule-field-icon"></i>
                                Meeting Date
                                <span class="required-mark">*</span>
                            </label>

                            <input type="date" name="meeting_date" id="meeting_date"
                                value="{{ old('meeting_date', \Carbon\Carbon::parse($patientMeeting->meeting_date)->format('Y-m-d')) }}"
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
                                value="{{ old('start_time', $patientMeeting->start_time ? substr($patientMeeting->start_time, 0, 5) : '') }}"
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
                                value="{{ old('end_time', $patientMeeting->end_time ? substr($patientMeeting->end_time, 0, 5) : '') }}"
                                class="form-control @error('end_time') is-invalid @enderror">

                            @error('end_time')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status & Notes --}}
            <div class="meeting-edit-section">
                <div class="meeting-edit-section-header">
                    <div class="meeting-edit-section-heading">
                        <div class="meeting-edit-section-icon status-icon">
                            <i class="fas fa-tasks"></i>
                        </div>

                        <div>
                            <h3>Status & Additional Notes</h3>
                            <p>Update the meeting status and internal notes.</p>
                        </div>
                    </div>

                    <span class="meeting-edit-step">04</span>
                </div>

                <div class="meeting-edit-section-body">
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
                                    {{ old('status', $patientMeeting->status) == 'scheduled' ? 'selected' : '' }}>
                                    Scheduled
                                </option>

                                <option value="confirmed"
                                    {{ old('status', $patientMeeting->status) == 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>

                                <option value="completed"
                                    {{ old('status', $patientMeeting->status) == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                                <option value="cancelled"
                                    {{ old('status', $patientMeeting->status) == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                                <option value="no_show"
                                    {{ old('status', $patientMeeting->status) == 'no_show' ? 'selected' : '' }}>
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

                            <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror"
                                placeholder="Add any additional notes...">{{ old('notes', $patientMeeting->notes) }}</textarea>

                            @error('notes')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="meeting-edit-actions">
                <div class="meeting-edit-action-note">
                    <i class="fas fa-info-circle"></i>
                    <span>Make sure the updated meeting information is correct.</span>
                </div>

                <div class="meeting-edit-action-buttons">
                    <a href="{{ route('patient_meetings.index') }}" class="meeting-edit-cancel-btn">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>

                    <button type="submit" class="meeting-edit-submit-btn">
                        <i class="fas fa-save"></i>
                        Update Meeting
                    </button>
                </div>
            </div>

        </form>
    </div>
@stop
