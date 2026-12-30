<div class="patient-page-header">
    <div>
        <div class="d-flex align-items-center mb-1">
            <div class="patient-header-icon">
                <i class="fas fa-user-injured"></i>
            </div>

            <div>
                <h1 class="mb-0 font-weight-bold">Patient Details</h1>
                <small class="text-muted">Complete patient medical profile and records</small>
            </div>
        </div>
    </div>

    <div class="patient-header-actions">
        <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-primary patient-action-btn">
            <i class="fas fa-edit mr-1"></i>
            Edit Patient
        </a>

        <a href="{{ route('patients.index') }}" class="btn btn-light border patient-action-btn">
            <i class="fas fa-arrow-left mr-1"></i>
            Back
        </a>
    </div>
</div>
