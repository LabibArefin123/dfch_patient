
@extends('adminlte::page')

@section('title', 'Theme Settings')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/theme_page/theme_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/theme_page/theme_intro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/theme_page/theme_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/theme_page/theme_selection.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_page/theme_page/theme_resp.css') }}">
@stop

@section('content')

    @php
        $themes = [
            'light' => [
                'name' => 'Light',
                'description' => 'Clean, bright and refreshing',
                'icon' => 'fa-sun',
                'background' => '#f3f6fb',
                'surface' => '#ffffff',
                'sidebar' => '#ffffff',
                'primary' => '#3478c7',
                'text' => '#29384d',
                'muted' => '#8190a4',
                'border' => '#e4eaf2',
            ],
            'dark' => [
                'name' => 'Dark',
                'description' => 'Elegant, focused and comfortable',
                'icon' => 'fa-moon',
                'background' => '#171e2b',
                'surface' => '#222c3c',
                'sidebar' => '#1d2736',
                'primary' => '#a899ff',
                'text' => '#e6edf6',
                'muted' => '#a0aec0',
                'border' => '#39465a',
            ],
            'mint' => [
                'name' => 'Mint Green',
                'description' => 'Fresh, natural and peaceful',
                'icon' => 'fa-leaf',
                'background' => '#eff7f2',
                'surface' => '#ffffff',
                'sidebar' => '#ffffff',
                'primary' => '#27865b',
                'text' => '#29483b',
                'muted' => '#7c9689',
                'border' => '#dcece2',
            ],
            'lavender' => [
                'name' => 'Lavender',
                'description' => 'Soft, creative and elegant',
                'icon' => 'fa-spa',
                'background' => '#f5f2fc',
                'surface' => '#ffffff',
                'sidebar' => '#ffffff',
                'primary' => '#7960c9',
                'text' => '#3c3557',
                'muted' => '#8a82a4',
                'border' => '#e9e3f5',
            ],
            'ocean' => [
                'name' => 'Ocean Blue',
                'description' => 'Refreshing, calm and modern',
                'icon' => 'fa-water',
                'background' => '#eef6fa',
                'surface' => '#ffffff',
                'sidebar' => '#ffffff',
                'primary' => '#087e9b',
                'text' => '#244052',
                'muted' => '#718b9b',
                'border' => '#dceaf0',
            ],
        ];

        $currentTheme = $currentTheme ?? 'light';

        if (!array_key_exists($currentTheme, $themes)) {
            $currentTheme = 'light';
        }

        $selectedTheme = old('theme_mode', $selectedTheme ?? $currentTheme);

        if (!array_key_exists($selectedTheme, $themes)) {
            $selectedTheme = $currentTheme;
        }
    @endphp

    <div class="theme-page">

        {{-- Page Header --}}
        <div class="theme-page-header">
            <div class="theme-header-left">
                <div class="theme-header-icon">
                    <i class="fas fa-palette"></i>
                </div>

                <div>
                    <h3>Theme Settings</h3>
                    <p>Manage your dashboard appearance and display preferences.</p>
                </div>
            </div>

            <a href="{{ route('settings.index') }}" class="theme-back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Settings</span>
            </a>
        </div>

        {{-- Notifications --}}
        @if (session('success'))
            <div class="alert theme-alert theme-alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert theme-alert theme-alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert theme-alert theme-alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Please review the following:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Intro --}}
        <div class="theme-intro-card">
            <div class="theme-intro-content">
                <div class="theme-intro-icon">
                    <i class="fas fa-swatchbook"></i>
                </div>

                <div>
                    <span class="theme-eyebrow">PERSONALIZATION</span>
                    <h3>Make Your Workspace Yours</h3>
                    <p>
                        Discover a collection of friendly color themes.
                        Choose the appearance that makes your everyday work
                        more comfortable and enjoyable.
                    </p>
                </div>
            </div>

            <div class="theme-intro-decoration">
                <i class="fas fa-palette"></i>
            </div>
        </div>

        {{-- Overview --}}
        <div class="theme-overview-grid">

            <div class="theme-overview-card">
                <div class="theme-overview-icon theme-icon-purple">
                    <i class="fas fa-palette"></i>
                </div>

                <div class="theme-overview-info">
                    <span>Current Theme</span>
                    <h4>{{ $themes[$currentTheme]['name'] }}</h4>
                    <small>Active dashboard appearance</small>
                </div>
            </div>

            <div class="theme-overview-card">
                <div class="theme-overview-icon theme-icon-blue">
                    <i class="fas fa-layer-group"></i>
                </div>

                <div class="theme-overview-info">
                    <span>Available Themes</span>
                    <h4>05 Themes</h4>
                    <small>Five unique color experiences</small>
                </div>
            </div>

            <div class="theme-overview-card">
                <div class="theme-overview-icon theme-icon-green">
                    <i class="fas fa-sliders-h"></i>
                </div>

                <div class="theme-overview-info">
                    <span>Customization</span>
                    <h4>Personalized</h4>
                    <small>Your preferred workspace style</small>
                </div>
            </div>

        </div>

        {{-- Theme Selection --}}
        <div class="theme-main-card">

            <div class="theme-card-heading">
                <div>
                    <span class="theme-section-label">DISPLAY PREFERENCES</span>
                    <h4>Choose Your Theme</h4>
                    <p>Select a color theme for your dashboard.</p>
                </div>

                <div class="theme-heading-icon">
                    <i class="fas fa-desktop"></i>
                </div>
            </div>

            <form action="{{ route('settings.theme.update') }}" method="POST">
                @csrf

                <div class="theme-options-grid">

                    @foreach ($themes as $key => $theme)

                        <label class="theme-option-label" for="theme_{{ $key }}">

                            <input
                                type="radio"
                                name="theme_mode"
                                id="theme_{{ $key }}"
                                value="{{ $key }}"
                                class="theme-radio"
                                {{ $selectedTheme === $key ? 'checked' : '' }}
                            >

                            <div class="theme-option-card">

                                {{-- Dashboard Preview --}}
                                <div
                                    class="theme-option-preview"
                                    style="
                                        --preview-bg: {{ $theme['background'] }};
                                        --preview-surface: {{ $theme['surface'] }};
                                        --preview-sidebar: {{ $theme['sidebar'] }};
                                        --preview-primary: {{ $theme['primary'] }};
                                        --preview-text: {{ $theme['text'] }};
                                        --preview-muted: {{ $theme['muted'] }};
                                        --preview-border: {{ $theme['border'] }};
                                    "
                                >

                                    <div class="preview-sidebar">
                                        <div class="preview-brand">
                                            <span></span>
                                            <i></i>
                                        </div>

                                        <div class="preview-sidebar-line active">
                                            <span></span>
                                            <i></i>
                                        </div>

                                        <div class="preview-sidebar-line">
                                            <span></span>
                                            <i></i>
                                        </div>

                                        <div class="preview-sidebar-line">
                                            <span></span>
                                            <i></i>
                                        </div>

                                        <div class="preview-sidebar-line">
                                            <span></span>
                                            <i></i>
                                        </div>
                                    </div>

                                    <div class="preview-main">

                                        <div class="preview-topbar">
                                            <span></span>
                                            <div>
                                                <i></i>
                                                <i></i>
                                            </div>
                                        </div>

                                        <div class="preview-heading">
                                            <span></span>
                                            <i></i>
                                        </div>

                                        <div class="preview-content-grid">
                                            <div class="preview-content-box">
                                                <span></span>
                                                <i></i>
                                            </div>

                                            <div class="preview-content-box">
                                                <span></span>
                                                <i></i>
                                            </div>
                                        </div>

                                        <div class="preview-table">
                                            <div></div>
                                            <div></div>
                                            <div></div>
                                        </div>

                                    </div>

                                    <div class="theme-preview-label">
                                        <i class="fas {{ $theme['icon'] }}"></i>
                                        {{ $theme['name'] }}
                                    </div>

                                </div>

                                {{-- Theme Details --}}
                                <div class="theme-option-details">

                                    <div class="theme-option-title">
                                        <div
                                            class="theme-mode-icon"
                                            style="
                                                --theme-accent: {{ $theme['primary'] }};
                                                --theme-accent-soft: {{ $theme['background'] }};
                                            "
                                        >
                                            <i class="fas {{ $theme['icon'] }}"></i>
                                        </div>

                                        <div>
                                            <h5>{{ $theme['name'] }}</h5>
                                            <span>{{ $theme['description'] }}</span>
                                        </div>
                                    </div>

                                    <div class="theme-option-check">
                                        <i class="fas fa-check"></i>
                                    </div>

                                </div>

                                <div class="theme-color-strip">
                                    <span style="background: {{ $theme['background'] }}"></span>
                                    <span style="background: {{ $theme['surface'] }}"></span>
                                    <span style="background: {{ $theme['primary'] }}"></span>
                                    <span style="background: {{ $theme['text'] }}"></span>
                                </div>

                            </div>

                        </label>

                    @endforeach

                </div>

                {{-- Information --}}
                <div class="theme-information">
                    <div class="theme-information-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>

                    <div>
                        <strong>Theme Preference</strong>
                        <p>
                            Your selected theme will be saved as your dashboard
                            appearance preference. Supported AdminLTE components
                            will use the selected color palette.
                        </p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="theme-form-actions">

                    <div class="theme-selection-hint">
                        <i class="fas fa-check-circle"></i>
                        Select your preferred dashboard appearance.
                    </div>

                    <button type="submit" class="btn theme-save-btn">
                        <i class="fas fa-save"></i>
                        Save Theme Settings
                    </button>

                </div>

            </form>
        </div>

    </div>

@stop
