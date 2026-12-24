{{-- resources/views/setting_management/setting/language.blade.php --}}
@extends('adminlte::page')

@section('title', 'Language Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_intro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_selection.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/language_page/language_resp.css') }}">
@stop

@section('content')
    @include('backend.setting_management.setting_menu.partial_pages.language_page.header_part')
    <div class="language-page">
        {{-- Introduction --}}
        @include('backend.setting_management.setting_menu.partial_pages.language_page.part_1')
        {{-- Overview Cards --}}
        @include('backend.setting_management.setting_menu.partial_pages.language_page.part_2')
        {{-- Language Selection --}}
        <div class="language-settings-card">
            @include('backend.setting_management.setting_menu.partial_pages.language_page.part_3_a')
            <div class="language-settings-body">
                @include('backend.setting_management.setting_menu.partial_pages.language_page.flash_part')
                <form action="{{ route('settings.language.update') }}" method="POST">
                    @csrf
                    @include('backend.setting_management.setting_menu.partial_pages.language_page.part_3_b')
                    {{-- Information --}}
                    @include('backend.setting_management.setting_menu.partial_pages.language_page.part_3_c')
                </form>
            </div>
        </div>
    </div>
@stop
