<div class="cancer-page-header">

    <div class="cancer-heading-left">

        <div class="cancer-heading-icon">
            <i class="fas fa-heartbeat"></i>
        </div>

        <div>
            <h1>Patient Cancer Reports</h1>
            <p>
                Manage cancer history, X-ray images and patient records
            </p>
        </div>

    </div>

    <div class="cancer-heading-actions">

        <button type="button" id="syncCancerPatientsBtn" class="cancer-sync-btn">
            <i class="fas fa-sync-alt"></i>
            <span>Sync Patients</span>
        </button>

        <a href="{{ route('patient-cancer-photos.create') }}" class="cancer-add-btn">
            <i class="fas fa-plus"></i>
            <span>New Cancer Report</span>
        </a>

    </div>

</div>
