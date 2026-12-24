<div class="modal fade log-details-modal" id="logDetailsModal" tabindex="-1" aria-labelledby="logDetailsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">

            <div class="log-modal-header">
                <div class="log-modal-title">
                    <div class="log-modal-icon">
                        <i class="fas fa-file-code"></i>
                    </div>

                    <div>
                        <h5 id="logDetailsModalLabel">Log Details</h5>
                        <p>Complete application log information</p>
                    </div>
                </div>

                <button type="button" class="log-modal-close" data-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="modal-body log-modal-body">

                <div class="log-modal-meta">
                    <div>
                        <span>Log Level</span>
                        <strong id="modalLogLevel">--</strong>
                    </div>

                    <div>
                        <span>Timestamp</span>
                        <strong id="modalLogTimestamp">--</strong>
                    </div>
                </div>

                <div class="log-detail-block">
                    <div class="log-detail-heading">
                        <span>Log Message</span>
                        <button type="button" class="log-copy-btn" data-copy-target="modalLogMessage">
                            <i class="far fa-copy"></i> Copy
                        </button>
                    </div>

                    <pre id="modalLogMessage">--</pre>
                </div>

                <div class="log-detail-block">
                    <div class="log-detail-heading">
                        <span>Exception / Context / Stack Trace</span>
                        <button type="button" class="log-copy-btn" data-copy-target="modalLogException">
                            <i class="far fa-copy"></i> Copy
                        </button>
                    </div>

                    <pre id="modalLogException">No additional details available.</pre>
                </div>

            </div>

            <div class="log-modal-footer">
                <span>
                    <i class="fas fa-shield-alt"></i>
                    Administrative Log Viewer
                </span>

                <button type="button" class="log-modal-done" data-dismiss="modal">
                    Close Details
                </button>
            </div>

        </div>
    </div>
</div>
