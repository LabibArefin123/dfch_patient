@extends('backend.report_management.patient.layouts.report_layout')

@php
    $title = 'Yearly Patient Report';
    $ajaxRoute = route('report.yearly');
    $pdfRoute = route('report.yearly.pdf');
    $excelRoute = route('report.yearly.excel');
    $reportType = 'yearly';
    $columns = json_encode([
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
            <section class="report-filter-card report-period-card report-yearly-theme">
                <div class="report-filter-card-header">
                    <div class="report-filter-card-title">
                        <span class="report-filter-card-icon"><i class="fas fa-calendar"></i></span>
                        <div>
                            <h3>Yearly Date Filter</h3>
                            <p>Select a year to review patient records.</p>
                        </div>
                    </div>
                    <span class="report-filter-card-tag">Report Period</span>
                </div>
                <div class="report-filter-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label for="report_year"><i class="far fa-calendar"></i> Year</label>
                            <select name="year" id="report_year" class="form-control report-filter-control">
                                <option value="">All Years</option>
                                @for ($y = now()->year; $y >= 2015; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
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
                            <p>Refine yearly records by patient information.</p>
                        </div>
                    </div>
                    <span class="report-filter-card-tag">Advanced Search</span>
                </div>
                <div class="report-filter-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label><i class="fas fa-venus-mars"></i> Gender</label>
                            <select name="gender" class="form-control report-filter-control">
                                <option value="">All</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label><i class="fas fa-thumbs-up"></i> Recommended</label>
                            <select name="is_referred" class="form-control report-filter-control">
                                <option value="">All</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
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
