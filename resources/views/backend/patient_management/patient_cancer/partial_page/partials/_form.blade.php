<div class="cancer-create-page">
    {{-- Page Header --}}
    @include('backend.patient_management.patient_cancer.partial_page.form_part.header_part')
    <div class="cancer-page-header">
        {{-- Validation --}}
        @include('backend.patient_management.patient_cancer.partial_page.form_part.error_part')
        <div class="cancer-form-card">
            {{-- Form Header --}}
            @include('backend.patient_management.patient_cancer.partial_page.form_part.part_1')
            <form
                action="{{ $isEdit
                    ? route('patient-cancer-photos.update', $patientCancerPhoto->id)
                    : route('patient-cancer-photos.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf

                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="cancer-form-body">
                    {{--   PATIENT & CANCER INFORMATION --}}
                    @include('backend.patient_management.patient_cancer.partial_page.form_part.part_2')
                    {{-- CANCER REMARKS --}}
                    @include('backend.patient_management.patient_cancer.partial_page.form_part.part_3')
                    {{-- EXISTING IMAGES - EDIT ONLY --}}
                    @include('backend.patient_management.patient_cancer.partial_page.form_part.part_4')
                    {{--  UPLOAD NEW IMAGES --}}
                    @include('backend.patient_management.patient_cancer.partial_page.form_part.part_5')  
                    {{-- X-RAY DESCRIPTION --}}
                    @include('backend.patient_management.patient_cancer.partial_page.form_part.part_6')  
                </div>
                
                {{-- FORM FOOTER --}}
                @include('backend.patient_management.patient_cancer.partial_page.form_part.footer_part')  
            </form>
        </div>
    </div>
</div>
