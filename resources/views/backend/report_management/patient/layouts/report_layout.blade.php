@extends('adminlte::page')

@section('title', $title)

@section('adminlte_css')
    @parent
    {{-- Shared report header --}}
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/header_part/header_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/header_part/header_title.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/header_part/header_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/header_part/header_responsive.css') }}">

    {{-- Shared report filters --}}
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/filter_part/filter_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/filter_part/filter_cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/filter_part/filter_fields.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/filter_part/filter_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/report_management/shared_report/filter_part/filter_responsive.css') }}">
@stop

@section('content')
    <div class="patient-report-page">
        {{-- Shared Report Header --}}
        <div class="patient-report-header">
            <div class="patient-report-header-main">
                <div class="patient-report-header-icon">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="patient-report-heading">
                    <span class="patient-report-eyebrow">PATIENT MANAGEMENT</span>
                    <h1>{{ $title }}</h1>
                    <p>Review, filter, and export patient records for the selected reporting period.</p>
                </div>
            </div>

            <div class="patient-report-header-actions">
                <button type="button"
                    class="report-header-btn report-filter-toggle"
                    data-toggle="collapse"
                    data-target="#filterSection"
                    aria-expanded="false"
                    aria-controls="filterSection">
                    <i class="fas fa-sliders-h"></i>
                    <span>Filters</span>
                </button>

                <a href="#" id="downloadPdfBtn" target="_blank" class="report-header-btn report-pdf-btn">
                    <i class="fas fa-file-pdf"></i>
                    <span>Download PDF</span>
                </a>

                <a href="#" id="downloadExcelBtn" class="report-header-btn report-excel-btn">
                    <i class="fas fa-file-excel"></i>
                    <span>Download Excel</span>
                </a>

                <a href="#" id="downloadSelectedPdf" class="report-header-btn report-selected-pdf-btn d-none">
                    <i class="fas fa-file-pdf"></i>
                    <span>Selected PDF</span>
                </a>

                <a href="#" id="downloadSelectedExcel" class="report-header-btn report-selected-excel-btn d-none">
                    <i class="fas fa-file-excel"></i>
                    <span>Selected Excel</span>
                </a>
            </div>
        </div>

        {{-- Shared Filter Panel --}}
        <div class="collapse patient-report-filter-collapse" id="filterSection">
            <div class="patient-report-filter-panel">
                <div class="patient-report-filter-heading">
                    <div>
                        <span class="patient-report-filter-kicker">REFINE RESULTS</span>
                        <h2><i class="fas fa-filter"></i> Report Filters</h2>
                        <p>Choose the reporting period and patient criteria.</p>
                    </div>
                    <span class="patient-report-filter-badge">
                        <i class="fas fa-search"></i> Advanced Search
                    </span>
                </div>

                <form id="filterForm">
                    @yield('filters')

                    <div class="patient-report-filter-actions">
                        <span id="dateStatus" class="patient-report-date-status" aria-live="polite"></span>

                        @if (isset($reportType) && $reportType === 'daily')
                            <button type="submit" class="report-apply-btn report-apply-daily">
                                <i class="fas fa-check"></i> Apply Daily Filter
                            </button>
                        @elseif(isset($reportType) && $reportType === 'weekly')
                            <button type="submit" class="report-apply-btn report-apply-weekly">
                                <i class="fas fa-check"></i> Apply Weekly Filter
                            </button>
                        @elseif(isset($reportType) && $reportType === 'monthly')
                            <button type="submit" class="report-apply-btn report-apply-monthly">
                                <i class="fas fa-check"></i> Apply Monthly Filter
                            </button>
                        @elseif(isset($reportType) && $reportType === 'yearly')
                            <button type="submit" class="report-apply-btn report-apply-yearly">
                                <i class="fas fa-check"></i> Apply Yearly Filter
                            </button>
                        @else
                            <button type="submit" class="report-apply-btn">
                                <i class="fas fa-check"></i> Apply Filter
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Report Table --}}
        <div class="patient-report-table-card">
            <div class="patient-report-table-heading">
                <div>
                    <h2><i class="fas fa-table"></i> Patient Records</h2>
                    <p>Report results based on your selected filters.</p>
                </div>
                <span class="patient-report-table-period">
                    <i class="far fa-calendar-alt"></i>
                    {{ ucfirst($reportType ?? 'report') }} Report
                </span>
            </div>

            <div class="patient-report-table-body table-responsive">
                <table class="table table-striped table-hover text-nowrap w-100" id="reportTable">
                    <thead>
                        @yield('table_header')
                    </thead>
                </table>
            </div>
        </div>

        <div class="patient-report-bottom-space"></div>

        @include('backend.report_management.patient.partials.confirm_pdf_modal')

        @if (($reportType ?? null) === 'weekly')
            <div class="modal fade" id="filterWarningModal" tabindex="-1" role="dialog"
                aria-labelledby="filterWarningTitle" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-warning text-dark">
                            <h5 class="modal-title" id="filterWarningTitle">Filter Required</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-center py-4">
                            If you select a <strong>Week Filter</strong>, you must also choose
                            <strong>Gender</strong> or <strong>Referred</strong>.
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@stop

@section('js')
    @php
        $confirmPdf = session()->has('confirm_pdf') && session()->get('confirm_pdf') === true;
        $pdfParams = [];
        if ($confirmPdf) {
            $pdfParams = session()->only([
                'totalRecords', 'perPage', 'gender', 'is_referred', 'year', 'month',
                'week_filter', 'day_filter', 'location_type', 'location_value',
                'from_date', 'to_date',
            ]);
            session()->forget('confirm_pdf');
        }
    @endphp

    <script>
        window.patientReportConfig = {
            ajaxRoute: @json($ajaxRoute ?? url()->current()),
            pdfRoute: @json($pdfRoute),
            excelRoute: @json($excelRoute),
            columns: {!! $columns !!},
            reportType: @json($reportType ?? 'report')
        };

        window.patientReportConfirm = {
            enabled: @json($confirmPdf),
            pdfRoute: @json($pdfRoute),
            params: @json($pdfParams)
        };
    </script>

    <script src="{{ asset('js/custom_backend/report_management/shared_report/report-table.js') }}"></script>
    <script src="{{ asset('js/custom_backend/report_management/shared_report/report-export.js') }}"></script>
    <script src="{{ asset('js/custom_backend/report_management/shared_report/report-date-status.js') }}"></script>
    @stack('js')
@stop
