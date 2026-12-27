@extends('adminlte::page')

@section('title', 'Add Organization')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_resp.css') }}">
@stop

@section('content')
    <div class="org-create-page">
        {{-- Page Header --}}
        @include('backend.organization_management.partials.create_page.header_part')

        {{-- Organization Form Card --}}
        <div class="org-create-card">
            @include('backend.organization_management.partials.create_page.part_1_header')

            <div class="org-card-body">
                <form action="{{ route('organizations.store') }}" method="POST" enctype="multipart/form-data"
                    data-confirm="create">
                    @csrf
                    {{-- Basic Information --}}
                    @include('backend.organization_management.partials.create_page.part_2')
                    {{-- Organization Logo --}}
                    @include('backend.organization_management.partials.create_page.part_3')
                    {{-- Contact Information --}}
                    @include('backend.organization_management.partials.create_page.part_4')
                    {{-- Form Actions --}}
                    @include('backend.organization_management.partials.create_page.part_5')
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
   <script src="{{ asset('js/custom_backend/organization_page/create_page/img_preview.js') }}"></script>
@stop
