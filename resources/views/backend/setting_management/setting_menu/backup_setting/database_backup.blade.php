@extends('adminlte::page')

@section('title', 'Database Backup Center')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/backup_page/backup_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/backup_page/backup_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/backup_page/backup_panel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/backup_page/backup_resp.css') }}">
@stop

@section('content')
    <div class="backup-page">
        {{-- Page Header --}}
        @include('backend.setting_management.setting_menu.partial_pages.backup_page.header_part')
        {{-- Backup Hero --}}
        @include('backend.setting_management.setting_menu.partial_pages.backup_page.part_1')
        {{-- Main Content --}}
        <div class="backup-content-grid">
            {{-- Backup Generation --}}
            <div class="backup-main-column">
                @include('backend.setting_management.setting_menu.partial_pages.backup_page.part_2_a')

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="backup-alert backup-alert-success">
                        <span class="backup-alert-icon">
                            <i class="fas fa-check-circle"></i>
                        </span>

                        <div>
                            <strong>Operation Successful</strong>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="backup-alert backup-alert-danger">
                        <span class="backup-alert-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </span>

                        <div>
                            <strong>Backup Operation Failed</strong>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="backup-alert backup-alert-danger">
                        <span class="backup-alert-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>

                        <div>
                            <strong>Please Check Your Request</strong>

                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif
                @include('backend.setting_management.setting_menu.partial_pages.backup_page.part_2_b')
                {{-- File Naming --}}
                @include('backend.setting_management.setting_menu.partial_pages.backup_page.part_2_c')
            </div>

            {{-- Sidebar --}}
            <div class="backup-sidebar">
                {{-- Backup Information --}}
                @include('backend.setting_management.setting_menu.partial_pages.backup_page.part_3_a')
                {{-- Preparation Checklist --}}
                @include('backend.setting_management.setting_menu.partial_pages.backup_page.part_3_b')
                {{-- Security Notice --}}
                @include('backend.setting_management.setting_menu.partial_pages.backup_page.part_3_c')
            </div>
        </div>

        {{-- Footer Note --}}
        @include('backend.setting_management.setting_menu.partial_pages.backup_page.part_4')
    </div>
@stop
