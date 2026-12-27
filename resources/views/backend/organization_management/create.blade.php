@extends('adminlte::page')

@section('title', 'Add Organization')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/create_page/create_resp.css') }}">
@stop

@section('content')

<div class="org-create-page">

    {{-- Page Header --}}
    <div class="org-create-header">
        <div class="org-create-heading">
            <div class="org-create-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <h3>Add New Organization</h3>
                <p>Create and configure a new organization profile.</p>
            </div>
        </div>

        <a href="{{ route('organizations.index') }}" class="org-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Organizations</span>
        </a>
    </div>

    {{-- Organization Form Card --}}
    <div class="org-create-card">

        <div class="org-card-header">
            <div class="org-card-header-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <h5>Organization Information</h5>
                <p>Enter the organization details and contact information.</p>
            </div>

            <div class="org-required-note">
                <span class="required-star">*</span> Required fields
            </div>
        </div>

        <div class="org-card-body">

            <form action="{{ route('organizations.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  data-confirm="create">

                @csrf

                {{-- Basic Information --}}
                <div class="org-form-section">

                    <div class="org-section-heading">
                        <div class="org-section-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <div>
                            <h6>Basic Information</h6>
                            <p>Organization name, identity and location.</p>
                        </div>
                    </div>

                    <div class="row">

                        {{-- Organization Name --}}
                        <div class="form-group col-md-6">
                            <label for="name">
                                Organization Name <span class="required-star">*</span>
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   placeholder="Enter organization name"
                                   class="form-control @error('name') is-invalid @enderror">

                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Short Name --}}
                        <div class="form-group col-md-6">
                            <label for="organization_logo_name">
                                Organization Short Name <span class="required-star">*</span>
                            </label>

                            <input type="text"
                                   name="organization_logo_name"
                                   id="organization_logo_name"
                                   value="{{ old('organization_logo_name') }}"
                                   placeholder="Enter short name"
                                   class="form-control @error('organization_logo_name') is-invalid @enderror">

                            @error('organization_logo_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Location --}}
                        <div class="form-group col-md-6">
                            <label for="organization_location">
                                Organization Location <span class="required-star">*</span>
                            </label>

                            <input type="text"
                                   name="organization_location"
                                   id="organization_location"
                                   value="{{ old('organization_location') }}"
                                   placeholder="Enter organization location"
                                   class="form-control @error('organization_location') is-invalid @enderror">

                            @error('organization_location')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Slogan --}}
                        <div class="form-group col-md-6">
                            <label for="organization_slogan">
                                Organization Slogan <span class="required-star">*</span>
                            </label>

                            <input type="text"
                                   name="organization_slogan"
                                   id="organization_slogan"
                                   value="{{ old('organization_slogan') }}"
                                   placeholder="Enter organization slogan"
                                   class="form-control @error('organization_slogan') is-invalid @enderror">

                            @error('organization_slogan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Organization Logo --}}
                <div class="org-form-section">

                    <div class="org-section-heading">
                        <div class="org-section-icon">
                            <i class="fas fa-image"></i>
                        </div>

                        <div>
                            <h6>Organization Branding</h6>
                            <p>Upload the official organization logo.</p>
                        </div>
                    </div>

                    <div class="form-group org-upload-group">

                        <label for="organization_picture">
                            Organization Logo <span class="required-star">*</span>
                        </label>

                        <div class="org-upload-wrapper">
                            <div class="org-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>

                            <div class="org-upload-content">
                                <input type="file"
                                       name="organization_picture"
                                       id="organization_picture"
                                       accept="image/*"
                                       class="@error('organization_picture') is-invalid @enderror">

                                <span class="org-upload-hint">
                                    Choose an organization logo from your device.
                                </span>
                            </div>
                        </div>

                        @error('organization_picture')
                            <span class="text-danger org-upload-error">{{ $message }}</span>
                        @enderror

                        <div id="orgLogoPreview" class="org-logo-preview" style="display: none;">
                            <img id="orgPreviewImage" src="" alt="Organization Logo Preview">

                            <div>
                                <strong>Logo Preview</strong>
                                <span>Your selected organization logo.</span>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="org-form-section">

                    <div class="org-section-heading">
                        <div class="org-section-icon">
                            <i class="fas fa-address-book"></i>
                        </div>

                        <div>
                            <h6>Contact Information</h6>
                            <p>Add organization phone and landline numbers.</p>
                        </div>
                    </div>

                    <div class="row">

                        {{-- Phone 1 --}}
                        <div class="form-group col-md-6">
                            <label for="phone_1">Phone 1</label>

                            <div class="org-input-icon">
                                <i class="fas fa-mobile-alt"></i>

                                <input type="text"
                                       name="phone_1"
                                       id="phone_1"
                                       value="{{ old('phone_1') }}"
                                       placeholder="Enter primary phone number"
                                       class="form-control @error('phone_1') is-invalid @enderror">
                            </div>

                            @error('phone_1')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Phone 2 --}}
                        <div class="form-group col-md-6">
                            <label for="phone_2">Phone 2</label>

                            <div class="org-input-icon">
                                <i class="fas fa-mobile-alt"></i>

                                <input type="text"
                                       name="phone_2"
                                       id="phone_2"
                                       value="{{ old('phone_2') }}"
                                       placeholder="Enter secondary phone number"
                                       class="form-control @error('phone_2') is-invalid @enderror">
                            </div>

                            @error('phone_2')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Land Phone 1 --}}
                        <div class="form-group col-md-6">
                            <label for="land_phone_1">Land Phone 1</label>

                            <div class="org-input-icon">
                                <i class="fas fa-phone"></i>

                                <input type="text"
                                       name="land_phone_1"
                                       id="land_phone_1"
                                       value="{{ old('land_phone_1') }}"
                                       placeholder="Enter primary landline"
                                       class="form-control @error('land_phone_1') is-invalid @enderror">
                            </div>

                            @error('land_phone_1')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Land Phone 2 --}}
                        <div class="form-group col-md-6">
                            <label for="land_phone_2">Land Phone 2</label>

                            <div class="org-input-icon">
                                <i class="fas fa-phone"></i>

                                <input type="text"
                                       name="land_phone_2"
                                       id="land_phone_2"
                                       value="{{ old('land_phone_2') }}"
                                       placeholder="Enter secondary landline"
                                       class="form-control @error('land_phone_2') is-invalid @enderror">
                            </div>

                            @error('land_phone_2')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="org-form-actions">

                    <a href="{{ route('organizations.index') }}" class="org-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="org-save-btn">
                        <i class="fas fa-check-circle"></i>
                        Save Organization
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@stop

@section('adminlte_js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const logoInput = document.getElementById('organization_picture');
            const previewWrapper = document.getElementById('orgLogoPreview');
            const previewImage = document.getElementById('orgPreviewImage');

            if (logoInput) {
                logoInput.addEventListener('change', function () {

                    const file = this.files[0];

                    if (!file) {
                        previewWrapper.style.display = 'none';
                        previewImage.src = '';
                        return;
                    }

                    if (!file.type.startsWith('image/')) {
                        this.value = '';
                        previewWrapper.style.display = 'none';
                        return;
                    }

                    const reader = new FileReader();

                    reader.onload = function (event) {
                        previewImage.src = event.target.result;
                        previewWrapper.style.display = 'flex';
                    };

                    reader.readAsDataURL(file);
                });
            }

        });
    </script>
@stop