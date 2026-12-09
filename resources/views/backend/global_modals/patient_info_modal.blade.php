<div class="modal fade" id="patient_info" tabindex="-1" aria-labelledby="patientInfoModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable patient-info-dialog">
        <div class="modal-content patient-info-content">

            {{-- Header --}}
            <div class="patient-info-header">
                <div class="patient-info-header-icon">
                    <i class="fas fa-user-injured"></i>
                </div>

                <div class="patient-info-header-text">
                    <span>PATIENT MANAGEMENT</span>
                    <h5 id="patientInfoModalLabel">Patient Information</h5>
                    <p>Complete patient profile and medical records</p>
                </div>

                <button type="button" class="patient-info-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            {{-- Loading --}}
            <div class="patient-info-loading active" id="patientInfoLoading">
                <div class="patient-info-loader"></div>
                <span>Loading patient information...</span>
            </div>

            {{-- Error --}}
            <div class="patient-info-error" id="patientInfoError">
                <i class="fas fa-exclamation-circle"></i>
                <h6>Unable to Load Patient</h6>
                <p id="patientInfoErrorMessage">
                    Please try again.
                </p>

                <button type="button" id="patientInfoRetry">
                    <i class="fas fa-redo-alt mr-1"></i>
                    Try Again
                </button>
            </div>

            {{-- Dynamic Patient Information --}}
            <div class="patient-info-body" id="patientInfoBody"></div>

            {{-- Footer --}}
            <div class="patient-info-footer">
                <span>
                    <i class="fas fa-shield-alt"></i>
                    Patient information is confidential.
                </span>

                <button type="button" data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
