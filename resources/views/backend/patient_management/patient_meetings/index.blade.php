@extends('adminlte::page')

@section('title', 'Patient Meeting Schedule')

@section('adminlte_css')
    {{-- HEADER PART START --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/index_page/header_part/header_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/index_page/header_part/header_button.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/index_page/header_part/header_resp.css') }}">
    {{-- HEADER PART END --}}

    {{-- STATISTICS PART START --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/index_page/stat_part/stat_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/index_page/stat_part/stat_cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/index_page/stat_part/stat_icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/index_page/stat_part/stat_resp.css') }}">
    {{-- STATISTICS PART END --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/dashboard_layout.css') }}">

    {{-- DASHBOARD MEETING EMPTY START --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/dashboard_meeting_empty.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/dashboard_meeting_empty_decorations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/dashboard_meeting_empty_icon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/dashboard_meeting_empty_content.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/dashboard_meeting_empty_animation.css') }}">
    <link rel="stylesheet"  href="{{ asset('css/backend/patient_page/patient_meeting/index_page/dashboard_meeting_empty_responsive.css') }}">
    {{-- DASHBOARD MEETING EMPTY END --}}

    {{-- DASHBOARD TABLE HEADER START --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/table_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/table_header_title.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/table_header_subtitle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/table_header_buttons.css') }}">
    <link rel="stylesheet"  href="{{ asset('css/backend/patient_page/patient_meeting/index_page/table_header_badge.css') }}">
    <link rel="stylesheet"  href="{{ asset('css/backend/patient_page/patient_meeting/index_page/table_header_responsive.css') }}">
    {{-- DASHBOARD TABLE HEADER END --}}

    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/table_grid.css') }}">
    <link rel="stylesheet"href="{{ asset('css/backend/patient_page/patient_meeting/index_page/specialist_filter.css') }}">
    <link rel="stylesheet"href="{{ asset('css/backend/patient_page/patient_meeting/index_page/specialist_section.css') }}">
    <link rel="stylesheet"href="{{ asset('css/backend/patient_page/patient_meeting/index_page/patient_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/responsive.css') }}">

    {{-- PATIENT SUMMARY CARD START --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/patient_summary_cards/patient_summary_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/patient_summary_cards/patient_summary_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/patient_summary_cards/patient_summary_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/patient_summary_cards/patient_summary_patient_info.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/patient_summary_cards/patient_summary_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/patient_summary_cards/patient_summary_status.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_meeting/index_page/patient_summary_cards/patient_summary_pagination.css') }}">
    {{-- PATIENT SUMMARY CARD END --}}

@stop

@section('content')
    {{-- Patient Meeting Page Header --}}
    <div class="meeting-index-header">
        <div class="meeting-index-header-content">
            <div class="meeting-index-heading">
                <div class="meeting-index-heading-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div>
                    <h1>Patient Meeting Schedule</h1>

                    <p>
                        Manage consultations, follow-ups, report reviews, and patient appointments.
                    </p>
                </div>
            </div>

            <div class="meeting-index-header-action">
                <a href="{{ route('patient_meetings.create') }}" class="meeting-index-create-btn">
                    <i class="fas fa-plus"></i>
                    <span>Schedule Meeting</span>
                </a>
            </div>
        </div>
    </div>
   
    {{-- Summary Cards --}}
    @include('backend.patient_management.patient_meetings.partial_pages.index_page.part_1')
    {{-- Filters --}}
    @include('backend.patient_management.patient_meetings.partial_pages.index_page.part_2')

    {{-- Schedule --}}
    <div id="meetingTableContainer">
        @include('backend.patient_management.patient_meetings.partial_pages.index_page.meeting_dashboard')
    </div>
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/patient_management/patient_meeting/index_page/meeting_table_toggle.js') }}">
    </script>
    <script src="{{ asset('js/custom_backend/patient_management/patient_meeting/index_page/specialist_filter.js') }}">
    </script>
@endsection
