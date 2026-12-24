@extends('adminlte::page')

@section('title', 'Security Logs')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/security_logs/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/security_logs/index_filters.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/security_logs/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/security_logs/index_badges.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/security_logs/index_resp.css') }}">
@stop

@section('content')
    <div class="security-logs-page">

        {{-- Page Header --}}
        <div class="security-page-header">
            <div class="security-header-content">
                <h1 class="security-header-title">
                    <i class="fas fa-shield-alt"></i>
                    Security Logs
                </h1>

                <p class="security-header-subtitle">
                    Monitor suspicious requests, attack attempts, and security events.
                </p>
            </div>

            <div class="security-header-status">
                <i class="fas fa-circle"></i>
                Security Monitoring
            </div>
        </div>

        {{-- Filters --}}
        <div class="security-filter-card">

            <div class="security-filter-header">
                <i class="fas fa-filter"></i>
                Filter Security Events
            </div>

            <form method="GET" action="{{ route('security_logs.index') }}" class="security-filter-form">

                <input type="text" name="search" class="form-control" placeholder="Search IP / URL"
                    value="{{ request('search') }}">

                <select name="attack_type" class="form-control">
                    <option value="">All Attack Types</option>

                    <option value="SQL_INJECTION" @selected(request('attack_type') === 'SQL_INJECTION')>
                        SQL Injection
                    </option>

                    <option value="XSS" @selected(request('attack_type') === 'XSS')>
                        XSS
                    </option>

                    <option value="PATH_TRAVERSAL" @selected(request('attack_type') === 'PATH_TRAVERSAL')>
                        Path Traversal
                    </option>

                    <option value="COMMAND_INJECTION" @selected(request('attack_type') === 'COMMAND_INJECTION')>
                        Command Injection
                    </option>
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Apply Filters
                </button>

                <a href="{{ route('security_logs.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-undo"></i>
                    Reset
                </a>

            </form>
        </div>

        {{-- Security Logs Table --}}
        <div class="card security-log-card">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list-alt"></i>
                    Security Event Records
                </h3>

                <span class="security-header-status">
                    <i class="fas fa-database"></i>
                    {{ $logs->total() }} Records
                </span>
            </div>

            <div class="card-body">
                <div class="table-responsive">

                    <table class="table security-log-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>IP Address</th>
                                <th>Country</th>
                                <th>Attack Type</th>
                                <th>Request URL</th>
                                <th>User</th>
                                <th>Detected</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($logs as $log)
                                @php
                                    $attackClass = match ($log->attack_type) {
                                        'SQL_INJECTION' => 'security-attack-sql',
                                        'XSS' => 'security-attack-xss',
                                        'PATH_TRAVERSAL' => 'security-attack-path',
                                        'COMMAND_INJECTION' => 'security-attack-command',
                                        default => 'security-attack-default',
                                    };

                                    $attemptKey = $log->ip_address . '|' . $log->attack_type;
                                    $attempts = $blockedAttempts[$attemptKey] ?? 0;
                                @endphp

                                <tr>
                                    <td class="log-index">
                                        {{ $logs->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <span class="security-ip-address">
                                            {{ $log->ip_address }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="security-country">
                                            <i class="fas fa-globe-americas mr-1"></i>
                                            {{ $log->country ?: 'Unknown' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="security-attack-badge {{ $attackClass }}">
                                            {{ $log->attack_type }}
                                        </span>

                                        @if ($attempts >= 3)
                                            <br>
                                            <span class="security-blocked-badge">
                                                <i class="fas fa-ban"></i>
                                                Blocked
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="security-url" title="{{ $log->url }}">
                                            {{ Str::limit($log->url, 40) }}
                                        </span>
                                    </td>

                                    <td>
                                        @if ($log->user)
                                            <span class="security-user">
                                                <i class="fas fa-user-circle mr-1"></i>
                                                {{ $log->user->name }}
                                            </span>
                                        @else
                                            <span class="security-guest">
                                                <i class="fas fa-user-secret mr-1"></i>
                                                Guest
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="security-log-time"
                                            title="{{ $log->created_at->format('d M Y, h:i A') }}">
                                            <i class="far fa-clock mr-1"></i>
                                            {{ $log->created_at->diffForHumans() }}
                                        </span>
                                    </td>

                                    <td>
                                        <form method="POST" action="{{ route('security_logs.destroy', $log->id) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this security log?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="security-delete-btn">
                                                <i class="fas fa-trash-alt"></i>
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="security-empty-state">
                                        <i class="fas fa-shield-alt"></i>
                                        <strong>No Security Logs Found</strong>
                                        <div>
                                            No security events match your current filters.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>
            </div>

            {{-- Pagination --}}
            @if ($logs->hasPages())
                <div class="card-footer">
                    {{ $logs->appends(request()->query())->links() }}
                </div>
            @endif

        </div>

    </div>
@stop
