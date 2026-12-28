
@php
    $remarks = $patientCancerPhoto->cancer_remarks;

    if (is_string($remarks)) {
        $decodedRemarks = json_decode($remarks, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            $remarks = $decodedRemarks;
        }
    }

    $remarks = is_array($remarks)
        ? $remarks
        : (filled($remarks) ? [$remarks] : []);

    $remarks = array_filter($remarks, fn ($item) => filled($item));
@endphp

<section class="pcs-section">

    <div class="pcs-section-heading">
        <div>
            <span class="pcs-section-eyebrow">REPORT SUMMARY</span>
            <h3>Report Information</h3>
            <p>Remarks and report tracking information.</p>
        </div>

        <span class="pcs-section-icon pcs-icon-report">
            <i class="fas fa-clipboard-list"></i>
        </span>
    </div>

    <div class="row">

        {{-- Remarks --}}
        <div class="col-lg-8 mb-3">
            <div class="pcs-report-card h-100">
                <div class="pcs-report-card-heading">
                    <span class="pcs-report-heading-icon">
                        <i class="fas fa-sticky-note"></i>
                    </span>

                    <div>
                        <h5>Clinical Remarks</h5>
                        <small>Additional notes associated with this report</small>
                    </div>
                </div>

                @if (count($remarks))
                    <div class="pcs-remarks-list">
                        @foreach ($remarks as $remark)
                            <div class="pcs-remark-item">
                                <i class="fas fa-comment-medical"></i>
                                <p>{{ $remark }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="pcs-empty-state">
                        <i class="fas fa-comment-slash"></i>
                        <strong>No remarks available</strong>
                        <span>No remarks have been added to this report.</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Report metadata --}}
        <div class="col-lg-4 mb-3">
            <div class="pcs-report-card h-100">
                <div class="pcs-report-card-heading">
                    <span class="pcs-report-heading-icon pcs-report-secondary">
                        <i class="fas fa-info-circle"></i>
                    </span>

                    <div>
                        <h5>Record Details</h5>
                        <small>Report identification</small>
                    </div>
                </div>

                <div class="pcs-metadata-list">
                    <div class="pcs-metadata-item">
                        <span>Report ID</span>
                        <strong>#{{ $patientCancerPhoto->id }}</strong>
                    </div>

                    <div class="pcs-metadata-item">
                        <span>Report Date</span>
                        <strong>
                            {{ optional($patientCancerPhoto->cancer_date)->format('d M Y') ?? 'N/A' }}
                        </strong>
                    </div>

                    <div class="pcs-metadata-item">
                        <span>Created At</span>
                        <strong>
                            {{ optional($patientCancerPhoto->created_at)->format('d M Y, h:i A') ?? 'N/A' }}
                        </strong>
                    </div>

                    <div class="pcs-metadata-item">
                        <span>Last Updated</span>
                        <strong>
                            {{ optional($patientCancerPhoto->updated_at)->format('d M Y, h:i A') ?? 'N/A' }}
                        </strong>
                    </div>

                    <div class="pcs-metadata-item">
                        <span>Patient Code</span>
                        <strong>{{ $patientCancerPhoto->patient->patient_code ?? 'N/A' }}</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
