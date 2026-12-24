@extends('adminlte::page')

@section('title', 'Session Timeout / Auto Logout')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_controls.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/timeout_page/timeout_resp.css') }}">
@stop

@section('content')
    @include('backend.setting_management.setting_menu.partial_pages.timeout_page.header_part')
    <div class="timeout-page">
        {{-- Notifications --}}
        @include('backend.setting_management.setting_menu.partial_pages.timeout_page.flash_part')
        {{-- Intro Panel --}}
        @include('backend.setting_management.setting_menu.partial_pages.timeout_page.part_1')
        {{-- Main Content --}}
        <div class="timeout-content-grid">
            @include('backend.setting_management.setting_menu.partial_pages.timeout_page.part_2_a')
            {{-- Sidebar --}}
            @include('backend.setting_management.setting_menu.partial_pages.timeout_page.part_2_b')
        </div>
        @include('backend.setting_management.setting_menu.partial_pages.timeout_page.part_3')
    </div>
@stop
