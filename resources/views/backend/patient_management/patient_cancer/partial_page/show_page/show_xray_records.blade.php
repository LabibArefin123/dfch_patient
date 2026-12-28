@php
    $photos = $patientCancerPhoto->xray_photo;

    if (is_string($photos)) {
        $photos = json_decode($photos, true);
    }

    $photos = is_array($photos) ? $photos : [];

    $descriptions = $patientCancerPhoto->xray_description;

    if (is_string($descriptions)) {
        $decodedDescriptions = json_decode($descriptions, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            $descriptions = $decodedDescriptions;
        }
    }

    $descriptions = is_array($descriptions)
        ? array_values($descriptions)
        : (filled($descriptions)
            ? [$descriptions]
            : []);
@endphp

<section class="pcs-section">

    <div class="pcs-section-heading">
        <div>
            <span class="pcs-section-eyebrow">INVESTIGATION RECORDS</span>
            <h3>X-Ray Records</h3>
            <p>Medical images and their associated clinical descriptions.</p>
        </div>

        <span class="pcs-section-icon pcs-icon-xray">
            <i class="fas fa-x-ray"></i>
        </span>
    </div>

    {{-- X-Ray Images --}}
    <div class="pcs-report-card mb-4">

        <div class="pcs-report-card-heading">
            <span class="pcs-report-heading-icon pcs-report-danger">
                <i class="fas fa-images"></i>
            </span>

            <div>
                <h5>X-Ray Images</h5>
                <small>Uploaded images associated with this report</small>
            </div>

            <span class="pcs-count-badge">
                {{ count($photos) }} Images
            </span>
        </div>

        @if (count($photos))
            <div class="pcs-xray-grid">
                @foreach ($photos as $index => $photo)
                    @php
                        $photoUrl = asset($photo);
                    @endphp

                    <div class="pcs-xray-card">
                        <div class="pcs-xray-image-wrapper">
                            <img src="{{ $photoUrl }}" alt="X-Ray Image {{ $index + 1 }}" loading="lazy">

                            <span class="pcs-xray-number">
                                Image {{ $index + 1 }}
                            </span>
                        </div>

                        <div class="pcs-xray-card-footer">
                            <span>X-Ray Record {{ $index + 1 }}</span>

                            <button type="button" data-toggle="modal" data-target="#imageZoomModal"
                                data-image="{{ $photoUrl }}">
                                <i class="fas fa-search-plus"></i>
                                View Full Image
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="pcs-empty-state">
                <i class="fas fa-image"></i>
                <strong>No X-Ray Images</strong>
                <span>No X-ray images have been uploaded for this report.</span>
            </div>
        @endif
    </div>

    {{-- X-Ray Descriptions --}}
    <div class="pcs-report-card">

        <div class="pcs-report-card-heading">
            <span class="pcs-report-heading-icon pcs-report-primary">
                <i class="fas fa-notes-medical"></i>
            </span>

            <div>
                <h5>X-Ray Descriptions</h5>
                <small>Clinical findings and observations</small>
            </div>

            <span class="pcs-count-badge">
                {{ count($descriptions) }} Descriptions
            </span>
        </div>

        @if (count($descriptions))
            <div class="pcs-description-list">
                @foreach ($descriptions as $index => $description)
                    <article class="pcs-description-card">
                        <div class="pcs-description-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </div>

                        <div class="pcs-description-content">
                            <span class="pcs-description-label">
                                Clinical Description {{ $index + 1 }}
                            </span>

                            <div class="pcs-description-text">
                                {{ $description }}
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="pcs-empty-state">
                <i class="fas fa-file-medical"></i>
                <strong>No X-Ray Descriptions</strong>
                <span>No clinical descriptions have been added to this report.</span>
            </div>
        @endif
    </div>

</section>
