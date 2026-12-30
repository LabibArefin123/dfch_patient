
@extends('adminlte::page')

@section('title', 'Add Specialist')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/create_page/create_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/create_page/create_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/create_page/create_photo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/create_page/create_footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/create_page/create_resp.css') }}">
@stop

@section('content')
<div class="specialist-create-header">
    <div class="specialist-create-heading">
        <div class="create-heading-icon"><i class="fas fa-user-plus"></i></div>
        <div>
            <h1>Add New Specialist</h1>
            <p>Register a medical professional and manage their hospital profile.</p>
        </div>
    </div>
    <a href="{{ route('specialists.index') }}" class="create-back-btn"><i class="fas fa-arrow-left"></i> Back to List</a>
</div>

<form action="{{ route('specialists.store') }}" method="POST" enctype="multipart/form-data" id="specialistCreateForm">
    @csrf
    <div class="row specialist-create-layout">
        <div class="col-lg-8">
            <div class="card specialist-create-form-card">
                <div class="card-header specialist-form-header">
                    <div class="form-heading-content">
                        <div class="form-heading-icon"><i class="fas fa-stethoscope"></i></div>
                        <div>
                            <h3>Professional Information</h3>
                            <p>Enter the specialist's professional information.</p>
                        </div>
                    </div>
                    <span class="required-field-note"><span>*</span> Required fields</span>
                </div>
                <div class="card-body specialist-create-form-body">
                    <div class="specialist-form-section-title"><i class="fas fa-user-circle"></i> Basic Information</div>
                    <div class="row">
                        <div class="form-group col-md-6 specialist-form-group">
                            <label for="name">Full Name <span class="text-danger">*</span></label>
                            <div class="specialist-input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter specialist name" class="form-control @error('name') is-invalid @enderror" required>
                            </div>
                            @error('name')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group col-md-6 specialist-form-group">
                            <label for="designation">Designation</label>
                            <div class="specialist-input-wrapper">
                                <i class="fas fa-stethoscope"></i>
                                <input type="text" id="designation" name="designation" value="{{ old('designation') }}" placeholder="Enter professional designation" class="form-control @error('designation') is-invalid @enderror">
                            </div>
                            @error('designation')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group col-md-12 specialist-form-group">
                            <label for="degree">Academic Degree</label>
                            <div class="specialist-input-wrapper">
                                <i class="fas fa-graduation-cap"></i>
                                <input type="text" id="degree" name="degree" value="{{ old('degree') }}" placeholder="Example: MBBS, FCPS, MS" class="form-control @error('degree') is-invalid @enderror">
                            </div>
                            @error('degree')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="specialist-form-divider"></div>
                    <div class="specialist-form-section-title"><i class="fas fa-sliders-h"></i> Display Settings</div>
                    <div class="row">
                        <div class="form-group col-md-6 specialist-form-group">
                            <label for="position">Display Position</label>
                            <div class="specialist-input-wrapper">
                                <i class="fas fa-sort-numeric-up"></i>
                                <input type="number" min="1" id="position" name="position" value="{{ old('position', 1) }}" placeholder="Enter display position" class="form-control @error('position') is-invalid @enderror">
                            </div>
                            @error('position')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group col-md-6 specialist-form-group">
                            <label for="is_active">Publication Status</label>
                            <div class="specialist-input-wrapper">
                                <i class="fas fa-toggle-on"></i>
                                <select id="is_active" name="is_active" class="form-control @error('is_active') is-invalid @enderror">
                                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            @error('is_active')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="specialist-form-divider"></div>
                    <div class="specialist-form-section-title"><i class="fas fa-file-medical-alt"></i> Biography & Details</div>
                    <div class="form-group specialist-form-group">
                        <label for="details">Professional Biography</label>
                        <textarea id="details" name="details" rows="9" placeholder="Write specialist biography, professional background and additional information..." class="form-control specialist-biography-input @error('details') is-invalid @enderror">{{ old('details') }}</textarea>
                        @error('details')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        <small class="specialist-input-help"><i class="fas fa-info-circle"></i> Provide relevant professional information about the specialist.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card specialist-create-photo-card">
                <div class="card-header specialist-photo-header">
                    <div>
                        <h3><i class="fas fa-camera"></i> Specialist Photo</h3>
                        <p>Upload a professional profile photograph.</p>
                    </div>
                </div>
                <div class="card-body specialist-photo-body">
                    <div class="specialist-photo-preview-area">
                        <img id="previewImage" src="{{ asset('uploads/images/default.jpg') }}" alt="Specialist photo preview">
                        <span class="photo-preview-label"><i class="fas fa-eye"></i> Live Preview</span>
                    </div>
                    <div class="specialist-photo-upload">
                        <label for="photo"><i class="fas fa-cloud-upload-alt"></i> Choose Specialist Photo <span class="text-danger">*</span></label>
                        <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" class="form-control @error('photo') is-invalid @enderror" required>
                        @error('photo')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        <small><i class="fas fa-info-circle"></i> Supported formats: JPG, JPEG, PNG and WEBP.</small>
                    </div>
                    <div class="specialist-photo-tips">
                        <div><i class="fas fa-check-circle"></i> Use a clear professional photograph.</div>
                        <div><i class="fas fa-check-circle"></i> Keep the subject centered.</div>
                        <div><i class="fas fa-check-circle"></i> Avoid heavily compressed images.</div>
                    </div>
                </div>
            </div>
            <div class="specialist-create-note">
                <div class="create-note-icon"><i class="fas fa-lightbulb"></i></div>
                <div>
                    <strong>Before saving</strong>
                    <p>Review the specialist's name, professional details and photograph before submitting.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card specialist-create-footer-card">
        <div class="card-body specialist-create-footer">
            <div class="form-footer-info"><i class="fas fa-shield-alt"></i> Please verify the information before saving.</div>
            <div class="form-footer-actions">
                <a href="{{ route('specialists.index') }}" class="specialist-cancel-btn">Cancel</a>
                <button type="submit" class="specialist-submit-btn"><i class="fas fa-save"></i> Save Specialist</button>
            </div>
        </div>
    </div>
</form>
@stop
@section('adminlte_js')
    <script src="{{ asset('js/backend/specialist_page/specialist_photo_preview.js') }}"></script>
@stop
