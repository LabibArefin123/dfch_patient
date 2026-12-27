@extends('adminlte::page')

@section('title', 'System Problems')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/index_page/index_badges.css') }}">
    <link rel="stylesheet"
        href="{{ asset('css/backend/setting_management/system_problem/index_page/index_components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/index_page/index_resp.css') }}">
@stop

@section('content')
    <div class="system-problem-page">

        {{-- Page Header --}}
        <div class="system-problem-header">
            <div class="system-problem-header-content">
                <div class="system-problem-heading">
                    <div class="system-problem-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>
                        <div class="system-problem-eyebrow">SYSTEM MANAGEMENT</div>
                        <h1>System Problems</h1>
                        <p>Monitor reported issues, review their details and manage notifications.</p>
                    </div>
                </div>

                <div class="system-problem-header-meta">
                    <span class="system-live-indicator"></span>
                    <span>Issue Monitoring</span>
                </div>
            </div>
        </div>

        {{-- Table Section --}}
        <div class="system-problem-card">

            <div class="system-problem-card-header">
                <div>
                    <h5>
                        <i class="fas fa-list-ul"></i>
                        Reported Problems
                    </h5>
                    <p>Review and manage submitted system issues.</p>
                </div>

                <div class="system-problem-card-label">
                    <i class="fas fa-database"></i>
                    Live Records
                </div>
            </div>

            <div class="system-problem-table-wrapper">
                <table id="systemProblemTable" class="table system-problem-table w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Problem ID</th>
                            <th>Title</th>
                            <th>Priority</th>
                            <th>Status Email</th>
                            <th>Remarks</th>
                            <th>Notify</th>
                            <th>Attachment</th>
                            <th>Reported At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>

            <div class="system-problem-card-footer">
                <span>
                    <i class="fas fa-info-circle"></i>
                    Use the action buttons to manage reported problems.
                </span>
            </div>
        </div>

    </div>

    {{-- DataTable Error Toast --}}
    <div id="dtErrorToast" class="system-problem-toast">
        <div class="system-problem-toast-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>

        <div class="system-problem-toast-content">
            <strong>Unable to load records</strong>
            <span id="dtErrorMessage">
                A system configuration issue was detected.
            </span>
        </div>

        <button type="button" class="system-problem-toast-close" id="closeDtErrorToast" aria-label="Close">
            <i class="fas fa-times"></i>
        </button>
    </div>
@stop

@section('js')
    <script>
        window.systemProblemConfig = {
            indexUrl: @json(route('system_problems.index')),
            notifyUrl: @json(url('/system-problems/notify/__ID__')),
            csrfToken: @json(csrf_token())
        };
    </script>

    <script src="{{ asset('js/custom_backend/setting_management/system_problem/index_page/system-problem-table.js') }}">
    </script>
    <script src="{{ asset('js/custom_backend/setting_management/system_problem/index_page/system-problem-action.js') }}">
    </script>
@stop
