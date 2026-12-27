@extends('adminlte::page')

@section('title', "Today's Meetings")

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/patient_meeting_today/meeting_today_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/patient_meeting_today/meeting_today_stats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/patient_meeting_today/meeting_today_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/patient_meeting_today/meeting_today_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/patient_meeting_today/meeting_today_resp.css') }}">
@stop

@section('content')
@include('backend.patient_management.patient_meetings.partial_pages.today_meeting.header_part')
    {{-- Statistics --}}
    @include('backend.patient_management.patient_meetings.partial_pages.today_meeting.stat_part')
    {{-- Main Meetings Card --}}
    <div class="meeting-today-card">
        @include('backend.patient_management.patient_meetings.partial_pages.today_meeting.part_1')
        {{-- Filters --}}
        @include('backend.patient_management.patient_meetings.partial_pages.today_meeting.part_2')
        {{-- Table --}}
        <div class="meeting-today-table-wrapper">
            <div class="table-responsive">
                <table class="table meeting-today-table">
                    <thead>
                        <tr>
                            <th class="meeting-col-number">#</th>
                            <th>Patient Information</th>
                            <th>Specialist</th>
                            <th>Meeting Time</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($patientMeetings as $meeting)
                            <tr class="meeting-today-row">
                                <td class="meeting-row-number">
                                    {{ $patientMeetings->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="meeting-patient-info">

                                        <div class="meeting-patient-avatar">
                                            <img src="{{ $patientImage }}" alt="Patient Photo" loading="lazy"
                                                onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">
                                        </div>

                                        <div class="meeting-patient-details">

                                            <strong>
                                                {{ $meeting->patient?->patient_name ?? 'Unknown Patient' }}
                                            </strong>

                                            <span>
                                                <i class="fas fa-id-card"></i>
                                                {{ $meeting->patient?->patient_code ?? 'N/A' }}
                                            </span>

                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <div class="meeting-specialist">
                                        <div class="meeting-specialist-icon">
                                            <i class="fas fa-user-md"></i>
                                        </div>

                                        <div>
                                            <strong>{{ $meeting->specialist?->name ?? 'Not Assigned' }} </strong>
                                            <span>{{ $meeting->specialist?->designation ?? 'Specialist' }} </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="meeting-time">
                                        <i class="far fa-clock"></i>

                                        <span>
                                            {{ $meeting->start_time ? \Carbon\Carbon::parse($meeting->start_time)->format('h:i A') : '--' }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="meeting-status {{ $statusClass }}">
                                        <span class="meeting-status-dot"></span>
                                        {{ ucfirst($meeting->status ?? 'Pending') }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('patient_meetings.show', $meeting->id) }}" class="meeting-view-btn"
                                        title="View Meeting">
                                        View Meeting
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="meeting-empty-state">
                                        <div class="meeting-empty-icon">
                                            <i class="far fa-calendar-times"></i>
                                        </div>

                                        <h5>No Meetings Scheduled Today</h5>

                                        <p> There are no patient meetings matching your current filters. </p>
                                        @if (request()->hasAny(['search', 'status']))
                                            <a href="{{ route('patient_meetings.today') }}" class="meeting-empty-reset">
                                                <i class="fas fa-redo-alt mr-1"></i>
                                                Clear Filters
                                            </a>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($patientMeetings->hasPages())
           @include('backend.patient_management.patient_meetings.partial_pages.today_meeting.pagination_part')
        @endif
    </div>
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/patient_management/patient_meetings/today_page/meeting_today_effects.js') }}"> </script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_meetings/today_page/meeting_today_filter.js') }}"> </script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_meetings/today_page/meeting_today_init.js') }}"> </script>
@stop
