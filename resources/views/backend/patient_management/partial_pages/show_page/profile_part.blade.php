<div class="card patient-profile-card shadow-sm">
    <div class="card-body">
        <div class="row align-items-center">
            {{-- PATIENT PHOTO --}}
            <div class="col-md-2 col-lg-1 text-center mb-3 mb-md-0">
                <div class="patient-profile-photo-wrapper">
                    <img src="{{ $patient->patient_photo && file_exists(public_path($patient->patient_photo))
                        ? asset($patient->patient_photo)
                        : asset('uploads/images/default.jpg') }}"
                        alt="Patient Photo" class="patient-profile-photo zoomable" data-action="zoom">
                </div>
            </div>

            {{-- PATIENT INFORMATION --}}
            <div class="col-md-7 col-lg-8">
                <div class="patient-profile-info">
                    <div>
                        <div class="d-flex align-items-center flex-wrap">
                            <h2 class="patient-name mb-1 mr-3"> {{ $patient->patient_name }} </h2>
                            @if ($patient->is_referred)
                                <span class="badge badge-primary patient-status-badge">
                                    <i class="fas fa-user-md mr-1"></i>
                                    Recommended
                                </span>
                            @endif

                            @if ($patient->is_emergency)
                                <span class="badge badge-danger patient-status-badge ml-2">
                                    <i class="fas fa-truck-medical mr-1"></i>
                                    Emergency
                                </span>
                            @endif
                        </div>


                        <div class="patient-meta">
                            <span>
                                <i class="fas fa-id-card mr-1"></i>
                                {{ $patient->patient_code ?? 'N/A' }}
                            </span>

                            <span class="mx-2"> • </span>

                            <span>
                                <i class="fas fa-calendar-alt mr-1"></i>
                                Added
                                {{ optional($patient->created_at)->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PATIENT PROFILE CODE --}}
            <div class="col-md-3 text-md-right mt-3 mt-md-0">
                <div class="patient-profile-label"> PATIENT PROFILE</div>
                <div class="patient-profile-code"> #{{ $patient->patient_code ?? 'N/A' }} </div>
            </div>
        </div>
    </div>
</div>
