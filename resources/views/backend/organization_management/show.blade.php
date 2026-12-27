@extends('adminlte::page')

@section('title', 'Organization Information')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_media.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="org-show-page">
        {{-- Page Header --}}
        @include('backend.organization_management.partials.show_page.header_part')
        {{-- Organization Profile --}}
        @include('backend.organization_management.partials.show_page.part_1')
        {{-- Main Details --}}
        @include('backend.organization_management.partials.show_page.part_2')
        {{-- Organization Media --}}
        @include('backend.organization_management.partials.show_page.part_3')
    </div>
@stop
