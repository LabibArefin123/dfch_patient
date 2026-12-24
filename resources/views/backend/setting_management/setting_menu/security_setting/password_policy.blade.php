@extends('adminlte::page')

@section('title', 'Password Policy')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/policy_page/policy_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/policy_page/policy_intro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/policy_page/policy_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/policy_page/policy_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/policy_page/policy_resp.css') }}">
@stop

@section('content')
    @include('backend.setting_management.setting_menu.partial_pages.policy_page.header_part')
    <div class="password-policy-page">
        {{-- Introduction --}}
        @include('backend.setting_management.setting_menu.partial_pages.policy_page.part_1')
        {{-- Overview Cards --}}
        @include('backend.setting_management.setting_menu.partial_pages.policy_page.part_2')
        {{-- Policy Details --}}
        @include('backend.setting_management.setting_menu.partial_pages.policy_page.part_3')
        {{-- Security Note --}}
        @include('backend.setting_management.setting_menu.partial_pages.policy_page.part_4')
    </div>
@stop
