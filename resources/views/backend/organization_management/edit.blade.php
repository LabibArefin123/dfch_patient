
@extends('adminlte::page')

@section('title', 'Edit Organization')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_upload.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/edit_page/edit_resp.css') }}">
@stop

@section('content')

@php
    $imagePath = null;

    if ($organization->organization_picture) {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $path = public_path(
                'uploads/images/backend/organization/' .
                $organization->organization_picture . '.' . $ext
            );

            if (file_exists($path)) {
                $imagePath = asset(
                    'uploads/images/backend/organization/' .
                    $organization->organization_picture . '.' . $ext
                );
                break;
            }
        }
    }
@endphp

<div class="org-edit-page">

    {{-- Page Header --}}
    <div class="org-edit-header">

        <div class="org-edit-heading">
            <div class="org-edit-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <h3>Edit Organization</h3>
                <p>Update organization details, branding and contact information.</p>
            </div>
        </div>

        <a href="{{ route('organizations.index') }}" class="org-edit-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Organizations</span>
        </a>

    </div>

    {{-- Edit Form Card --}}
    <div class="org-edit-card">

        <div class="org-edit-card-header">

            <div class="org-edit-card-icon">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <h5>Organization Information</h5>
                <p>Modify the existing organization information below.</p>
            </div>

            <div class="org-edit-record-badge">
                <i class="fas fa-pen"></i>
                Editing Record
            </div>

        </div>

        <div class="org-edit-card-body">

            <form action="{{ route('organizations.update', $organization->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  data-confirm="edit">

                @csrf
                @method('PUT')

                {{-- Basic Information --}}
                <div class="org-edit-section">

                    <div class="org-edit-section-heading">
                        <div class="org-edit-section-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <div>
                            <h6>Basic Information</h6>
                            <p>Update the organization identity and location.</p>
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
                                   value="{{ old('name', $organization->name) }}"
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
                                   value="{{ old('organization_logo_name', $organization->organization_logo_name) }}"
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
                                   value="{{ old('organization_location', $organization->organization_location) }}"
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
                                   value="{{ old('organization_slogan', $organization->organization_slogan) }}"
                                   placeholder="Enter organization slogan"
                                   class="form-control @error('organization_slogan') is-invalid @enderror">

                            @error('organization_slogan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="org-edit-section">

                    <div class="org-edit-section-heading">
                        <div class="org-edit-section-icon">
                            <i class="fas fa-address-book"></i>
                        </div>

                        <div>
                            <h6>Contact Information</h6>
                            <p>Manage organization mobile and landline numbers.</p>
                        </div>
                    </div>

                    <div class="row">

                        {{-- Phone 1 --}}
                        <div class="form-group col-md-6">
                            <label for="phone_1">Mobile Phone 1</label>

                            <div class="org-edit-input-icon">
                                <i class="fas fa-mobile-alt"></i>

                                <input type="text"
                                       name="phone_1"
                                       id="phone_1"
                                       value="{{ old('phone_1', $organization->phone_1) }}"
                                       placeholder="e.g. 01XXXXXXXXX"
                                       class="form-control @error('phone_1') is-invalid @enderror">
                            </div>

                            @error('phone_1')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Phone 2 --}}
                        <div class="form-group col-md-6">
                            <label for="phone_2">Mobile Phone 2</label>

                            <div class="org-edit-input-icon">
                                <i class="fas fa-mobile-alt"></i>

                                <input type="text"
                                       name="phone_2"
                                       id="phone_2"
                                       value="{{ old('phone_2', $organization->phone_2) }}"
                                       placeholder="e.g. 01XXXXXXXXX"
                                       class="form-control @error('phone_2') is-invalid @enderror">
                            </div>

                            @error('phone_2')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Land Phone 1 --}}
                        <div class="form-group col-md-6">
                            <label for="land_phone_1">Land Phone 1</label>

                            <div class="org-edit-input-icon">
                                <i class="fas fa-phone"></i>

                                <input type="text"
                                       name="land_phone_1"
                                       id="land_phone_1"
                                       value="{{ old('land_phone_1', $organization->land_phone_1) }}"
                                       placeholder="e.g. 02XXXXXXXX"
                                       class="form-control @error('land_phone_1') is-invalid @enderror">
                            </div>

                            @error('land_phone_1')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Land Phone 2 --}}
                        <div class="form-group col-md-6">
                            <label for="land_phone_2">Land Phone 2</label>

                            <div class="org-edit-input-icon">
                                <i class="fas fa-phone"></i>

                                <input type="text"
                                       name="land_phone_2"
                                       id="land_phone_2"
                                       value="{{ old('land_phone_2', $organization->land_phone_2) }}"
                                       placeholder="e.g. 02XXXXXXXX"
                                       class="form-control @error('land_phone_2') is-invalid @enderror">
                            </div>

                            @error('land_phone_2')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Organization Branding --}}
                <div class="org-edit-section">

                    <div class="org-edit-section-heading">
                        <div class="org-edit-section-icon">
                            <i class="fas fa-image"></i>
                        </div>

                        <div>
                            <h6>Organization Branding</h6>
                            <p>View the current logo or upload a replacement.</p>
                        </div>
                    </div>

                    <div class="org-edit-logo-layout">

                        {{-- Current Logo --}}
                        <div class="org-current-logo">

                            <div class="org-logo-label">
                                <i class="fas fa-image"></i>
                                Current Organization Logo
                            </div>

                            <div class="org-current-logo-preview">

                                @if ($imagePath)
                                    <a href="{{ $imagePath }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="org-current-logo-link">

                                        <img src="{{ $imagePath }}"
                                             alt="Current Organization Logo">
                                    </a>

                                    <div class="org-logo-info">
                                        <strong>Logo Available</strong>

                                        <span class="org-file-status found">
                                            <i class="fas fa-check-circle"></i>
                                            File found
                                        </span>

                                        <a href="{{ $imagePath }}"
                                           target="_blank"
                                           rel="noopener noreferrer">
                                            View full logo
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>

                                @else

                                    <div class="org-no-logo">
                                        <i class="fas fa-image"></i>
                                    </div>

                                    <div class="org-logo-info">
                                        <strong>Logo Unavailable</strong>

                                        <span class="org-file-status missing">
                                            <i class="fas fa-exclamation-circle"></i>
                                            File not found
                                        </span>
                                    </div>

                                @endif

                            </div>
                        </div>

                        {{-- Replace Logo --}}
                        <div class="org-replace-logo">

                            <label for="organization_picture">
                                Replace Organization Logo
                            </label>

                            <div class="org-edit-upload-wrapper">

                                <div class="org-edit-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>

                                <div class="org-edit-upload-content">

                                    <input type="file"
                                           name="organization_picture"
                                           id="organization_picture"
                                           accept=".jpg,.jpeg,.png,.webp,.pdf"
                                           class="@error('organization_picture') is-invalid @enderror">

                                    <span>
                                        Select a new logo only if you want to replace the current one.
                                    </span>

                                </div>

                            </div>

                            @error('organization_picture')
                                <span class="text-danger org-edit-upload-error">
                                    {{ $message }}
                                </span>
                            @enderror

                            {{-- New Logo Preview --}}
                            <div id="orgNewLogoPreview"
                                 class="org-new-logo-preview"
                                 style="display: none;">

                                <img id="orgNewPreviewImage"
                                     src=""
                                     alt="New Organization Logo Preview">

                                <div>
                                    <strong>New Logo Selected</strong>
                                    <span id="orgNewLogoName"></span>
                                </div>

                            </div>

                            <p class="org-edit-upload-note">
                                <i class="fas fa-info-circle"></i>
                                Leave empty to keep the existing logo.
                            </p>

                        </div>

                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="org-edit-form-actions">

                    <a href="{{ route('organizations.index') }}"
                       class="org-edit-cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="org-edit-update-btn">
                        <i class="fas fa-save"></i>
                        Update Organization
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
            const previewWrapper = document.getElementById('orgNewLogoPreview');
            const previewImage = document.getElementById('orgNewPreviewImage');
            const previewName = document.getElementById('orgNewLogoName');

            if (!logoInput) return;

            logoInput.addEventListener('change', function () {

                const file = this.files[0];

                if (!file) {
                    previewWrapper.style.display = 'none';
                    previewImage.src = '';
                    previewName.textContent = '';
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    previewWrapper.style.display = 'none';
                    previewImage.src = '';
                    previewName.textContent = '';

                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {
                    previewImage.src = event.target.result;
                    previewName.textContent = file.name;
                    previewWrapper.style.display = 'flex';
                };

                reader.readAsDataURL(file);
            });

        });
    </script>
@stop
