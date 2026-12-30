
@extends('adminlte::page')

@section('title', 'Edit Specialist')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/edit_page/edit_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/edit_page/edit_footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/edit_page/edit_resp.css') }}">
@stop

@section('content')
<div class="specialist-edit-header">
    <div class="specialist-edit-heading">
        <div class="edit-heading-icon"><i class="fas fa-user-edit"></i></div>
        <div>
            <h1>Edit Specialist Profile</h1>
            <p>Update professional information, profile photograph and publication settings.</p>
        </div>
    </div>
    <a href="{{ route('specialists.index') }}" class="edit-back-btn"><i class="fas fa-arrow-left"></i> Back to List</a>
</div>

<form action="{{ route('specialists.update', $specialist->id) }}" method="POST" enctype="multipart/form-data" id="specialistEditForm">
    @csrf
    @method('PUT')
    <div class="row specialist-edit-layout">
        {{-- Profile and Photo --}}
        <div class="col-lg-4">
            <div class="card specialist-edit-profile-card">
                <div class="edit-profile-banner"><span><i class="fas fa-hospital-alt"></i> Specialist Profile</span></div>
                <div class="card-body specialist-edit-profile-body">
                    <div class="edit-profile-photo-wrapper">
                        <img id="previewImage" src="{{ $photoUrl }}" alt="{{ $specialist->name }}" class="edit-profile-photo">
                    </div>
                    <div class="edit-profile-identity">
                        <h2>{{ $specialist->name }}</h2>
                        <p>{{ $specialist->designation ?: 'Designation not specified' }}</p>
                        <span class="edit-degree-badge"><i class="fas fa-graduation-cap"></i> {{ $specialist->degree ?: 'Degree not specified' }}</span>
                    </div>
                    <div class="edit-profile-divider"></div>
                    <div class="edit-profile-meta">
                        <div>
                            <span><i class="fas fa-fingerprint"></i> Specialist ID</span>
                            <strong>#{{ $specialist->id }}</strong>
                        </div>
                        <div>
                            <span><i class="fas fa-sort-numeric-up"></i> Display Position</span>
                            <strong>#{{ $specialist->position ?? 'N/A' }}</strong>
                        </div>
                        <div>
                            <span><i class="fas fa-toggle-on"></i> Current Status</span>
                            @if($specialist->is_active)
                                <strong class="edit-active-status">Active</strong>
                            @else
                                <strong class="edit-inactive-status">Inactive</strong>
                            @endif
                        </div>
                    </div>
                    <div class="edit-photo-upload-section">
                        <label for="photo"><i class="fas fa-camera"></i> Change Profile Photo</label>
                        <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" class="form-control @error('photo') is-invalid @enderror">
                        @error('photo')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        <small><i class="fas fa-info-circle"></i> Leave empty to keep the current photograph.</small>
                    </div>
                </div>
            </div>
            <div class="edit-profile-note">
                <i class="fas fa-lightbulb"></i>
                <div>
                    <strong>Profile update</strong>
                    <p>Changes to the profile information will be reflected in the specialist listing.</p>
                </div>
            </div>
        </div>
        {{-- Specialist Information --}}
        <div class="col-lg-8">
            <div class="card specialist-edit-form-card">
                <div class="card-header specialist-edit-form-header">
                    <div class="edit-form-heading-content">
                        <div class="edit-form-heading-icon"><i class="fas fa-id-card"></i></div>
                        <div>
                            <h3>Professional Information</h3>
                            <p>Modify specialist identification and professional details.</p>
                        </div>
                    </div>
                    <span class="edit-record-label">Record #{{ $specialist->id }}</span>
                </div>
                <div class="card-body specialist-edit-form-body">
                    <div class="edit-form-section-title"><i class="fas fa-user-circle"></i> Basic Information</div>
                    <div class="row">
                        <div class="form-group col-md-6 specialist-edit-form-group">
                            <label for="name">Full Name <span class="text-danger">*</span></label>
                            <div class="edit-input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" value="{{ old('name', $specialist->name) }}" placeholder="Enter specialist name" class="form-control @error('name') is-invalid @enderror" required>
                            </div>
                            @error('name')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group col-md-6 specialist-edit-form-group">
                            <label for="designation">Designation</label>
                            <div class="edit-input-wrapper">
                                <i class="fas fa-stethoscope"></i>
                                <input type="text" id="designation" name="designation" value="{{ old('designation', $specialist->designation) }}" placeholder="Enter designation" class="form-control @error('designation') is-invalid @enderror">
                            </div>
                            @error('designation')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group col-md-12 specialist-edit-form-group">
                            <label for="degree">Academic Degree</label>
                            <div class="edit-input-wrapper">
                                <i class="fas fa-graduation-cap"></i>
                                <input type="text" id="degree" name="degree" value="{{ old('degree', $specialist->degree) }}" placeholder="Example: MBBS, FCPS, MS" class="form-control @error('degree') is-invalid @enderror">
                            </div>
                            @error('degree')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="edit-form-divider"></div>
                    <div class="edit-form-section-title"><i class="fas fa-sliders-h"></i> Display Settings</div>
                    <div class="row">
                        <div class="form-group col-md-6 specialist-edit-form-group">
                            <label for="position">Display Position</label>
                            <div class="edit-input-wrapper">
                                <i class="fas fa-sort-numeric-up"></i>
                                <input type="number" id="position" name="position" min="1" value="{{ old('position', $specialist->position) }}" class="form-control @error('position') is-invalid @enderror">
                            </div>
                            @error('position')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group col-md-6 specialist-edit-form-group">
                            <label for="is_active">Publication Status</label>
                            <div class="edit-input-wrapper">
                                <i class="fas fa-toggle-on"></i>
                                <select id="is_active" name="is_active" class="form-control @error('is_active') is-invalid @enderror">
                                    <option value="1" {{ old('is_active', $specialist->is_active) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('is_active', $specialist->is_active) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            @error('is_active')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="edit-form-divider"></div>
                    <div class="edit-form-section-title"><i class="fas fa-file-medical-alt"></i> Biography & Details</div>
                    <div class="form-group specialist-edit-form-group">
                        <label for="details">Professional Biography</label>
                        <textarea id="details" name="details" rows="10" placeholder="Update specialist biography and professional background..." class="form-control specialist-edit-biography @error('details') is-invalid @enderror">{{ old('details', $specialist->details) }}</textarea>
                        @error('details')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        <small class="edit-input-help"><i class="fas fa-info-circle"></i> Update the professional biography and additional information.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Update Footer --}}
    <div class="card specialist-edit-footer-card">
        <div class="card-body specialist-edit-footer">
            <div class="edit-footer-info"><i class="fas fa-shield-alt"></i> Review your changes before updating this profile.</div>
            <div class="edit-footer-actions">
                <a href="{{ route('specialists.index') }}" class="edit-cancel-btn">Cancel</a>
                <button type="submit" class="specialist-update-btn"><i class="fas fa-save"></i> Update Specialist</button>
            </div>
        </div>
    </div>
</form>
@stop

@section('adminlte_js')
    <script src="{{ asset('js/custom_backend/specialist_page/specialist_photo_preview.js') }}"></script>
@stop
