@extends('adminlte::page')

@section('title', 'Permissions List')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_header.css') }}">
    {{-- Permission Generator --}}
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_generator.css') }}">
    {{-- Permission Modal --}}
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_modal.css') }}">
    {{-- Permission Table --}}
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_table.css') }}">
    {{-- Permission Buttons --}}
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_buttons.css') }}">
    {{-- Permission Pagination --}}
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_pagination.css') }}">
    {{-- Permission Responsive --}}
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_resp.css') }}">
@stop

@section('content')
    @include('backend.setting_management.roles_and_permission.permission.partials.index_page.header_part')
    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input.</strong>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            {{-- Permission Generator --}}
            @include('backend.setting_management.roles_and_permission.permission.partials.index_page._permission_generator')

            {{-- Hidden Permission Save Form --}}
            <form method="POST" action="{{ route('permissions.store') }}" id="permissionSaveForm">
                @csrf
            </form>
            {{-- Permission Generator Modal --}}
            @include('backend.setting_management.roles_and_permission.permission.partials.index_page._permission_generator_modal')

            {{-- Permissions Table --}}
            @include('backend.setting_management.roles_and_permission.permission.partials.index_page._permission_table')
        </div>
    </div>
@stop

@section('js')
    {{--  Permission Generator Modules --}}
    <script
        src="{{ asset('js/backend/setting_management/permission/create_page/generator_core/generator_core_validation.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/setting_management/permission/create_page/generator_core/generator_core_render.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/setting_management/permission/create_page/generator_core/generator_core_selection.js') }}">
    </script>
    <script
        src="{{ asset('js/backend/setting_management/permission/create_page/generator_core/generator_core_init.js') }}">
    </script>

    <script src="{{ asset('js/backend/setting_management/permission/create_page/generator-save.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/permission/create_page/generator-ui.js') }}"></script>

    {{--  Permission Table Modules --}}
    <script src="{{ asset('js/backend/setting_management/permission/permission_table/permission_table_state.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/permission/permission_table/permission_table_selection.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/permission/permission_table/permission_table_shift.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/permission/permission_table/permission_table_init.js') }}"></script>

    {{-- Permission Bulk Delete Modules --}}
    <script src="{{ asset('js/backend/setting_management/permission/bulk_delete/bulk_delete_ui.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/permission/bulk_delete/bulk_delete_request.js') }}"></script>
    <script src="{{ asset('js/backend/setting_management/permission/bulk_delete/bulk_delete_init.js') }}"></script>
@stop
