@php
    $patient = $patientCancerPhoto->patient;

    $referralDocuments = $patient->documents->where('document_type', 'recommendation');

    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg', 'jfif'];
@endphp

<section class="pcs-section">

    <div class="pcs-section-heading">
        <div>
            <span class="pcs-section-eyebrow">MEDICAL INFORMATION</span>
            <h3>Clinical Status</h3>
            <p>Referral, treatment and investigation information.</p>
        </div>

        <span class="pcs-section-icon pcs-icon-clinical">
            <i class="fas fa-clipboard-check"></i>
        </span>
    </div>

    <div class="pcs-clinical-grid">

        {{-- Referral --}}
        <div class="pcs-clinical-card">
            <div class="pcs-clinical-card-header">
                <div class="pcs-clinical-heading">
                    <span class="pcs-clinical-icon pcs-clinical-blue">
                        <i class="fas fa-user-md"></i>
                    </span>

                    <div>
                        <h5>Referral</h5>
                        <small>Referral status and supporting documents</small>
                    </div>
                </div>

                <span class="pcs-status {{ $patient->is_referred ? 'pcs-status-success' : 'pcs-status-muted' }}">
                    <i class="fas {{ $patient->is_referred ? 'fa-check' : 'fa-times' }}"></i>
                    {{ $patient->is_referred ? 'Referred' : 'Not Referred' }}
                </span>
            </div>

            @if ($patient->is_referred)
                <div class="pcs-clinical-content">

                    @if ($patient->referred_doctor_name)
                        <div class="pcs-information-block">
                            <span>Referred Doctor</span>
                            <strong>{{ $patient->referred_doctor_name }}</strong>
                        </div>
                    @endif

                    @if ($patient->referred_note)
                        <div class="pcs-information-block">
                            <span>Referral Note</span>
                            <div class="pcs-rich-content">
                                {!! $patient->referred_note !!}
                            </div>
                        </div>
                    @endif

                    <div class="pcs-document-section">
                        <div class="pcs-document-heading">
                            <i class="fas fa-paperclip"></i>
                            Supporting Documents
                        </div>

                        @if ($referralDocuments->count())
                            <div class="row">
                                @foreach ($referralDocuments as $document)
                                    @php
                                        $documentUrl = asset($document->file_path);
                                        $extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION));
                                        $isImage = in_array($extension, $imageExtensions);
                                    @endphp

                                    <div class="col-lg-4 col-sm-6 mb-3">
                                        <div class="pcs-document-card">
                                            @if ($isImage)
                                                <img src="{{ $documentUrl }}" alt="{{ $document->document_name }}"
                                                    class="pcs-document-image" data-toggle="modal"
                                                    data-target="#imageZoomModal" data-image="{{ $documentUrl }}">

                                                <button type="button" class="pcs-document-action" data-toggle="modal"
                                                    data-target="#imageZoomModal" data-image="{{ $documentUrl }}">
                                                    <i class="fas fa-search-plus"></i>
                                                    View Image
                                                </button>
                                            @else
                                                <div class="pcs-document-file">
                                                    <i class="fas fa-file-alt"></i>
                                                    <span>{{ strtoupper($extension ?: 'FILE') }}</span>
                                                </div>

                                                <a href="{{ $documentUrl }}" target="_blank" rel="noopener noreferrer"
                                                    class="pcs-document-action">
                                                    <i class="fas fa-external-link-alt"></i>
                                                    Open Document
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="pcs-inline-empty">
                                <i class="fas fa-folder-open"></i>
                                No supporting documents available.
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="pcs-clinical-empty">
                    This patient has not been referred.
                </div>
            @endif
        </div>

        {{-- Treatment --}}
        <div class="pcs-clinical-card">
            <div class="pcs-clinical-card-header">
                <div class="pcs-clinical-heading">
                    <span class="pcs-clinical-icon pcs-clinical-orange">
                        <i class="fas fa-procedures"></i>
                    </span>

                    <div>
                        <h5>Treatment</h5>
                        <small>Treatment details and images</small>
                    </div>
                </div>

                <span class="pcs-status {{ $patient->is_treatment ? 'pcs-status-success' : 'pcs-status-muted' }}">
                    <i class="fas {{ $patient->is_treatment ? 'fa-check' : 'fa-times' }}"></i>
                    {{ $patient->is_treatment ? 'Recorded' : 'Not Recorded' }}
                </span>
            </div>

            @if ($patient->is_treatment)
                <div class="pcs-clinical-content">

                    @if (!empty($patient->treatment_type))
                        <div class="pcs-information-block">
                            <span>Treatment Type</span>

                            <div class="pcs-treatment-tags">
                                @foreach ($patient->treatment_type as $type)
                                    <span>{{ $type }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($patient->treatment_information)
                        <div class="pcs-information-block">
                            <span>Treatment Information</span>
                            <div class="pcs-rich-content">
                                {!! $patient->treatment_information !!}
                            </div>
                        </div>
                    @endif

                    <div class="pcs-document-section">
                        <div class="pcs-document-heading">
                            <i class="fas fa-images"></i>
                            Treatment Images
                        </div>

                        @if (!empty($patient->treatment_images))
                            <div class="pcs-clinical-image-grid">
                                @foreach ($patient->treatment_images as $image)
                                    @php $imageUrl = asset($image); @endphp

                                    <button type="button" class="pcs-clinical-image" data-toggle="modal"
                                        data-target="#imageZoomModal" data-image="{{ $imageUrl }}">
                                        <img src="{{ $imageUrl }}" alt="Treatment Image">
                                        <span><i class="fas fa-search-plus"></i> View</span>
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <div class="pcs-inline-empty">
                                No treatment images available.
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="pcs-clinical-empty">
                    No treatment has been recorded.
                </div>
            @endif
        </div>

        {{-- Investigation --}}
        <div class="pcs-clinical-card">
            <div class="pcs-clinical-card-header">
                <div class="pcs-clinical-heading">
                    <span class="pcs-clinical-icon pcs-clinical-green">
                        <i class="fas fa-microscope"></i>
                    </span>

                    <div>
                        <h5>Investigation</h5>
                        <small>Investigation details and images</small>
                    </div>
                </div>

                <span class="pcs-status {{ $patient->is_investigated ? 'pcs-status-success' : 'pcs-status-muted' }}">
                    <i class="fas {{ $patient->is_investigated ? 'fa-check' : 'fa-times' }}"></i>
                    {{ $patient->is_investigated ? 'Recorded' : 'Not Recorded' }}
                </span>
            </div>

            @if ($patient->is_investigated)
                <div class="pcs-clinical-content">

                    @if ($patient->investigation_information)
                        <div class="pcs-information-block">
                            <span>Investigation Information</span>
                            <div class="pcs-rich-content">
                                {!! $patient->investigation_information !!}
                            </div>
                        </div>
                    @endif

                    <div class="pcs-document-section">
                        <div class="pcs-document-heading">
                            <i class="fas fa-images"></i>
                            Investigation Images
                        </div>

                        @if (!empty($patient->investigation_images))
                            <div class="pcs-clinical-image-grid">
                                @foreach ($patient->investigation_images as $image)
                                    @php $imageUrl = asset($image); @endphp

                                    <button type="button" class="pcs-clinical-image" data-toggle="modal"
                                        data-target="#imageZoomModal" data-image="{{ $imageUrl }}">
                                        <img src="{{ $imageUrl }}" alt="Investigation Image">
                                        <span><i class="fas fa-search-plus"></i> View</span>
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <div class="pcs-inline-empty">
                                No investigation images available.
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="pcs-clinical-empty">
                    No investigation has been recorded.
                </div>
            @endif
        </div>

    </div>
</section>
