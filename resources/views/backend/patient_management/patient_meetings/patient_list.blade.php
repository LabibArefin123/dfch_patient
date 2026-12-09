@extends('adminlte::page')

@section('title', 'All Meetings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/all_part/all_meeting_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/all_part/all_meeting_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/all_part/all_meeting_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/all_part/all_meeting_badges.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_meeting_page/all_part/all_meeting_resp.css') }}">
@stop

@section('content_header')
    @include('backend.patient_management.patient_meetings.partial_pages.all_meeting.header_part')
@stop

@section('content')
    <div class="card all-meeting-card">
        {{-- Filters --}}
       @include('backend.patient_management.patient_meetings.partial_pages.all_meeting.filter_part')
       {{-- Meetings Table --}}
       @include('backend.patient_management.patient_meetings.partial_pages.all_meeting.table_part')
    </div>
@stop
