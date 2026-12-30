
<div class="modal fade premium-call-modal"
     id="callConfirmModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="callConfirmModalTitle"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered premium-call-dialog" role="document">
        <div class="modal-content premium-call-content">

            {{-- Header --}}
            <div class="premium-call-header">

                <div class="premium-call-header-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>

                <div class="premium-call-header-text">
                    <h5 id="callConfirmModalTitle">Confirm Contact</h5>
                    <p>Review patient details before contacting</p>
                </div>

                <button type="button"
                        class="premium-call-close"
                        data-call-dismiss
                        aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>

            </div>

            {{-- Body --}}
            <div class="premium-call-body">

                <div class="premium-patient-card">

                    <div class="premium-patient-avatar">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="premium-patient-details">
                        <span class="premium-patient-label">PATIENT INFORMATION</span>

                        <h5 id="callPatientName">Patient</h5>

                        <div class="premium-patient-meta">
                            <span>
                                <i class="fas fa-id-card"></i>
                                <span id="callPatientCode">N/A</span>
                            </span>

                            <span>
                                <i class="fas fa-birthday-cake"></i>
                                <span id="callPatientAge">N/A</span>
                            </span>
                        </div>
                    </div>

                    <div class="premium-patient-status">
                        <i class="fas fa-check-circle"></i>
                    </div>

                </div>

                <div class="premium-phone-section">

                    <label>
                        <i class="fas fa-phone-alt"></i>
                        Selected Contact Number
                    </label>

                    <div class="premium-phone-display">
                        <div class="premium-phone-icon">
                            <i class="fas fa-phone"></i>
                        </div>

                        <h4 id="selectedPhone">N/A</h4>

                        <span class="premium-phone-status">
                            <i class="fas fa-check-circle"></i>
                            Selected
                        </span>
                    </div>

                </div>

                <div class="premium-call-notice">
                    <i class="fas fa-info-circle"></i>
                    <span>
                        You are about to contact this patient's selected number through WhatsApp.
                    </span>
                </div>

            </div>

            {{-- Footer --}}
            <div class="premium-call-footer">

                <button type="button"
                        class="premium-call-cancel"
                        data-call-dismiss>
                    <i class="fas fa-times"></i>
                    Cancel
                </button>

                <a href="#"
                   target="_blank"
                   rel="noopener noreferrer"
                   id="confirmWhatsapp"
                   class="premium-call-confirm">
                    <i class="fab fa-whatsapp"></i>
                    Continue to WhatsApp
                    <i class="fas fa-arrow-right"></i>
                </a>

            </div>

        </div>
    </div>
</div>
