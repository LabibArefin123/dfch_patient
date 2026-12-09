@extends('adminlte::page')

@section('title', "Today's Meetings")

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_today/meeting_today_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_today/meeting_today_stats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_today/meeting_today_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_today/meeting_today_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_today/meeting_today_resp.css') }}">
@stop

@section('content_header')
    <div class="meeting-today-header">
        <div class="meeting-today-header-content">
            <div class="meeting-today-heading">
                <div class="meeting-today-header-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>

                <div>
                    <h1>Today's Meetings</h1>
                    <p>
                        Manage and monitor today's patient meetings.
                    </p>
                </div>
            </div>

            <div class="meeting-today-date">
                <i class="far fa-calendar-alt"></i>
                <span>{{ now()->format('l, d F Y') }}</span>
            </div>
        </div>
    </div>
@stop

@section('content')

    {{-- Statistics --}}
    <div class="meeting-today-stats">

        <div class="meeting-stat-card stat-total">
            <div class="meeting-stat-info">
                <span>Total Meetings</span>
                <h3>{{ $patientMeetings->total() }}</h3>
                <small>Scheduled for today</small>
            </div>

            <div class="meeting-stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
        </div>

        <div class="meeting-stat-card stat-completed">
            <div class="meeting-stat-info">
                <span>Completed</span>
                <h3>{{ $completedCount }}</h3>
                <small>Successfully completed</small>
            </div>

            <div class="meeting-stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <div class="meeting-stat-card stat-pending">
            <div class="meeting-stat-info">
                <span>Pending</span>
                <h3>{{ $pendingCount }}</h3>
                <small>Awaiting completion</small>
            </div>

            <div class="meeting-stat-icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>

    </div>

    {{-- Main Meetings Card --}}
    <div class="meeting-today-card">

        <div class="meeting-today-card-header">

            <div class="meeting-today-card-title">
                <div class="meeting-title-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div>
                    <h5>Patient Meeting List</h5>
                    <span>Today's scheduled appointments</span>
                </div>
            </div>

            <div class="meeting-today-count">
                <i class="fas fa-list-ul"></i>
                {{ $patientMeetings->total() }} Meetings
            </div>

        </div>

        {{-- Filters --}}
        <div class="meeting-today-filter">

            <form method="GET" action="{{ route('patient_meetings.today') }}" id="meetingTodayFilterForm">

                <div class="row align-items-end">

                    <div class="col-lg-5 col-md-5 mb-3 mb-lg-0">
                        <label for="meetingSearch">Search Meetings</label>

                        <div class="meeting-search-wrapper">
                            <i class="fas fa-search"></i>

                            <input type="text" name="search" id="meetingSearch" value="{{ $search }}"
                                class="form-control" placeholder="Patient name, code or specialist...">

                            <button type="button" class="meeting-search-clear" id="meetingSearchClear"
                                title="Clear search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-3 mb-3 mb-lg-0">
                        <label for="meetingStatus">Meeting Status</label>

                        <div class="meeting-select-wrapper">
                            <i class="fas fa-filter"></i>

                            <select name="status" id="meetingStatus" class="form-control">

                                <option value="">All Status</option>

                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                                <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                            </select>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-2 col-6 mb-3 mb-lg-0">
                        <button type="submit" class="meeting-filter-btn">
                            <i class="fas fa-search mr-1"></i>
                            Search
                        </button>
                    </div>

                    <div class="col-lg-2 col-md-2 col-6 mb-3 mb-lg-0">
                        <a href="{{ route('patient_meetings.today') }}" class="meeting-reset-btn">
                            <i class="fas fa-redo-alt mr-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>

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
                            @php
                                $patientImage =
                                    $meeting->patient &&
                                    $meeting->patient->patient_photo &&
                                    file_exists(public_path($meeting->patient->patient_photo))
                                        ? asset($meeting->patient->patient_photo)
                                        : asset('uploads/images/default.jpg');

                                $statusClass = match ($meeting->status) {
                                    'completed' => 'meeting-status-completed',
                                    'cancelled' => 'meeting-status-cancelled',
                                    default => 'meeting-status-pending',
                                };
                            @endphp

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
                                            <strong>
                                                {{ $meeting->specialist?->name ?? 'Not Assigned' }}
                                            </strong>

                                            <span>
                                                {{ $meeting->specialist?->designation ?? 'Specialist' }}
                                            </span>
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
            <div class="meeting-today-pagination">

                <div class="meeting-pagination-info">
                    Showing
                    <strong>{{ $patientMeetings->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $patientMeetings->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $patientMeetings->total() }}</strong>
                    meetings
                </div>

                <div>
                    {{ $patientMeetings->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>

            </div>
        @endif

    </div>

@stop

@section('js')
    <script src="{{ asset('js/backend/patient_management/patient_meetings/today_page/meeting_today_effects.js') }}">
    </script>
    <script src="{{ asset('js/backend/patient_management/patient_meetings/today_page/meeting_today_filter.js') }}">
    </script>
    <script src="{{ asset('js/backend/patient_management/patient_meetings/today_page/meeting_today_init.js') }}"></script>
@stop
