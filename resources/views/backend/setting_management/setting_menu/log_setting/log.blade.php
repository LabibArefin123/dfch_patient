@extends('adminlte::page')

@section('title', 'System Logs')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_filter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/log_page/log_modal.css') }}">
@stop

@section('content')
    @include('backend.setting_management.setting_menu.partial_pages.log_page.header_part')
    <div class="log-page" id="logPage" data-url="{{ route('settings.logs') }}"
        data-clear-url="{{ route('settings.clearLogs') }}">
        {{-- Overview --}}
        @include('backend.setting_management.setting_menu.partial_pages.log_page.part_1')
        {{-- Main Log Card --}}
        <div class="log-main-card">
            <div class="log-card-header">
                {{-- Card Header Part L --}}
                @include('backend.setting_management.setting_menu.partial_pages.log_page.part_2_a')
                {{-- Card Header Part R --}}
                @include('backend.setting_management.setting_menu.partial_pages.log_page.part_2_b')
            </div>

            {{-- Filters --}}
            @include('backend.setting_management.setting_menu.modals.log_page.filter_part')
            <div class="log-table-section">
                {{-- Table Header --}}
                @include('backend.setting_management.setting_menu.partial_pages.log_page.part_3_a')
                {{-- Table Main Part --}}
                @include('backend.setting_management.setting_menu.partial_pages.log_page.part_3_b')
            </div>
            @include('backend.setting_management.setting_menu.partial_pages.log_page.part_4')
        </div>
    </div>

    {{-- Centered Log Details Modal --}}

    @include('backend.setting_management.setting_menu.modals.log_page.detail_modal')

@stop

@section('js')
    <script>
        window.logPageConfig = {
            url: "{{ route('settings.logs') }}",
            csrf: "{{ csrf_token() }}"
        };
    </script>

    <script src="{{ asset('js/custom_backend/setting_management/setting_menu/log_page/log_modal.js') }}"></script>
    <script src="{{ asset('js/custom_backend/setting_management/setting_menu/log_page/log_filters.js') }}"></script>
    <script src="{{ asset('js/custom_backend/setting_management/setting_menu/log_page/log_table.js') }}"></script>
@stop
