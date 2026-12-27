@extends('backend.report_management.patient.layouts.report_layout')

@php
    $title = 'Weekly Patient Report';
    $ajaxRoute = route('report.weekly');
    $pdfRoute = route('report.weekly.pdf');
    $excelRoute = route('report.weekly.excel');
    $reportType = 'weekly';
    $columns = json_encode([
        ['data' => 'select', 'orderable' => false, 'searchable' => false],
        ['data' => 'DT_RowIndex', 'orderable' => false, 'searchable' => false],
        ['data' => 'patient_code'],
        ['data' => 'patient_name'],
        ['data' => 'age'],
        ['data' => 'gender'],
        ['data' => 'phone_1'],
        ['data' => 'phone_2'],
        ['data' => 'phone_f_1'],
        ['data' => 'phone_m_1'],
        ['data' => 'location'],
        ['data' => 'is_referred'],
        ['data' => 'is_emergency'],
        ['data' => 'is_treatment'],
        ['data' => 'is_investigated'],
        ['data' => 'date_of_patient_added'],
        ['data' => 'action', 'orderable' => false, 'searchable' => false],
    ]);
@endphp

@section('filters')
    <div class="row patient-report-filter-grid">
        <div class="col-12 mb-3">
            <section class="report-filter-card report-period-card report-weekly-theme">
                <div class="report-filter-card-header">
                    <div class="report-filter-card-title">
                        <span class="report-filter-card-icon"><i class="fas fa-calendar-week"></i></span>
                        <div>
                            <h3>Weekly Date Filter</h3>
                            <p>Choose a predefined week or a custom date range.</p>
                        </div>
                    </div>
                    <span class="report-filter-card-tag">Report Period</span>
                </div>

                <div class="report-filter-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label for="week_filter"><i class="fas fa-filter"></i> Week Range</label>
                            <select name="week_filter" id="week_filter" class="form-control report-filter-control">
                                <option value="current_week" selected>Current Week</option>
                                <option value="past_week">Previous Week</option>
                                <option value="past_2_weeks">Last 2 Weeks</option>
                                <option value="past_3_weeks">Last 3 Weeks</option>
                                <option value="past_4_weeks">Last 4 Weeks</option>
                                <option value="custom">Custom Date Range</option>
                            </select>
                        </div>

                        <div id="custom_date_range" class="col-lg-8 d-none">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="from_date"><i class="far fa-calendar-alt"></i> From Date</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control report-filter-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="to_date"><i class="far fa-calendar-check"></i> To Date</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control report-filter-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="report-filter-card report-patient-card">
                <div class="report-filter-card-header">
                    <div class="report-filter-card-title">
                        <span class="report-filter-card-icon"><i class="fas fa-user-injured"></i></span>
                        <div>
                            <h3>Patient Filters</h3>
                            <p>Filter weekly records by patient information.</p>
                        </div>
                    </div>
                    <span class="report-filter-card-tag">Advanced Search</span>
                </div>

                <div class="report-filter-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label><i class="fas fa-venus-mars"></i> Gender</label>
                            <select name="gender" class="form-control report-filter-control">
                                <option value="">All Patients</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label><i class="fas fa-thumbs-up"></i> Referred</label>
                            <select name="is_referred" class="form-control report-filter-control">
                                <option value="">All</option>
                                <option value="1">Referred</option>
                                <option value="0">Not Referred</option>
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label><i class="fas fa-ambulance"></i> Emergency</label>
                            <select name="is_emergency" class="form-control report-filter-control">
                                <option value="">All</option>
                                <option value="1">Emergency</option>
                                <option value="0">Normal</option>
                            </select>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <label><i class="fas fa-procedures"></i> Treatment Status</label>
                            <select name="is_treatment" class="form-control report-filter-control">
                                <option value="">All</option>
                                <option value="1">Under Treatment</option>
                                <option value="0">Not Under Treatment</option>
                            </select>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <label><i class="fas fa-microscope"></i> Investigation Status</label>
                            <select name="is_investigated" class="form-control report-filter-control">
                                <option value="">All</option>
                                <option value="1">Investigated</option>
                                <option value="0">Not Investigated</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@section('table_header')
    <tr>
        <th><input type="checkbox" id="selectAll"></th>
        <th>#</th>
        <th>Patient Code</th>
        <th>Name</th>
        <th>Age</th>
        <th>Gender</th>
        <th>Phone</th>
        <th>Alt Phone</th>
        <th>Father</th>
        <th>Mother</th>
        <th>Location</th>
        <th>Referred Patient</th>
        <th>Emergency Patient</th>
        <th>Is Treatment?</th>
        <th>Is Investigated?</th>
        <th>Date Added</th>
        <th>Action</th>
    </tr>
@endsection

@push('js')
    <script>
        window.reportConfig = {
            pdfRoute: @json($pdfRoute),
            excelRoute: @json($excelRoute)
        };
    </script>
    <script src="{{ asset('js/custom_backend/report_management/weekly-report/weekly-selection.js') }}"></script>
    <script src="{{ asset('js/custom_backend/report_management/weekly-report/weekly-export.js') }}"></script>
    <script src="{{ asset('js/custom_backend/report_management/weekly-report/weekly-report.js') }}"></script>
@endpush
