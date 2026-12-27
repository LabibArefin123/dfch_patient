@extends('adminlte::page')

@section('title', 'Organization List')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_resp.css') }}">
@stop

@section('content')
    @include('backend.organization_management.partials.index_page.header_part')
    @include('backend.organization_management.partials.index_page.part_1')

    <div class="org-main-card">
        @include('backend.organization_management.partials.index_page.part_2_a')
        <div class="org-table-wrapper">
            @include('backend.organization_management.partials.index_page.part_2_b')
        </div>

        @if ($organizations->hasPages())
            @include('backend.organization_management.partials.index_page.empty_part')
        @endif
    </div>
@stop
