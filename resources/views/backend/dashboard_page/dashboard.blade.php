@extends('adminlte::page')

@section('title', 'DFCH | Dashboard')
@section('plugins.Chartjs', true)

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/dashboard_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/content_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/dashboard_cards.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/dashboard_charts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/dashboard_components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/dashboard_page/dashboard_responsive.css') }}">
@stop

@section('content_header')
    @include('backend.dashboard_page.partials.content_header')
@stop

@section('content')
    <div class="container-fluid df-dashboard" id="dfDashboard">
        @include('backend.dashboard_page.partials.dashboard_header')

        <section class="df-dashboard-summary" aria-label="Patient overview">
            <div class="df-section-heading">
                <div>
                    <span class="df-eyebrow">AT A GLANCE</span>
                    <h2>Hospital overview</h2>
                    <p>Your patient activity and clinical records in one place.</p>
                </div>
                <button type="button" class="btn df-btn-quiet" data-toggle="modal" data-target="#dashboardMetricsModal">
                    <i class="fas fa-sliders-h mr-2"></i>All metrics
                </button>
            </div>

            <div class="row df-summary-grid">
                <div class="col-xl-3 col-sm-6 df-reveal">
                    <a class="df-stat-card df-stat-primary" href="{{ route('patients.index') }}">
                        <span class="df-stat-icon"><i class="fas fa-users"></i></span>
                        <span class="df-stat-label">Total patients</span>
                        <strong class="df-stat-value"
                            data-count="{{ (int) $totalPatients }}">{{ number_format($totalPatients) }}</strong>
                        <span class="df-stat-foot"><i class="fas fa-arrow-up"></i> All registered patients</span>
                        <span class="df-stat-orbit"></span>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 df-reveal">
                    <a class="df-stat-card df-stat-violet" href="{{ route('patients.recommend', ['is_referred' => 1]) }}">
                        <span class="df-stat-icon"><i class="fas fa-user-md"></i></span>
                        <span class="df-stat-label">Recommended patients</span>
                        <strong class="df-stat-value"
                            data-count="{{ (int) $totalRecommendedPatients }}">{{ number_format($totalRecommendedPatients) }}</strong>
                        <span class="df-stat-foot"><i class="fas fa-stethoscope"></i> Referral records</span>
                        <span class="df-stat-orbit"></span>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 df-reveal">
                    <a class="df-stat-card df-stat-orange" href="{{ route('patient_emergencies.index') }}">
                        <span class="df-stat-icon"><i class="fas fa-ambulance"></i></span>
                        <span class="df-stat-label">Emergency history</span>
                        <strong class="df-stat-value"
                            data-count="{{ (int) $totalEmergencyPatientHistory }}">{{ number_format($totalEmergencyPatientHistory) }}</strong>
                        <span class="df-stat-foot"><i class="fas fa-heartbeat"></i> Recorded cases</span>
                        <span class="df-stat-orbit"></span>
                    </a>
                </div>
                <div class="col-xl-3 col-sm-6 df-reveal">
                    <a class="df-stat-card df-stat-rose" href="{{ route('patient-cancer-photos.index') }}">
                        <span class="df-stat-icon"><i class="fas fa-ribbon"></i></span>
                        <span class="df-stat-label">Cancer history</span>
                        <strong class="df-stat-value"
                            data-count="{{ (int) $totalCancerPatientHistory }}">{{ number_format($totalCancerPatientHistory) }}</strong>
                        <span class="df-stat-foot"><i class="fas fa-notes-medical"></i> Patient records</span>
                        <span class="df-stat-orbit"></span>
                    </a>
                </div>
            </div>
        </section>

        <section class="df-dashboard-charts">
            <div class="df-section-heading df-section-heading-chart">
                <div>
                    <span class="df-eyebrow">ANALYTICS</span>
                    <h2>Patient activity</h2>
                    <p>Registration, referral and medical-history trends.</p>
                </div>
                <div class="df-chart-period" role="group" aria-label="Chart period">
                    <button type="button" class="active" data-chart-period="all">All activity</button>
                    <button type="button" data-chart-period="recent">Recent</button>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-7 mb-4 df-reveal">
                    <article class="df-panel df-chart-panel h-100">
                        <div class="df-panel-heading">
                            <div class="df-panel-title">
                                <span class="df-panel-icon df-panel-icon-blue"><i class="fas fa-chart-area"></i></span>
                                <div>
                                    <h3>Registration overview</h3>
                                    <p>Patient registrations by reporting period</p>
                                </div>
                            </div>
                            <span class="df-live-label"><span></span> Live data</span>
                        </div>
                        <div class="df-chart-canvas df-chart-main"><canvas id="patientsPieChart"></canvas></div>
                        <div class="df-chart-legend-note"><span class="df-dot dot-blue"></span> Today <span
                                class="df-dot dot-indigo"></span> This week <span class="df-dot dot-slate"></span> This
                            month</div>
                    </article>
                </div>
                <div class="col-xl-5 mb-4 df-reveal">
                    <article class="df-panel df-chart-panel h-100">
                        <div class="df-panel-heading">
                            <div class="df-panel-title">
                                <span class="df-panel-icon df-panel-icon-violet"><i class="fas fa-user-check"></i></span>
                                <div>
                                    <h3>Referral activity</h3>
                                    <p>Recommended patient registrations</p>
                                </div>
                            </div>
                        </div>
                        <div class="df-chart-canvas"><canvas id="recommendedBarChart"></canvas></div>
                        <div class="df-mini-stats">
                            <div><span>Today</span><strong>{{ number_format($todayRecommendedPatients) }}</strong></div>
                            <div><span>This month</span><strong>{{ number_format($monthlyRecommendedPatients) }}</strong>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <div class="df-section-heading df-subsection-heading">
                <div><span class="df-eyebrow">CLINICAL RECORDS</span>
                    <h2>Medical history insights</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-4 df-reveal">
                    <article class="df-panel df-chart-panel h-100">
                        <div class="df-panel-heading">
                            <div class="df-panel-title">
                                <span class="df-panel-icon df-panel-icon-orange"><i
                                        class="fas fa-briefcase-medical"></i></span>
                                <div>
                                    <h3>Emergency history</h3>
                                    <p>Emergency patient records by period</p>
                                </div>
                            </div>
                            <a href="{{ route('patient_emergencies.index') }}" class="df-panel-link">View records <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="df-chart-canvas"><canvas id="emergencyHistoryChart"></canvas></div>
                    </article>
                </div>
                <div class="col-lg-6 mb-4 df-reveal">
                    <article class="df-panel df-chart-panel h-100">
                        <div class="df-panel-heading">
                            <div class="df-panel-title">
                                <span class="df-panel-icon df-panel-icon-rose"><i class="fas fa-ribbon"></i></span>
                                <div>
                                    <h3>Cancer history</h3>
                                    <p>Cancer patient records by period</p>
                                </div>
                            </div>
                            <a href="{{ route('patient-cancer-photos.index') }}" class="df-panel-link">View records <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="df-chart-canvas"><canvas id="cancerHistoryChart"></canvas></div>
                    </article>
                </div>
            </div>
        </section>

        @include('backend.dashboard_page.partials.metrics_modal')
    </div>
