
@extends('adminlte::page')

@section('title', 'System Problem Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/show_page/show_attachments.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/show_page/show_components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/setting_management/system_problem/show_page/show_resp.css') }}">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
@stop

@section('content')
    <div class="system-problem-show">

        {{-- Page Header --}}
        <div class="show-page-header">
            <div class="show-header-content">
                <div class="show-header-icon">
                    <i class="fas fa-file-alt"></i>
                </div>

                <div>
                    <div class="show-header-eyebrow">SYSTEM MANAGEMENT</div>
                    <h1>Problem Details</h1>
                    <p>Review the reported issue, priority, remarks and attachments.</p>
                </div>
            </div>

            <div class="show-header-actions">
                <a href="{{ route('system_problems.index') }}" class="show-btn show-btn-light">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to List</span>
                </a>

                <a href="{{ route('system_problems.edit', $systemProblem->id) }}"
                    class="show-btn show-btn-warning">
                    <i class="fas fa-edit"></i>
                    <span>Edit Problem</span>
                </a>
            </div>
        </div>

        {{-- Summary --}}
        <div class="show-summary-grid">
            <div class="show-summary-card">
                <div class="summary-icon summary-icon-blue">
                    <i class="fas fa-fingerprint"></i>
                </div>
                <div>
                    <span>Problem ID</span>
                    <strong>{{ $systemProblem->problem_uid ?: 'N/A' }}</strong>
                </div>
            </div>

            <div class="show-summary-card">
                <div class="summary-icon summary-icon-orange">
                    <i class="fas fa-flag"></i>
                </div>
                <div>
                    <span>Priority</span>
                    <strong>
                        <span class="priority-badge {{ $priorityClass }}">
                            {{ ucfirst($priority) }}
                        </span>
                    </strong>
                </div>
            </div>

            <div class="show-summary-card">
                <div class="summary-icon summary-icon-green">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <span>Reported At</span>
                    <strong>
                        {{ optional($systemProblem->created_at)->format('d M Y') ?? 'N/A' }}
                    </strong>
                    <small>
                        {{ optional($systemProblem->created_at)->format('h:i A') }}
                    </small>
                </div>
            </div>

            <div class="show-summary-card">
                <div class="summary-icon summary-icon-purple">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <span>Email Notification</span>
                    <strong>
                        @if ($systemProblem->status_email === 'Sent')
                            <span class="notification-badge notification-sent">Sent</span>
                        @else
                            <span class="notification-badge notification-pending">
                                {{ $systemProblem->status_email ?: 'Not Notified' }}
                            </span>
                        @endif
                    </strong>
                </div>
            </div>
        </div>

        {{-- Main Details --}}
        <div class="show-content-grid">

            <div class="show-main-column">
                <section class="show-card">
                    <div class="show-card-header">
                        <div class="show-card-heading">
                            <span class="show-card-icon"><i class="fas fa-align-left"></i></span>
                            <div>
                                <h3>Problem Information</h3>
                                <p>Basic information about the reported issue</p>
                            </div>
                        </div>
                    </div>

                    <div class="show-card-body">
                        <div class="detail-block">
                            <label>Problem Title</label>
                            <h2 class="problem-title">
                                {{ $systemProblem->problem_title ?: 'Untitled Problem' }}
                            </h2>
                        </div>

                        <div class="detail-block">
                            <label>Problem Description</label>
                            <div class="problem-description">
                                {{ $systemProblem->problem_description ?: 'No description provided.' }}
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Attachments --}}
                <section class="show-card">
                    <div class="show-card-header">
                        <div class="show-card-heading">
                            <span class="show-card-icon attachment-heading-icon">
                                <i class="fas fa-paperclip"></i>
                            </span>
                            <div>
                                <h3>Attachments</h3>
                                <p>Files and images submitted with this problem</p>
                            </div>
                        </div>

                        <span class="attachment-count">
                            {{ ($singleFile ? 1 : 0) + count($images) + count($pdfs) }} Files
                        </span>
                    </div>

                    <div class="show-card-body">
                        <div class="attachment-grid">

                            @if ($singleFile)
                                @php
                                    $singlePath = asset(
                                        ($singleIsImage ? 'uploads/problem/images/' : 'uploads/problem/files/') .
                                        basename($singleFile)
                                    );
                                @endphp

                                <div class="attachment-item">
                                    @if ($singleIsImage)
                                        <a href="{{ $singlePath }}" target="_blank" rel="noopener">
                                            <img src="{{ $singlePath }}" alt="Problem attachment">
                                        </a>
                                    @else
                                        <div class="attachment-file-icon">
                                            <i class="fas {{ $singleIsPdf ? 'fa-file-pdf' : 'fa-file-alt' }}"></i>
                                        </div>
                                        <div class="attachment-file-name">
                                            {{ basename($singleFile) }}
                                        </div>
                                        <a href="{{ $singlePath }}" target="_blank" rel="noopener"
                                            class="attachment-open-link">
                                            Open file <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    @endif
                                    <span class="attachment-label">Main Attachment</span>
                                </div>
                            @endif

                            @foreach ($images as $image)
                                @if ($image)
                                    @php
                                        $imagePath = asset('uploads/problem/images/' . basename($image));
                                    @endphp
                                    <div class="attachment-item">
                                        <a href="{{ $imagePath }}" target="_blank" rel="noopener">
                                            <img src="{{ $imagePath }}" alt="Problem image" loading="lazy">
                                        </a>
                                        <span class="attachment-label">Image</span>
                                    </div>
                                @endif
                            @endforeach

                            @foreach ($pdfs as $pdf)
                                @if ($pdf)
                                    @php
                                        $pdfPath = asset('uploads/problem/files/' . basename($pdf));
                                    @endphp
                                    <div class="attachment-item attachment-document">
                                        <div class="attachment-file-icon">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                        <div class="attachment-file-name">{{ basename($pdf) }}</div>
                                        <a href="{{ $pdfPath }}" target="_blank" rel="noopener"
                                            class="attachment-open-link">
                                            Open PDF <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <span class="attachment-label">PDF Document</span>
                                    </div>
                                @endif
                            @endforeach

                            @if (!$singleFile && count($images) === 0 && count($pdfs) === 0)
                                <div class="attachment-empty">
                                    <i class="fas fa-folder-open"></i>
                                    <strong>No attachments available</strong>
                                    <span>No files were uploaded with this problem.</span>
                                </div>
                            @endif

                        </div>
                    </div>
                </section>
            </div>

            {{-- Remarks Sidebar --}}
            <aside class="show-side-column">
                <section class="show-card remarks-card">
                    <div class="show-card-header">
                        <div class="show-card-heading">
                            <span class="show-card-icon remarks-heading-icon">
                                <i class="fas fa-comment-dots"></i>
                            </span>
                            <div>
                                <h3>Remarks</h3>
                                <p>Admin notes and resolution updates</p>
                            </div>
                        </div>
                    </div>

                    <div class="show-card-body">
                        @if (filled($systemProblem->remarks))
                            <div class="remarks-content">
                                <div class="remarks-status">
                                    <i class="fas fa-check-circle"></i>
                                    Remarks available
                                </div>
                                <div class="remarks-text">
                                    {!! nl2br(e(strip_tags($systemProblem->remarks, '<b><strong><i><em><u><br><p><ul><ol><li>'))) !!}
                                </div>
                            </div>
                        @else
                            <div class="remarks-empty">
                                <div class="remarks-empty-icon">
                                    <i class="far fa-comment-alt"></i>
                                </div>
                                <strong>No remarks yet</strong>
                                <p>There are no admin notes or resolution updates for this problem.</p>
                            </div>
                        @endif

                        @role('admin')
                            @if (blank($systemProblem->remarks))
                                <button type="button" id="remarksBtn" class="show-add-remarks-btn">
                                    <i class="fas fa-plus"></i>
                                    Add Remarks
                                </button>
                            @endif
                        @endrole
                    </div>
                </section>

                <div class="show-help-card">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Problem Management</strong>
                        <p>Update the priority or add remarks to keep this report up to date.</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@stop

@section('js')
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

    <script>
        window.systemProblemShowConfig = {
            remarksUrl: @json(route('system_problems.remarks', $systemProblem->id)),
            csrfToken: @json(csrf_token())
        };
    </script>

    <script src="{{ asset('js/backend/setting_management/system_problem/show_page/system-problem-show.js') }}"></script>
@stop
