<div class="row">
    {{-- Patient Selection and Information --}}
    <div class="col-lg-7 col-md-12 mb-3">
        <div class="cancer-section-card">
            <div class="cancer-section-heading">
                <div class="cancer-section-icon patient-icon">
                    <i class="fas fa-user-injured"></i>
                </div>

                <div>
                    <h4>Patient Information</h4>
                    <p>Select and review the associated patient.</p>
                </div>
            </div>

            <div class="cancer-field-group">
                <label for="patientSelect">
                    Patient <span class="required-star">*</span>
                </label>

                <div class="cancer-input-wrapper patient-select-wrapper">
                    <span class="cancer-input-icon">
                        <i class="fas fa-user"></i>
                    </span>

                    <select name="{{ $isEdit ? '' : 'patient_id' }}" id="patientSelect" class="form-control"
                        {{ $isEdit ? 'disabled' : '' }} {{ $isEdit ? '' : 'required' }}>
                        @if ($isEdit)
                            <option value="{{ $patientCancerPhoto->patient->id }}" selected>
                                {{ $patientCancerPhoto->patient->patient_name }}
                                {{ $patientCancerPhoto->patient->patient_code ? ' (' . $patientCancerPhoto->patient->patient_code . ')' : '' }}
                            </option>
                        @else
                            <option value="">Select Patient</option>

                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}" data-name="{{ strtolower($patient->patient_name) }}"
                                    data-code="{{ strtolower($patient->patient_code ?? '') }}"
                                    {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->patient_name }}
                                    {{ $patient->patient_code ? ' (' . $patient->patient_code . ')' : '' }}
                                </option>
                            @endforeach
                        @endif
                    </select>

                    @if ($isEdit)
                        <input type="hidden" name="patient_id" value="{{ $patientCancerPhoto->patient->id }}">
                    @endif
                </div>

                <small class="cancer-field-hint">
                    <i class="fas fa-info-circle"></i>
                    {{ $isEdit ? 'The associated patient cannot be changed.' : 'Search by patient name or patient code.' }}
                </small>
            </div>

            {{-- Patient Information AJAX --}}
            <div id="patientInfoCard" class="cancer-patient-information-card">

                <div class="card-header">
                    <strong>Patient Information</strong>
                </div>

                <div class="card-body">
                    <div id="patientInformation">

                        <div class="patient-empty-state">
                            <div class="patient-empty-state-icon">
                                <i class="fas fa-user-injured"></i>
                            </div>

                            <h5>
                                {{ $isEdit ? 'Patient Information' : 'Select a Patient' }}
                            </h5>

                            <p>
                                {{ $isEdit ? 'Patient information will be loaded here.' : 'Search and select a patient to view details.' }}
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- Cancer Count and Date --}}
    <div class="col-lg-5 col-md-12 mb-3">
        <div class="cancer-section-card">
            <div class="cancer-section-heading">
                <div class="cancer-section-icon total-icon">
                    <i class="fas fa-notes-medical"></i>
                </div>

                <div>
                    <h4>Cancer Details</h4>
                    <p>Enter the cancer count and report date.</p>
                </div>
            </div>

            {{-- Total Cancer --}}
            <div class="cancer-field-group mb-4">
                <label for="total_cancer">
                    Total Cancer <span class="required-star">*</span>
                </label>

                <div class="cancer-input-wrapper">

                    <span class="cancer-input-icon">
                        <i class="fas fa-calculator"></i>
                    </span>

                    <input type="number" name="total_cancer" id="total_cancer"
                        class="form-control @error('total_cancer') is-invalid @enderror" min="0"
                        value="{{ old('total_cancer', $patientCancerPhoto->total_cancer ?? 1) }}"
                        placeholder="Enter total cancer count">
                </div>

                @error('total_cancer')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <small class="cancer-field-hint">
                    <i class="fas fa-info-circle"></i>
                    Enter the total number of cancers.
                </small>
            </div>

            {{-- Cancer Date: Immediately After Total Cancer --}}
            <div class="cancer-field-group">
                <label for="cancer_date">
                    <i class="far fa-calendar-alt mr-1"></i>
                    Cancer Date <span class="required-star">*</span>
                </label>

                <div class="cancer-input-wrapper">

                    <span class="cancer-input-icon">
                        <i class="fas fa-calendar-check"></i>
                    </span>

                    <input type="date" name="cancer_date" id="cancer_date"
                        class="form-control @error('cancer_date') is-invalid @enderror"
                        value="{{ old(
                            'cancer_date',
                            $patientCancerPhoto && $patientCancerPhoto->cancer_date ? $patientCancerPhoto->cancer_date->format('Y-m-d') : '',
                        ) }}">

                </div>

                @error('cancer_date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <small class="cancer-field-hint">
                    <i class="fas fa-info-circle"></i>
                    Select the cancer diagnosis/report date.
                </small>
            </div>

            <div class="cancer-count-note">
                <i class="fas fa-shield-alt"></i>
                <span>
                    Please verify the cancer count and date before submitting the report.
                </span>
            </div>
        </div>
    </div>
</div>
