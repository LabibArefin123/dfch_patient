@extends('adminlte::page')

@section('title', 'Edit Organization')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_resp.css') }}">
@stop

@section('content')
    <div class="org-edit-page">
        {{-- Page Header --}}
        @include('backend.organization_management.partials.edit_page.header_part')
        {{-- Edit Form Card --}}
        <div class="org-edit-card">
            @include('backend.organization_management.partials.edit_page.part_1_header')
            <div class="org-edit-card-body">
                <form action="{{ route('organizations.update', $organization->id) }}" method="POST"
                    enctype="multipart/form-data" data-confirm="edit">
                    @csrf
                    @method('PUT')
                    {{-- Basic Information --}}
                    @include('backend.organization_management.partials.edit_page.part_2')
                    {{-- Contact Information --}}
                    @include('backend.organization_management.partials.edit_page.part_3')
                    {{-- Organization Branding --}}
                    @include('backend.organization_management.partials.edit_page.part_4')
                    {{-- Form Actions --}}
                    @include('backend.organization_management.partials.edit_page.part_5')
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/organization_page/edit_page/img_preview.js') }}"></script>
@stop
