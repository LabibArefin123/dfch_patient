
@extends('adminlte::page')

@section('title', 'Device Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/show_page/show_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/show_page/show_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="ud-show-page">
        {{-- Page Header --}}
        <div class="uds-page-header">
            <div class="uds-header-left">
                <div class="uds-breadcrumb">
                    <span>Security</span>
                    <i class="fas fa-chevron-right"></i>
                    <a href="{{ route('user_devices.index') }}">User Devices</a>
                    <i class="fas fa-chevron-right"></i>
                    <strong>Device Details</strong>
                </div>

                <div class="uds-title-row">
                    <div class="uds-title-icon">
                        <i class="fas fa-laptop"></i>
                    </div>

                    <div>
                        <h1>Device Details</h1>
                        <p>Review device information, login activity and security status.</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('user_devices.index') }}" class="uds-back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Devices
            </a>
        </div>

        {{-- Device Overview --}}
        <div class="uds-overview-card">
            <div class="uds-overview-icon">
                <i class="fas fa-desktop"></i>
            </div>

            <div class="uds-overview-info">
                <span class="uds-overview-label">Registered Device</span>

                <h4>{{ $device->device_name ?: 'Unknown Device' }}</h4>

                <span class="uds-overview-ip">
                    <i class="fas fa-network-wired"></i>
                    {{ $device->ip_address ?: 'No IP address available' }}
                </span>
            </div>

            <div class="uds-overview-status">
                @if ($device->is_banned)
                    <span class="uds-status-badge uds-status-banned">
                        <span></span> Banned
                    </span>
                @else
                    <span class="uds-status-badge uds-status-active">
                        <span></span> Active
                    </span>
                @endif
            </div>
        </div>

        {{-- Device Information --}}
        <div class="uds-details-card">
            <div class="uds-card-header">
                <div>
                    <h5>
                        <i class="fas fa-info-circle"></i>
                        Device Information
                    </h5>
                    <p>Registered device and user account details.</p>
                </div>

                <span class="uds-card-tag">
                    <i class="fas fa-shield-alt"></i>
                    Security Record
                </span>
            </div>

            <div class="uds-card-body">
                <div class="uds-section-heading">
                    <span class="uds-section-icon">
                        <i class="fas fa-user"></i>
                    </span>
                    User Information
                </div>

                <div class="row uds-info-grid">
                    <div class="col-md-6">
                        <div class="uds-info-field">
                            <label>User Name</label>
                            <div class="uds-info-value">
                                <i class="fas fa-user-circle"></i>
                                {{ optional($device->user)->name ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="uds-info-field">
                            <label>IP Address</label>
                            <div class="uds-info-value uds-monospace">
                                <i class="fas fa-network-wired"></i>
                                {{ $device->ip_address ?: '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="uds-section-divider"></div>

                <div class="uds-section-heading">
                    <span class="uds-section-icon">
                        <i class="fas fa-laptop"></i>
                    </span>
                    Device Information
                </div>

                <div class="row uds-info-grid">
                    <div class="col-md-6">
                        <div class="uds-info-field">
                            <label>Device Name</label>
                            <div class="uds-info-value">
                                <i class="fas fa-desktop"></i>
                                {{ $device->device_name ?: '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="uds-info-field">
                            <label>Device Type (OS + Browser)</label>
                            <div class="uds-info-value">
                                <i class="fas fa-window-maximize"></i>
                                {{ $device->device_type ?: '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="uds-info-field">
                            <label>Last Login</label>
                            <div class="uds-info-value">
                                <i class="far fa-clock"></i>

                                {{ $device->last_login_at
                                    ? $device->last_login_at->format('d M Y, h:i A')
                                    : '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="uds-info-field">
                            <label>Device Status</label>

                            <div class="uds-info-value uds-status-value">
                                @if ($device->is_banned)
                                    <span class="uds-status-badge uds-status-banned">
                                        <span></span> Banned
                                    </span>
                                @else
                                    <span class="uds-status-badge uds-status-active">
                                        <span></span> Active
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

                <div class="uds-section-divider"></div>

                {{-- User Agent --}}
                <div class="uds-section-heading">
                    <span class="uds-section-icon">
                        <i class="fas fa-code"></i>
                    </span>
                    Browser & Device Signature
                </div>

                <div class="uds-info-field uds-user-agent-field">
                    <label>User Agent</label>

                    <div class="uds-user-agent-box">
                        <div class="uds-user-agent-icon">
                            <i class="fas fa-terminal"></i>
                        </div>

                        <div class="uds-user-agent-content">
                            {{ $device->user_agent ?: 'No user agent information available.' }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div class="uds-card-footer">
                <span>
                    <i class="fas fa-info-circle"></i>
                    Device information is displayed in read-only mode.
                </span>

                <a href="{{ route('user_devices.index') }}" class="uds-footer-back">
                    <i class="fas fa-arrow-left"></i>
                    Back to Device List
                </a>
            </div>
        </div>

        {{-- Security Footer --}}
        <div class="uds-page-footer">
            <span>
                <i class="fas fa-shield-alt"></i>
                Device Security Management
            </span>
            <span>
                Review unfamiliar devices and manage access from the device list.
            </span>
        </div>
    </div>
@stop

