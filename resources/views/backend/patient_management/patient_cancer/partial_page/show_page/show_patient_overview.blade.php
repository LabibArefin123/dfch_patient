@php
    $patient = $patientCancerPhoto->patient;

    $patientDetails = [
        [
            'label' => 'Age',
            'value' => $patient->age ?? null,
            'icon' => 'fas fa-birthday-cake',
            'color' => 'blue',
        ],
        [
            'label' => 'Primary Number',
            'value' => $patient->phone_1 ?? null,
            'icon' => 'fas fa-phone',
            'color' => 'green',
        ],
        [
            'label' => 'Alternative Number',
            'value' => $patient->phone_2 ?? null,
            'icon' => 'fas fa-phone-alt',
            'color' => 'cyan',
        ],
        [
            'label' => "Father's Number",
            'value' => $patient->phone_f_1 ?? null,
            'icon' => 'fas fa-male',
            'color' => 'purple',
        ],
        [
            'label' => "Mother's Number",
            'value' => $patient->phone_m_1 ?? null,
            'icon' => 'fas fa-female',
            'color' => 'purple',
        ],
    ];

    $location = $patient->display_location ?? [];
    $locationFields = $location['fields'] ?? [];
@endphp

<section class="pcs-section">

    <div class="pcs-section-heading">
        <div>
            <span class="pcs-section-eyebrow">PATIENT PROFILE</span>
            <h3>Patient Overview</h3>
            <p>Personal and contact information associated with this report.</p>
        </div>

        <span class="pcs-section-icon">
            <i class="fas fa-user-injured"></i>
        </span>
    </div>

    {{-- Patient Identity --}}
    <div class="pcs-patient-identity">
        <div class="pcs-patient-avatar">
            <i class="fas fa-user"></i>
        </div>

        <div class="pcs-patient-identity-info">
            <span class="pcs-field-label">PATIENT NAME</span>

            <h4>{{ $patient->patient_name ?? 'N/A' }}</h4>

            <div class="pcs-patient-meta">
                <span>
                    <i class="fas fa-id-card"></i>
                    {{ $patient->patient_code ?? 'No patient code' }}
                </span>

                <span>
                    <i class="fas fa-file-medical"></i>
                    Report #{{ $patientCancerPhoto->id }}
                </span>
            </div>
        </div>

        <div class="pcs-cancer-counter">
            <span>Total Cancer</span>
            <strong>{{ $patientCancerPhoto->total_cancer ?? 0 }}</strong>
            <small>Recorded findings</small>
        </div>
    </div>

    {{-- Personal Information --}}
    <div class="pcs-subsection-heading">
        <i class="fas fa-address-card"></i>
        <h5>Personal & Contact Information</h5>
    </div>

    <div class="row">
        @foreach ($patientDetails as $detail)
            <div class="col-xl-4 col-md-6 mb-3">
                <div class="pcs-detail-card">
                    <div class="pcs-detail-icon pcs-icon-{{ $detail['color'] }}">
                        <i class="{{ $detail['icon'] }}"></i>
                    </div>

                    <div class="pcs-detail-content">
                        <span>{{ $detail['label'] }}</span>
                        <strong>
                            {{ filled($detail['value']) ? $detail['value'] : 'Not provided' }}
                        </strong>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Registered Location --}}
    <div class="pcs-location-card">
        <div class="pcs-location-header">
            <div class="pcs-location-title">
                <span class="pcs-location-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </span>

                <div>
                    <h5>Patient Location</h5>
                    <span>
                        {{ $location['type'] ?? 'Registered Address' }}
                    </span>
                </div>
            </div>

            <span class="pcs-location-label">
                <i class="fas fa-map-marker-alt"></i>
                Registered Address
            </span>
        </div>

        @if (count($locationFields))
            <div class="row">
                @foreach ($locationFields as $field)
                    <div class="{{ $field['col'] ?? 'col-md-6' }} mb-3">
                        <div class="pcs-location-field">
                            <span>
                                <i class="{{ $field['icon'] ?? 'fas fa-map-marker-alt' }}"></i>
                                {{ $field['label'] ?? 'Location' }}
                            </span>

                            <strong>
                                {{ filled($field['value'] ?? null) ? $field['value'] : 'Not provided' }}
                            </strong>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="pcs-empty-state">
                <i class="fas fa-map-marker-alt"></i>
                <strong>No Location Information</strong>
                <span>No registered location information is available for this patient.</span>
            </div>
        @endif
    </div>

</section>
