@extends('adminlte::page')

@section('title', 'Activity Logs')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/activity_logs/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/activity_logs/index_filters.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/activity_logs/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/activity_logs/activity_modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/activity_logs/activity_resp.css') }}">
@stop

@section('content')

    {{-- PAGE HEADER --}}
    <div class="activity-header">
        <div class="activity-header-content">
            <div class="activity-header-icon">
                <i class="fas fa-history"></i>
            </div>

            <div>
                <h4 class="activity-title">Activity Logs</h4>
                <p class="activity-subtitle mb-0">
                    Monitor user activities and system changes.
                </p>
            </div>
        </div>

        <button type="button"
            class="btn activity-filter-toggle"
            data-toggle="collapse"
            data-target="#filterSection"
            aria-expanded="false"
            aria-controls="filterSection">
            <i class="fas fa-filter mr-1"></i>
            Filters
            <i class="fas fa-chevron-down ml-2 filter-toggle-icon"></i>
        </button>
    </div>

    {{-- FILTER SECTION --}}
    <div class="card activity-filter-card collapse mb-3" id="filterSection">
        <div class="card-header">
            <div class="activity-card-heading">
                <span class="activity-card-icon">
                    <i class="fas fa-sliders-h"></i>
                </span>
                <div>
                    <h6 class="mb-0">Filter Activity Logs</h6>
                    <small>Find records using the available filters.</small>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <label for="user">User</label>
                    <select id="user" class="form-control form-control-sm">
                        <option value="">All Users</option>
                        @foreach ($users as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <label for="log_name">Log</label>
                    <input type="text" id="log_name" class="form-control form-control-sm"
                        placeholder="Enter log name">
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <label for="from_date">From</label>
                    <input type="date" id="from_date" class="form-control form-control-sm">
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <label for="to_date">To</label>
                    <input type="date" id="to_date" class="form-control form-control-sm">
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <label for="source">Source</label>
                    <select id="source" name="source" class="form-control form-control-sm">
                        <option value="">All Sources</option>
                        @foreach ($sources as $key => $label)
                            <option value="{{ $key }}" {{ request('source') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                    <label for="description">Description</label>
                    <input type="text" id="description" class="form-control form-control-sm"
                        placeholder="Search description">
                </div>

            </div>

            <div class="activity-filter-actions">
                <button type="button" class="btn btn-success btn-sm" id="filterBtn">
                    <i class="fas fa-search mr-1"></i>
                    Apply Filters
                </button>

                <button type="button" class="btn btn-light btn-sm" id="resetFilterBtn">
                    <i class="fas fa-redo mr-1"></i>
                    Reset
                </button>
            </div>
        </div>
    </div>

    {{-- ACTIVITY TABLE --}}
    <div class="card activity-table-card">
        <div class="card-header">
            <div class="activity-card-heading">
                <span class="activity-card-icon">
                    <i class="fas fa-list-alt"></i>
                </span>
                <div>
                    <h6 class="mb-0">Activity Records</h6>
                    <small>Review recorded system activities.</small>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table
                    class="table table-hover table-sm activity-table"
                    id="dataTables"
                    data-url="{{ route('activity.logs.index') }}"
                    data-delete-url="{{ route('activity.logs.destroy', ':id') }}">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Log</th>
                            <th>Description</th>
                            <th>Model</th>
                            <th>ID</th>
                            <th>Details</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="activity-page-spacer"></div>

    {{-- ACTIVITY DETAILS MODAL --}}
    <div class="modal fade activity-details-modal" id="propertyModal"
        tabindex="-1" role="dialog" aria-labelledby="activityModalTitle" aria-hidden="true">

        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <div class="activity-modal-heading">
                        <div class="activity-modal-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <div>
                            <h5 class="modal-title" id="activityModalTitle">
                                Activity Details
                            </h5>
                            <small>Review the recorded changes and raw properties.</small>
                        </div>
                    </div>

                    <button type="button" class="close activity-modal-close"
                        data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div id="changeHighlight" class="activity-change-highlight"></div>

                    <div class="activity-json-section">
                        <div class="activity-json-heading">
                            <div>
                                <h6 class="mb-0">Full JSON</h6>
                                <small>Complete activity properties</small>
                            </div>

                            <span class="activity-json-label">JSON</span>
                        </div>

                        <pre id="modalProperties" class="activity-json-viewer"></pre>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-sm" id="copyJsonBtn">
                        <i class="fas fa-copy mr-1"></i>
                        Copy JSON
                    </button>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                            id="deleteActivityBtn">
                            <i class="fas fa-trash-alt mr-1"></i>
                            Delete Log
                        </button>
                    </form>

                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>

@stop

@push('js')
    <script src="{{ asset('js/backend/activity_logs/activity_table.js') }}"></script>
    <script src="{{ asset('js/backend/activity_logs/activity_modal.js') }}"></script>
@endpush