@extends('adminlte::page')

@section('title', 'Edit System Problem')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/edit_page/edit_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/edit_page/edit_form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/edit_page/edit_attachments.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/edit_page/edit_components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/edit_page/edit_resp.css') }}">
@stop

@section('content')
    <div class="system-problem-edit-page">
        {{-- Header --}}
        <div class="system-problem-edit-header">
            <div class="system-problem-edit-heading">
                <div class="system-problem-edit-icon">
                    <i class="fas fa-edit"></i>
                </div>

                <div>
                    <span class="system-problem-edit-eyebrow">SYSTEM MANAGEMENT</span>
                    <h1>Edit System Problem</h1>
                    <p>Update problem information, priority and attachments.</p>
                </div>
            </div>

            <a href="{{ route('system_problems.show', $system_problem->id) }}" class="system-problem-back-btn">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Details</span>
            </a>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="system-problem-validation">
                <div class="system-problem-validation-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>

                <div>
                    <strong>Please check the following fields:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('system_problems.update', $system_problem->id) }}" method="POST"
            enctype="multipart/form-data" id="systemProblemEditForm">

            @csrf
            @method('PUT')

            {{-- Problem Information --}}
            <div class="system-problem-edit-card">

                <div class="system-problem-edit-card-header">
                    <div>
                        <h5><i class="fas fa-clipboard-list"></i> Problem Information</h5>
                        <p>Basic details of the reported issue.</p>
                    </div>

                    <span class="system-problem-id">
                        {{ $system_problem->problem_uid }}
                    </span>
                </div>

                <div class="system-problem-edit-card-body">
                    <div class="row">

                        <div class="col-md-7">
                            <div class="form-group">
                                <label for="problem_title">
                                    Problem Title <span class="required">*</span>
                                </label>

                                <input type="text" name="problem_title" id="problem_title"
                                    class="form-control @error('problem_title') is-invalid @enderror"
                                    value="{{ old('problem_title', $system_problem->problem_title) }}"
                                    placeholder="Enter problem title" maxlength="255" required>

                                @error('problem_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="status">
                                    Priority Level <span class="required">*</span>
                                </label>

                                <select name="status" id="status"
                                    class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="low"
                                        {{ old('status', $system_problem->status) === 'low' ? 'selected' : '' }}>
                                        Low
                                    </option>
                                    <option value="medium"
                                        {{ old('status', $system_problem->status) === 'medium' ? 'selected' : '' }}>
                                        Medium
                                    </option>
                                    <option value="high"
                                        {{ old('status', $system_problem->status) === 'high' ? 'selected' : '' }}>
                                        High
                                    </option>
                                    <option value="critical"
                                        {{ old('status', $system_problem->status) === 'critical' ? 'selected' : '' }}>
                                        Critical
                                    </option>
                                </select>

                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="problem_description">
                                    Problem Description <span class="required">*</span>
                                </label>

                                <textarea name="problem_description" id="problem_description" rows="6"
                                    class="form-control @error('problem_description') is-invalid @enderror"
                                    placeholder="Describe the reported problem..." required>{{ old('problem_description', $system_problem->problem_description) }}</textarea>

                                @error('problem_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="form-group">
                                <label for="remarks">Remarks</label>

                                <textarea name="remarks" id="remarks" rows="3" class="form-control @error('remarks') is-invalid @enderror"
                                    placeholder="Add internal remarks...">{{ old('remarks', $system_problem->remarks) }}</textarea>

                                @error('remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="form-group">
                                <label>Notification Status</label>

                                <div class="system-problem-notification-status">
                                    @if ($system_problem->status_email === 'Sent')
                                        <span class="notification-status-sent">
                                            <i class="fas fa-check-circle"></i>
                                            Email Sent
                                        </span>
                                    @else
                                        <span class="notification-status-pending">
                                            <i class="fas fa-clock"></i>
                                            {{ $system_problem->status_email ?: 'Not Notified' }}
                                        </span>
                                    @endif

                                    <small>
                                        This field is managed by the notification process.
                                    </small>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Primary Attachment --}}
            <div class="system-problem-edit-card">
                <div class="system-problem-edit-card-header">
                    <div>
                        <h5><i class="fas fa-paperclip"></i> Main Attachment</h5>
                        <p>Replace or remove the primary attachment.</p>
                    </div>
                </div>

                <div class="system-problem-edit-card-body">
                    @if ($system_problem->problem_file)
                        <div class="system-problem-primary-file">
                            <div class="system-problem-primary-preview">
                                @if ($primaryIsImage)
                                    <a href="{{ $primaryPath }}" target="_blank" rel="noopener">
                                        <img src="{{ $primaryPath }}" alt="Problem attachment">
                                    </a>
                                @else
                                    <i class="fas fa-file-pdf"></i>
                                @endif
                            </div>

                            <div class="system-problem-primary-info">
                                <strong>{{ $system_problem->problem_file }}</strong>
                                <span>Current attachment</span>
                                <a href="{{ $primaryPath }}" target="_blank" rel="noopener">
                                    <i class="fas fa-external-link-alt"></i> View file
                                </a>
                            </div>

                            <label class="system-problem-remove-option">
                                <input type="checkbox" name="remove_problem_file" value="1" id="removeProblemFile">
                                Remove
                            </label>
                        </div>
                    @else
                        <div class="system-problem-no-file">
                            <i class="far fa-folder-open"></i>
                            No main attachment uploaded.
                        </div>
                    @endif

                    <div class="form-group mt-3 mb-0">
                        <label for="problem_file">
                            {{ $system_problem->problem_file ? 'Upload Replacement' : 'Upload Attachment' }}
                        </label>

                        <div class="system-problem-upload-box">
                            <input type="file" name="problem_file" id="problem_file" class="form-control-file"
                                accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip">

                            <small>
                                Images, PDFs and documents. Maximum size: 10 MB.
                            </small>
                        </div>

                        @error('problem_file')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Existing and New Images --}}
            <div class="system-problem-edit-card">
                <div class="system-problem-edit-card-header">
                    <div>
                        <h5><i class="far fa-images"></i> Image Attachments</h5>
                        <p>Manage existing images or upload additional ones.</p>
                    </div>

                    <span class="system-problem-count">{{ count($images) }} Existing</span>
                </div>

                <div class="system-problem-edit-card-body">
                    @if (count($images))
                        <div class="system-problem-attachment-grid">
                            @foreach ($images as $image)
                                @php
                                    $imageUrl = asset('uploads/problem/images/' . $image);
                                    $imageId = 'remove-image-' . $loop->index;
                                @endphp

                                <div class="system-problem-attachment-item">
                                    <a href="{{ $imageUrl }}" target="_blank" rel="noopener">
                                        <img src="{{ $imageUrl }}" alt="Problem image">
                                    </a>

                                    <div class="system-problem-attachment-info">
                                        <span title="{{ $image }}">{{ $image }}</span>

                                        <label for="{{ $imageId }}">
                                            <input type="checkbox" id="{{ $imageId }}" name="remove_images[]"
                                                value="{{ $image }}">
                                            Remove
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="system-problem-no-file">
                            <i class="far fa-image"></i>
                            No additional images available.
                        </div>
                    @endif

                    <div class="form-group mt-4 mb-0">
                        <label for="multiple_images">Upload Additional Images</label>

                        <div class="system-problem-upload-box">
                            <input type="file" name="multiple_images[]" id="multiple_images"
                                class="form-control-file" accept="image/jpeg,image/png,image/webp,image/gif" multiple>

                            <small>
                                JPG, JPEG, PNG, WEBP or GIF. Maximum 5 MB per image, up to 10 files.
                            </small>
                        </div>

                        @error('multiple_images')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @foreach ($errors->get('multiple_images.*') as $messages)
                            @foreach ($messages as $message)
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @endforeach
                        @endforeach

                        <div id="newImagePreview" class="system-problem-new-preview"></div>
                    </div>
                </div>
            </div>

            {{-- Existing and New PDFs --}}
            <div class="system-problem-edit-card">
                <div class="system-problem-edit-card-header">
                    <div>
                        <h5><i class="far fa-file-pdf"></i> PDF Attachments</h5>
                        <p>Manage existing PDF documents or upload new ones.</p>
                    </div>

                    <span class="system-problem-count">{{ count($pdfs) }} Existing</span>
                </div>

                <div class="system-problem-edit-card-body">
                    @if (count($pdfs))
                        <div class="system-problem-pdf-list">
                            @foreach ($pdfs as $pdf)
                                @php
                                    $pdfUrl = asset('uploads/problem/files/' . $pdf);
                                    $pdfId = 'remove-pdf-' . $loop->index;
                                @endphp

                                <div class="system-problem-pdf-item">
                                    <div class="system-problem-pdf-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>

                                    <div class="system-problem-pdf-info">
                                        <strong title="{{ $pdf }}">{{ $pdf }}</strong>
                                        <a href="{{ $pdfUrl }}" target="_blank" rel="noopener">
                                            View document
                                        </a>
                                    </div>

                                    <label class="system-problem-remove-option" for="{{ $pdfId }}">
                                        <input type="checkbox" id="{{ $pdfId }}" name="remove_pdfs[]"
                                            value="{{ $pdf }}">
                                        Remove
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="system-problem-no-file">
                            <i class="far fa-file-pdf"></i>
                            No PDF documents available.
                        </div>
                    @endif

                    <div class="form-group mt-4 mb-0">
                        <label for="multiple_pdfs">Upload Additional PDFs</label>

                        <div class="system-problem-upload-box">
                            <input type="file" name="multiple_pdfs[]" id="multiple_pdfs" class="form-control-file"
                                accept=".pdf,application/pdf" multiple>

                            <small>
                                PDF documents only. Maximum 10 MB per file, up to 10 files.
                            </small>
                        </div>

                        @error('multiple_pdfs')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        @foreach ($errors->get('multiple_pdfs.*') as $messages)
                            @foreach ($messages as $message)
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @endforeach
                        @endforeach

                        <div id="newPdfPreview" class="system-problem-new-preview"></div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="system-problem-edit-actions">
                <a href="{{ route('system_problems.show', $system_problem->id) }}" class="system-problem-cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="system-problem-save-btn" id="saveSystemProblem">
                    <i class="fas fa-save"></i>
                    Update Problem
                </button>
            </div>

        </form>
    </div>
@stop

@section('js')
    <script src="{{ asset('js/custom_backend/setting_management/system_problems/system-problem-edit.js') }}"></script>
@stop
