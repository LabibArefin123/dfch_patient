<div class="pcs-page-header">
    <div class="pcs-header-content">
        <div class="pcs-header-icon">
            <i class="fas fa-file-medical-alt"></i>
        </div>

        <div class="pcs-header-text">
            <span class="pcs-eyebrow">PATIENT MANAGEMENT</span>
            <h1>Patient Cancer Report</h1>
            <p>Review patient details and clinical report information.</p>
        </div>
    </div>

    <div class="pcs-header-actions">
        <a href="{{ route('patient-cancer-photos.edit', $patientCancerPhoto->id) }}" class="pcs-action-btn pcs-edit-btn">
            <i class="fas fa-edit"></i>
            <span>Edit Report</span>
        </a>

        <a href="{{ route('patient-cancer-photos.index') }}" class="pcs-action-btn pcs-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Reports</span>
        </a>
    </div>
</div>
