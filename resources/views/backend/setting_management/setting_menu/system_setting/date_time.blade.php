{{-- resources/views/setting_management/setting/datetime.blade.php --}}
@extends('adminlte::page')

@section('title', 'Date & Time Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_intro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_settings.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/datetime_page/datetime_resp.css') }}">
@stop

@section('content')
    @include('backend.setting_management.setting_menu.partial_pages.datetime_page.header_part')

    <div class="datetime-page">
        {{-- Introduction --}}
        @include('backend.setting_management.setting_menu.partial_pages.datetime_page.part_1')
        {{-- Overview Cards --}}
        @include('backend.setting_management.setting_menu.partial_pages.datetime_page.part_2')
        {{-- Settings Card --}}
        <div class="datetime-settings-card">
            @include('backend.setting_management.setting_menu.partial_pages.datetime_page.part_3_a')

            <div class="datetime-settings-body">
                {{-- Success Message --}}
                @if (session('success'))
                    <div class="datetime-success-message">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="datetime-error-message">
                        <i class="fas fa-exclamation-circle"></i>

                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('settings.datetime.update') }}" method="POST">
                    @csrf
                    {{-- Timezone --}}
                    @include('backend.setting_management.setting_menu.partial_pages.datetime_page.part_3_b')
                    <div class="datetime-section-divider"></div>
                    {{-- Date Format --}}
                    @include('backend.setting_management.setting_menu.partial_pages.datetime_page.part_3_c')
                    <div class="datetime-section-divider"></div>
                    {{-- Time Format --}}
                    @include('backend.setting_management.setting_menu.partial_pages.datetime_page.part_3_d')
                    {{-- Notice --}}
                    @include('backend.setting_management.setting_menu.partial_pages.datetime_page.part_3_e')
                    {{-- Footer --}}
                    @include('backend.setting_management.setting_menu.partial_pages.datetime_page.part_3_f')
                </form>
            </div>
        </div>
    </div>
@stop
