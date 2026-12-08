<div class="modal fade df-metrics-modal" id="dashboardMetricsModal" tabindex="-1" role="dialog" aria-labelledby="dashboardMetricsTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div><span class="df-eyebrow">COMPLETE SNAPSHOT</span><h5 class="modal-title" id="dashboardMetricsTitle">All dashboard metrics</h5><p>Detailed patient and clinical record counts.</p></div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="df-metric-group">
                    <h6><i class="fas fa-users text-primary"></i> Patient registrations</h6>
                    <div class="df-metric-grid">
                        <a href="{{ route('patients.index') }}"><span>Total patients</span><strong>{{ number_format($totalPatients) }}</strong></a>
                        <a href="{{ route('patients.index', ['date_filter' => 'today']) }}"><span>Today</span><strong>{{ number_format($todayPatients) }}</strong></a>
                        <a href="{{ route('patients.index', ['date_filter' => 'last_7_days']) }}"><span>This week</span><strong>{{ number_format($weeklyPatients) }}</strong></a>
                        <a href="{{ route('patients.index', ['date_filter' => 'this_month']) }}"><span>This month</span><strong>{{ number_format($monthlyPatients) }}</strong></a>
                    </div>
                </div>
                <div class="df-metric-group">
                    <h6><i class="fas fa-user-md text-violet"></i> Recommended patients</h6>
                    <div class="df-metric-grid">
                        <a href="{{ route('patients.recommend', ['is_referred' => 1]) }}"><span>Total recommended</span><strong>{{ number_format($totalRecommendedPatients) }}</strong></a>
                        <a href="{{ route('patients.recommend', ['is_referred' => 1, 'date_filter' => 'today']) }}"><span>Today</span><strong>{{ number_format($todayRecommendedPatients) }}</strong></a>
                        <a href="{{ route('patients.recommend', ['is_referred' => 1, 'date_filter' => 'this_week']) }}"><span>This week</span><strong>{{ number_format($weeklyRecommendedPatients) }}</strong></a>
                        <a href="{{ route('patients.recommend', ['is_referred' => 1, 'date_filter' => 'this_month']) }}"><span>This month</span><strong>{{ number_format($monthlyRecommendedPatients) }}</strong></a>
                    </div>
                </div>
                <div class="df-metric-group">
                    <h6><i class="fas fa-ambulance text-warning"></i> Emergency history</h6>
                    <div class="df-metric-grid">
                        <a href="{{ route('patient_emergencies.index') }}"><span>Total records</span><strong>{{ number_format($totalEmergencyPatientHistory) }}</strong></a>
                        <a href="{{ route('patient_emergencies.index', ['date_filter' => 'today']) }}"><span>Today</span><strong>{{ number_format($todayEmergencyPatientHistory) }}</strong></a>
                        <a href="{{ route('patient_emergencies.index', ['date_filter' => 'this_week']) }}"><span>This week</span><strong>{{ number_format($weeklyEmergencyPatientHistory) }}</strong></a>
                        <a href="{{ route('patient_emergencies.index', ['date_filter' => 'this_month']) }}"><span>This month</span><strong>{{ number_format($monthlyEmergencyPatientHistory) }}</strong></a>
                    </div>
                </div>
                <div class="df-metric-group">
                    <h6><i class="fas fa-ribbon text-danger"></i> Cancer history</h6>
                    <div class="df-metric-grid">
                        <a href="{{ route('patient-cancer-photos.index') }}"><span>Total records</span><strong>{{ number_format($totalCancerPatientHistory) }}</strong></a>
                        <a href="{{ route('patient-cancer-photos.index', ['date_filter' => 'today']) }}"><span>Today</span><strong>{{ number_format($todayCancerPatientHistory) }}</strong></a>
                        <a href="{{ route('patient-cancer-photos.index', ['date_filter' => 'weekly']) }}"><span>This week</span><strong>{{ number_format($weeklyCancerPatientHistory) }}</strong></a>
                        <a href="{{ route('patient-cancer-photos.index', ['date_filter' => 'this_month']) }}"><span>This month</span><strong>{{ number_format($monthlyCancerPatientHistory) }}</strong></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
