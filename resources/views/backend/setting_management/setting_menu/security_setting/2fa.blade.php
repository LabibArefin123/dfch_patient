@extends('adminlte::page')

@section('title', 'Two-Factor Authentication')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/2fa_page/twofa_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/2fa_page/twofa_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/2fa_page/twofa_security.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/2fa_page/twofa_forms.css') }}">
@stop

@section('content')
    @include('backend.setting_management.setting_menu.partial_pages.2fa_page.header_part')
    @php
        $twoFactorVerified = is_null($user->two_factor_code);
        $twoFactorEnabled = (bool) $user->two_factor_enabled;
        $verificationPending = $twoFactorEnabled && !$twoFactorVerified;
    @endphp

    <div class="twofa-page">
        {{-- Security Overview --}}
        @include('backend.setting_management.setting_menu.partial_pages.2fa_page.part_1')
        {{-- Main Security Card --}}
        <div class="twofa-main-card">
            @include('backend.setting_management.setting_menu.partial_pages.2fa_page.part_2_a')
            <div class="twofa-card-body">
                {{-- Flash Messages --}}
                 @include('backend.setting_management.setting_menu.partial_pages.2fa_page.flash_part')
                {{-- Enable / Disable --}}
                @include('backend.setting_management.setting_menu.partial_pages.2fa_page.part_2_b')
                {{-- Verification Pending --}}
                @include('backend.setting_management.setting_menu.partial_pages.2fa_page.part_2_c')
                {{-- Admin Information --}}
                @include('backend.setting_management.setting_menu.partial_pages.2fa_page.part_2_d')
            </div>
            @include('backend.setting_management.setting_menu.partial_pages.2fa_page.part_3')
        </div>
    </div>
@stop
