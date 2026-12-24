@extends('adminlte::page')

@section('title', 'Patient Emergency History')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/index_page/index_filters.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/patient_emergency/index_page/index_resp.css') }}">

    {{-- Existing reason modal styling --}}
    <link rel="stylesheet" href="{{ asset('css/backend/patient_page/patient_emergency/patient_filter_button.css') }}">
@stop

@section('content')
    <div class="emergency-page">

        {{-- Page Header --}}
        <div class="emergency-page-header">
            <div class="emergency-page-header-content">
                <h1 class="emergency-page-title">
                    <i class="fas fa-ambulance"></i>
                    Patient Emergency History
                </h1>

                <p class="emergency-page-subtitle">
                    Manage and review patient emergency records and medical history.
                </p>
            </div>

            <div class="emergency-header-actions">
                <a href="{{ route('patient_emergencies.create') }}"
                    class="emergency-add-btn">
                    <i class="fas fa-plus"></i>
                    Add Emergency History
                </a>
            </div>
        </div>

        {{-- Emergency History Card --}}
        <div class="card emergency-main-card">

            <div class="card-header">
                <div class="emergency-card-heading">

                    <h5 class="emergency-card-title">
                        <i class="fas fa-notes-medical"></i>
                        Emergency History List
                    </h5>

                    <button type="button"
                        class="emergency-filter-btn"
                        id="emergencyFilterButton">

                        <i class="fas fa-filter"></i>
                        Filter Records
                    </button>

                </div>
            </div>

            {{-- Full Reason Modal --}}
            @include('backend.patient_management.modals.emegency_patient.index_page.full_reason_modal')

            {{-- Filter Panel --}}
            <div class="card-body emergency-filter-panel border-bottom d-none"
                id="emergencyFilterPanel">

                <div class="row align-items-end">

                    <div class="col-lg-4 col-md-6">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-search text-primary"></i>
                                Patient Search
                            </label>

                            <input type="text"
                                id="emergencySearch"
                                class="form-control"
                                placeholder="Patient code or patient name">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-exclamation-circle text-danger"></i>
                                Emergency Status
                            </label>

                            <select id="emergencyStatus" class="form-control">
                                <option value="">All Status</option>
                                <option value="emergency">Emergency</option>
                                <option value="normal">Normal</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-5 col-md-12">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-calendar-alt text-info"></i>
                                Emergency Date
                            </label>

                            <select id="emergencyDateFilter" class="form-control">
                                <option value="">All Dates</option>
                                <option value="today">Today</option>
                                <option value="yesterday">Yesterday</option>
                                <option value="this_week">This Week</option>
                                <option value="last_week">Last Week</option>
                                <option value="last_2_weeks">Last 2 Weeks</option>
                                <option value="this_month">This Month</option>
                                <option value="custom">Custom Date</option>
                            </select>
                        </div>
                    </div>

                </div>

                {{-- Custom Date Range --}}
                <div class="row d-none emergency-custom-date"
                    id="emergencyCustomDate">

                    <div class="col-lg-6 col-md-6">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-calendar-day text-success"></i>
                                From Date
                            </label>

                            <input type="date"
                                id="emergencyDateFrom"
                                class="form-control">
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-6">
                        <div class="form-group">
                            <label>
                                <i class="fas fa-calendar-check text-danger"></i>
                                To Date
                            </label>

                            <input type="date"
                                id="emergencyDateTo"
                                class="form-control">
                        </div>
                    </div>

                </div>
            </div>

            {{-- Table Section --}}
            <div class="card-body emergency-table-container">

                {{-- Loading Indicator --}}
                <div id="emergencyFilterLoading"
                    class="emergency-filter-loading d-none">

                    <i class="fas fa-spinner fa-spin fa-lg"></i>

                    <div class="mt-2">
                        Loading emergency history...
                    </div>
                </div>

                <div class="emergency-table-wrapper">

                    <table class="table emergency-table"
                        id="dataTables">

                        <thead>
                            <tr>
                                <th class="text-center emergency-table-index">
                                    SL
                                </th>

                                <th class="text-center">
                                    Patient Photo
                                </th>

                                <th>
                                    Patient Code
                                </th>

                                <th>
                                    Patient Name
                                </th>

                                <th class="text-center">
                                    Emergency Status
                                </th>

                                <th>
                                    Reason
                                </th>

                                <th class="text-center">
                                    Emergency Date
                                </th>

                                <th class="text-center">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody id="emergencyTableBody">

                            @forelse($patientEmergencies as $emergency)
                                <tr>

                                    {{-- Serial --}}
                                    <td class="text-center emergency-table-index">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Patient Photo --}}
                                    <td class="text-center">
                                        @php
                                            $photo = $emergency->patient?->patient_image
                                                ? asset('uploads/images/patients/' . $emergency->patient->patient_image)
                                                : asset('uploads/images/default.jpg');
                                        @endphp

                                        <img src="{{ $photo }}"
                                            alt="Patient Photo"
                                            class="emergency-patient-photo">
                                    </td>

                                    {{-- Patient Code --}}
                                    <td>
                                        <span class="emergency-patient-code">
                                            {{ $emergency->patient?->patient_code ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Patient Name --}}
                                    <td>
                                        <span class="emergency-patient-name">
                                            {{ $emergency->patient?->patient_name ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Emergency Status --}}
                                    <td class="text-center">
                                        @if ($emergency->is_emergency)
                                            <span class="emergency-status emergency-status-danger">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                Emergency
                                            </span>
                                        @else
                                            <span class="emergency-status emergency-status-normal">
                                                <i class="fas fa-check-circle"></i>
                                                Normal
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Reason --}}
                                    <td>
                                        @php
                                            $reason = $emergency->reason ?: '-';
                                            $words = preg_split('/\s+/', strip_tags($reason));
                                            $shortReason = count($words) > 10
                                                ? implode(' ', array_slice($words, 0, 10))
                                                : $reason;
                                        @endphp

                                        <div class="emergency-reason">
                                            @if (count($words) > 10)
                                                <span>{{ $shortReason }}</span>

                                                <button type="button"
                                                    class="emergency-reason-btn patient-full-reason-btn"
                                                    data-reason="{{ $reason }}">
                                                    Read More
                                                </button>
                                            @else
                                                {{ $reason }}
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Emergency Date --}}
                                    <td class="text-center">
                                        <span class="emergency-date">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            {{ optional($emergency->emergency_date)->format('d M Y h:i A') ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="emergency-action-group">

                                            <a href="{{ route('patient_emergencies.show', $emergency->id) }}"
                                                class="emergency-action-btn emergency-action-show">
                                                <i class="fas fa-eye"></i>
                                                Show
                                            </a>

                                            <a href="{{ route('patient_emergencies.edit', $emergency->id) }}"
                                                class="emergency-action-btn emergency-action-edit">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('patient_emergencies.destroy', $emergency->id) }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this emergency history?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="emergency-action-btn emergency-action-delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="emergency-empty-state">
                                        <i class="fas fa-folder-open"></i>

                                        <strong>No Emergency History Found</strong>

                                        <span>
                                            There are currently no emergency records available.
                                        </span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="py-4"></div>
    </div>
@stop

@section('js')
    <script>
        window.patientEmergencyRoutes = {
            show: "{{ route('patient_emergencies.show', '__ID__') }}",
            edit: "{{ route('patient_emergencies.edit', '__ID__') }}",
            destroy: "{{ route('patient_emergencies.destroy', '__ID__') }}",
            csrf: "{{ csrf_token() }}"
        };
    </script>
    <script src="{{ asset('js/backend/patient_management/emergency_patient/index_page/emergency_filter.js') }}"></script>
    <script src="{{ asset('js/backend/patient_management/emergency_patient/index_page/emergency_full_reason_modal.js') }}">
    </script>
@endsection
