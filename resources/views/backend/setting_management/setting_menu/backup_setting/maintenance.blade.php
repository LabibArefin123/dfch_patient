@extends('adminlte::page')

@section('title', 'Maintenance Control Center')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_status.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_preview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/maintenance_page/maintenance_resp.css') }}">
@stop

@section('content')
    <div class="maintenance-page">
        @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.header_part')
        @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.flash_part')
        @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_1')
        <div class="maintenance-content-grid">
            {{-- LEFT: SETTINGS --}}
            <div class="maintenance-main-column">
                @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_2_header')
                <form action="{{ route('settings.maintenance.update') }}" method="POST" id="maintenanceSettingsForm">
                    @csrf
                    {{-- Maintenance Toggle --}}
                    @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_2_a')
                    {{-- Maintenance Message --}}
                    @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_2_b')
                    {{-- Save Actions --}}
                    @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_2_c')
                </form>
            </div>

            {{-- RIGHT: STATUS & GUIDANCE --}}
            <div class="maintenance-sidebar">
                {{-- Status Card --}}
                @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_3_a')
                {{-- Guidelines --}}
                @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_3_b')
                {{-- Security Notice --}}
                @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_3_c')
            </div>
        </div>
        @include('backend.setting_management.setting_menu.partial_pages.maintenance_page.part_4')
    </div>
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/setting_management/setting_menu/maintenance_page/maintenance.js') }}"></script>
@stop
