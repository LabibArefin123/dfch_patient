@extends('adminlte::page')

@section('title', 'Edit Patient Information')

@section('adminlte_css')
    @include('backend.asset_management.css_part.patient_page.edit_page.edit')
@stop

@section('content')
    @include('backend.patient_management.partial_pages.edit_page.header_part')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Progress --}}
    @include('backend.patient_management.partial_pages.edit_page.progress_part')
    @include('backend.patient_management.modals.edit_page.patient_image_info')

    <form action="{{ route('patients.update', $patient->id) }}" method="POST" enctype="multipart/form-data"
        data-confirm="edit">
        @csrf
        @method('PUT')
        @include('backend.patient_management.partial_pages.edit_page.part_1')
        @include('backend.patient_management.partial_pages.edit_page.part_2')
        @include('backend.patient_management.partial_pages.edit_page.part_3')
        @include('backend.patient_management.partial_pages.edit_page.part_6')
        @include('backend.patient_management.partial_pages.edit_page.part_4')
        @include('backend.patient_management.partial_pages.edit_page.part_5')
        @include('backend.patient_management.partial_pages.edit_page.part_7')
        @include('backend.patient_management.partial_pages.edit_page.part_8')
        @include('backend.patient_management.partial_pages.edit_page.part_9')
        @include('backend.patient_management.modals.edit_page.patient_photo_validate_modal')
        @include('backend.patient_management.partial_pages.edit_page.footer_part')
    </form>
@stop

@section('js')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    @include('backend.asset_management.js_part.patient_page.edit_page.edit')
@stop
