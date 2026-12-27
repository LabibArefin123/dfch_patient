<div class="row cancer-summary-row">
    <div class="col-md-6 col-xl-3">
        <div class="cancer-summary-card">
            <div class="cancer-summary-icon reports">
                <i class="fas fa-file-medical-alt"></i>
            </div>
            <div>
                <span>Total Reports</span>
                <h3>{{ number_format($totalReports) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="cancer-summary-card">
            <div class="cancer-summary-icon patients">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <span>Patients With Reports</span>
                <h3>{{ number_format($patientsWithReports) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="cancer-summary-card">
            <div class="cancer-summary-icon images">
                <i class="fas fa-x-ray"></i>
            </div>
            <div>
                <span>Report Management</span>
                <h3>Active</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="cancer-summary-card">
            <div class="cancer-summary-icon sync">
                <i class="fas fa-sync-alt"></i>
            </div>
            <div>
                <span>Patient Sync</span>
                <h3>Available</h3>
            </div>
        </div>
    </div>

</div>
