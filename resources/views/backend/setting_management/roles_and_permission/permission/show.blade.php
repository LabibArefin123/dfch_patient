@extends('adminlte::page')

@section('title', 'Permission Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/permission_show.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/show_roles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/permission/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="permission-show-page-header">
        <div>
            <span class="permission-show-eyebrow">ACCESS CONTROL</span>
            <h1>Permission Details</h1>
            <p>View permission configuration and assigned roles.</p>
        </div>

        <div class="permission-show-header-actions">
            <a href="{{ route('permissions.index') }}" class="permission-show-back">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Permissions</span>
            </a>

            <a href="{{ route('permissions.edit', $permission->id) }}" class="permission-show-edit">
                <i class="fas fa-pen"></i>
                <span>Edit Permission</span>
            </a>
        </div>
    </div>
    @php
        $roleCount = $permission->roles->count();
    @endphp

    <div class="container-fluid permission-show-container">

        {{-- Overview --}}
        <div class="permission-show-overview">

            <div class="permission-show-overview-content">
                <div class="permission-show-main-icon">
                    <i class="fas fa-key"></i>
                </div>

                <div class="permission-show-main-info">
                    <span class="permission-show-label">PERMISSION NAME</span>

                    <h3>{{ $permission->name }}</h3>

                    <div class="permission-show-meta">
                        <span>
                            <i class="fas fa-fingerprint"></i>
                            ID: {{ $permission->id }}
                        </span>

                        <span>
                            <i class="fas fa-shield-alt"></i>
                            {{ strtoupper($permission->guard_name) }} Guard
                        </span>
                    </div>
                </div>
            </div>

            <div class="permission-show-overview-status">
                <span class="permission-show-status-dot"></span>
                <span>Registered Permission</span>
            </div>

        </div>

        {{-- Statistics --}}
        <div class="row permission-show-statistics">

            <div class="col-lg-4 col-md-6">
                <div class="permission-show-stat-card">
                    <div class="permission-show-stat-icon blue">
                        <i class="fas fa-user-shield"></i>
                    </div>

                    <div>
                        <span>Assigned Roles</span>
                        <h3>{{ $roleCount }}</h3>
                        <small>Roles using this permission</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="permission-show-stat-card">
                    <div class="permission-show-stat-icon green">
                        <i class="fas fa-calendar-plus"></i>
                    </div>

                    <div>
                        <span>Created Date</span>
                        <h3 class="permission-show-stat-date">
                            {{ $permission->created_at?->format('d M Y') ?? 'N/A' }}
                        </h3>
                        <small>Permission registration date</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="permission-show-stat-card">
                    <div class="permission-show-stat-icon purple">
                        <i class="fas fa-clock"></i>
                    </div>

                    <div>
                        <span>Last Updated</span>
                        <h3 class="permission-show-stat-date">
                            {{ $permission->updated_at?->format('d M Y') ?? 'N/A' }}
                        </h3>
                        <small>Most recent modification</small>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            {{-- Permission Information --}}
            <div class="col-lg-5">
                <div class="permission-show-card h-100">

                    <div class="permission-show-card-header">
                        <div class="permission-show-card-heading">
                            <span class="permission-show-card-icon">
                                <i class="fas fa-info-circle"></i>
                            </span>

                            <div>
                                <h5>Permission Information</h5>
                                <p>Basic permission configuration.</p>
                            </div>
                        </div>
                    </div>

                    <div class="permission-show-card-body">

                        <div class="permission-show-detail-item">
                            <span class="permission-show-detail-label">
                                Permission ID
                            </span>

                            <span class="permission-show-detail-value">
                                #{{ $permission->id }}
                            </span>
                        </div>

                        <div class="permission-show-detail-item">
                            <span class="permission-show-detail-label">
                                Permission Name
                            </span>

                            <span class="permission-show-detail-value permission-name-value">
                                {{ $permission->name }}
                            </span>
                        </div>

                        <div class="permission-show-detail-item">
                            <span class="permission-show-detail-label">
                                Guard Name
                            </span>

                            <span class="permission-show-guard">
                                {{ $permission->guard_name }}
                            </span>
                        </div>

                        <div class="permission-show-detail-item">
                            <span class="permission-show-detail-label">
                                Created At
                            </span>

                            <span class="permission-show-detail-value">
                                {{ $permission->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </span>
                        </div>

                        <div class="permission-show-detail-item">
                            <span class="permission-show-detail-label">
                                Updated At
                            </span>

                            <span class="permission-show-detail-value">
                                {{ $permission->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Assigned Roles --}}
            <div class="col-lg-7">
                <div class="permission-show-card h-100">

                    <div class="permission-show-card-header">
                        <div class="permission-show-card-heading">
                            <span class="permission-show-card-icon roles">
                                <i class="fas fa-users-cog"></i>
                            </span>

                            <div>
                                <h5>Assigned Roles</h5>
                                <p>Roles that currently have this permission.</p>
                            </div>
                        </div>

                        <span class="permission-show-count">
                            {{ $roleCount }} {{ Str::plural('Role', $roleCount) }}
                        </span>
                    </div>

                    <div class="permission-show-card-body permission-show-roles-body">

                        @forelse ($permission->roles as $role)
                            <div class="permission-show-role-item">

                                <div class="permission-show-role-icon">
                                    <i class="fas fa-user-shield"></i>
                                </div>

                                <div class="permission-show-role-info">
                                    <strong>{{ $role->name }}</strong>
                                    <small>Guard: {{ $role->guard_name }}</small>
                                </div>

                                <span class="permission-show-role-badge">
                                    Assigned
                                </span>

                            </div>
                        @empty
                            <div class="permission-show-empty">
                                <div class="permission-show-empty-icon">
                                    <i class="fas fa-user-lock"></i>
                                </div>

                                <h6>No Roles Assigned</h6>

                                <p>
                                    This permission has not been assigned to any role yet.
                                </p>
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>

        </div>

        {{-- Security Note --}}
        <div class="permission-show-security-note">
            <div class="permission-show-security-icon">
                <i class="fas fa-shield-alt"></i>
            </div>

            <div>
                <strong>Permission Security</strong>
                <p>
                    Assign permissions carefully. Every role with this permission
                    receives the access associated with it.
                </p>
            </div>
        </div>

    </div>
@stop
