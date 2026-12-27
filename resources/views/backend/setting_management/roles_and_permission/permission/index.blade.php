@extends('adminlte::page')

@section('title', 'Permissions List')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_buttons.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/setting_management/permission/index_page/permission_pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/index_page/permission_resp.css') }}">
@stop

@section('content')

    @include('backend.setting_management.roles_and_permission.permission.partials.index_page.header_part')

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
            @include('backend.setting_management.roles_and_permission.permission.partials.index_page._permission_table')
        </div>
    </div>

@stop

@section('js')
    {{-- Bulk Delete Configuration --}}
    <script>
        window.permissionBulkDeleteUrl = @json(route('permissions.deleteSelected'));
        window.permissionCsrfToken = @json(csrf_token());
    </script>

    {{-- Permission Table Selection --}}
    <script src="{{ asset('js/custom_backend/setting_management/permission/permission_table/permission_table_state.js') }}"></script>
    <script src="{{ asset('js/custom_backend/setting_management/permission/permission_table/permission_table_selection.js') }}"></script>
    <script src="{{ asset('js/custom_backend/setting_management/permission/permission_table/permission_table_shift.js') }}"></script>
    <script src="{{ asset('js/custom_backend/setting_management/permission/permission_table/permission_table_init.js') }}"></script>

    {{-- Permission Bulk Delete --}}
    <script src="{{ asset('js/custom_backend/setting_management/permission/bulk_delete/bulk_delete_ui.js') }}"></script>
    <script src="{{ asset('js/custom_backend/setting_management/permission/bulk_delete/bulk_delete_request.js') }}"></script>
    <script src="{{ asset('js/custom_backend/setting_management/permission/bulk_delete/bulk_delete_init.js') }}"></script>
@stop