@stop

@section('js')
    <script>
        window.dashboardData = {
            todayPatients: {{ (int) $todayPatients }},
            weeklyPatients: {{ (int) $weeklyPatients }},
            monthlyPatients: {{ (int) $monthlyPatients }},

            todayRecommendedPatients: {{ (int) $todayRecommendedPatients }},
            weeklyRecommendedPatients: {{ (int) $weeklyRecommendedPatients }},
            monthlyRecommendedPatients: {{ (int) $monthlyRecommendedPatients }},

            todayEmergencyPatientHistory: {{ (int) $todayEmergencyPatientHistory }},
            weeklyEmergencyPatientHistory: {{ (int) $weeklyEmergencyPatientHistory }},
            monthlyEmergencyPatientHistory: {{ (int) $monthlyEmergencyPatientHistory }},

            todayCancerPatientHistory: {{ (int) $todayCancerPatientHistory }},
            weeklyCancerPatientHistory: {{ (int) $weeklyCancerPatientHistory }},
            monthlyCancerPatientHistory: {{ (int) $monthlyCancerPatientHistory }}
        };
    </script>

    <script src="{{ asset('js/backend/dashboard_page/dashboard_charts.js') }}"></script>
    <script src="{{ asset('js/backend/dashboard_page/dashboard_animations.js') }}"></script>
    <script src="{{ asset('js/backend/dashboard_page/dashboard_interactions.js') }}"></script>
    <script src="{{ asset('js/backend/dashboard_page/dashboard_filters.js') }}"></script>
    <script src="{{ asset('js/backend/dashboard_page/dashboard.js') }}"></script>
@stop
