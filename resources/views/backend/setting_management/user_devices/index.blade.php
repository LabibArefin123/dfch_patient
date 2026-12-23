
@extends('adminlte::page')

@section('title', 'User Devices')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/index_page/index_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/user_device/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="ud-page">
        {{-- Page Header --}}
        <div class="ud-page-header">
            <div class="ud-header-content">
                <div class="ud-breadcrumb">
                    <span>Security</span>
                    <i class="fas fa-chevron-right"></i>
                    <strong>User Devices</strong>
                </div>

                <div class="ud-title-row">
                    <div class="ud-title-icon">
                        <i class="fas fa-laptop"></i>
                    </div>

                    <div>
                        <h1 class="ud-page-title">User Devices</h1>
                        <p class="ud-page-subtitle">
                            Monitor registered devices, review login activity and manage device access.
                        </p>
                    </div>
                </div>
            </div>

            <div class="ud-header-meta">
                <span class="ud-security-label">
                    <i class="fas fa-shield-alt"></i>
                    Device Security
                </span>

                <div class="ud-record-count">
                    <span class="ud-count-label">Total Records</span>
                    <strong>{{ $devices->total() }}</strong>
                </div>
            </div>
        </div>

        {{-- Table Section --}}
        <div class="ud-table-card">

            <div class="ud-table-card-header">
                <div>
                    <h5>
                        <i class="fas fa-desktop"></i>
                        Registered Devices
                    </h5>
                    <p>Review device information and control access permissions.</p>
                </div>

                <div class="ud-table-header-right">
                    <span class="ud-table-indicator">
                        <span class="ud-indicator-dot"></span>
                        Device Management
                    </span>
                </div>
            </div>

            <div class="ud-table-body">

                <div class="table-responsive">
                    <table class="table ud-device-table" id="dataTables">

                        <thead>
                            <tr>
                                <th class="ud-col-number">#</th>
                                <th>User</th>
                                <th class="text-center">IP Address</th>
                                <th>Device</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Last Login</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Access Control</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($devices as $device)
                                <tr>
                                    <td class="ud-row-number">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="ud-user-cell">
                                            <div class="ud-user-avatar">
                                                <i class="fas fa-user"></i>
                                            </div>

                                            <div class="ud-user-info">
                                                <strong>
                                                    {{ optional($device->user)->name ?? 'Unknown User' }}
                                                </strong>
                                                <span>User Account</span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <span class="ud-ip-address">
                                            <i class="fas fa-network-wired"></i>
                                            {{ $device->ip_address ?: '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="ud-device-name">
                                            <i class="fas fa-laptop"></i>
                                            <span>{{ $device->device_name ?: 'Unknown Device' }}</span>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <span class="ud-type-badge">
                                            {{ $device->device_type ?: 'Unknown' }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="ud-login-time"
                                             title="{{ $device->last_login_at }}">
                                            <strong>
                                                {{ $device->last_login_at
                                                    ? $device->last_login_at->diffForHumans()
                                                    : '-' }}
                                            </strong>
                                            @if ($device->last_login_at)
                                                <span>
                                                    {{ $device->last_login_at->format('d M Y, h:i A') }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        @if ($device->is_banned)
                                            <span class="ud-status-badge ud-status-banned">
                                                <span></span> Banned
                                            </span>
                                        @else
                                            <span class="ud-status-badge ud-status-active">
                                                <span></span> Active
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        @if (!$device->is_banned)
                                            <form method="POST"
                                                  action="{{ route('user_devices.ban', $device->id) }}"
                                                  class="ud-inline-form"
                                                  onsubmit="return confirm('Are you sure you want to ban this device?')">
                                                @csrf

                                                <button type="submit" class="ud-action-btn ud-ban-btn">
                                                    <i class="fas fa-ban"></i>
                                                    Ban Device
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST"
                                                  action="{{ route('user_devices.unban', $device->id) }}"
                                                  class="ud-inline-form"
                                                  onsubmit="return confirm('Are you sure you want to unban this device?')">
                                                @csrf

                                                <button type="submit" class="ud-action-btn ud-unban-btn">
                                                    <i class="fas fa-unlock"></i>
                                                    Unban
                                                </button>
                                            </form>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="ud-row-actions">

                                            <a href="{{ route('user_devices.show', $device->id) }}"
                                               class="ud-action-btn ud-view-btn"
                                               title="View device details">
                                                <i class="fas fa-eye"></i>
                                                View
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('user_devices.destroy', $device->id) }}"
                                                  class="ud-inline-form"
                                                  onsubmit="return confirm('Delete this device permanently?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="ud-action-btn ud-delete-btn"
                                                        title="Delete device">
                                                    <i class="fas fa-trash-alt"></i>
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9">
                                        <div class="ud-empty-state">
                                            <div class="ud-empty-icon">
                                                <i class="fas fa-laptop"></i>
                                            </div>
                                            <strong>No registered devices found</strong>
                                            <span>Device records will appear here when available.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                @if ($devices->hasPages())
                    <div class="ud-pagination">
                        <div class="ud-pagination-info">
                            Showing {{ $devices->firstItem() }}–{{ $devices->lastItem() }}
                            of {{ $devices->total() }} devices
                        </div>

                        <div>
                            {{ $devices->links() }}
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- Footer Note --}}
        <div class="ud-page-footer">
            <span>
                <i class="fas fa-info-circle"></i>
                Review unfamiliar devices and restrict access when necessary.
            </span>

            <span class="ud-footer-secure">
                <i class="fas fa-shield-alt"></i>
                Security Management
            </span>
        </div>
    </div>
@stop
