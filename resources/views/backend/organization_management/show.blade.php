@extends('adminlte::page')

@section('title', 'Organization Information')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_media.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="org-show-page">
        {{-- Page Header --}}
        <div class="org-show-header">
            <div class="org-show-heading">
                <div class="org-show-heading-icon">
                    <i class="fas fa-building"></i>
                </div>

                <div>
                    <h3>Organization Details</h3>
                    <p>View organization profile, contact information and branding.</p>
                </div>
            </div>

            <div class="org-show-header-actions">
                <a href="{{ route('organizations.index') }}" class="org-show-back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Back to Organizations
                </a>

                <a href="{{ route('organizations.edit', $organization->id) }}" class="org-show-edit-btn">
                    <i class="fas fa-edit"></i>
                    Edit Organization
                </a>
            </div>
        </div>

        {{-- Organization Profile --}}
        <div class="org-show-profile">
            <div class="org-profile-main">
                <div class="org-profile-logo">
                    @if ($filePath && $fileType !== 'pdf')
                        <img src="{{ $filePath }}" alt="{{ $organization->name }} Logo">
                    @elseif ($filePath && $fileType === 'pdf')
                        <div class="org-profile-pdf-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                    @else
                        <div class="org-profile-placeholder">
                            <i class="fas fa-building"></i>
                        </div>
                    @endif
                </div>

                <div class="org-profile-info">
                    <span class="org-profile-label"> ORGANIZATION PROFILE</span>
                    <h4>{{ $organization->name }}</h4>
                    <div class="org-profile-meta">
                        @if ($organization->organization_logo_name)
                            <span>
                                <i class="fas fa-tag"></i>
                                {{ $organization->organization_logo_name }}
                            </span>
                        @endif

                        @if ($organization->organization_location)
                            <span>
                                <i class="fas fa-map-marker-alt"></i>
                                {{ $organization->organization_location }}
                            </span>
                        @endif
                    </div>

                    @if ($organization->organization_slogan)
                        <p class="org-profile-slogan"> "{{ $organization->organization_slogan }}" </p>
                    @endif
                </div>
            </div>

            <div class="org-profile-status">
                <span class="org-status-dot"></span>
                Organization Record
            </div>
        </div>

        {{-- Main Details --}}
        <div class="row org-show-content">
            {{-- Basic Information --}}
            <div class="col-lg-7 mb-3">
                <div class="org-show-card h-100">
                    <div class="org-show-card-header">
                        <div class="org-show-card-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>

                        <div>
                            <h5>Basic Information</h5>
                            <p>Organization identity and general information.</p>
                        </div>
                    </div>

                    <div class="org-show-card-body">
                        <div class="org-detail-grid">
                            {{-- Organization Name --}}
                            <div class="org-detail-item">
                                <span class="org-detail-label">
                                    <i class="fas fa-building"></i>
                                    Organization Name
                                </span>

                                <strong>{{ $organization->name ?: 'Not provided' }}</strong>
                            </div>

                            {{-- Short Name --}}
                            <div class="org-detail-item">
                                <span class="org-detail-label">
                                    <i class="fas fa-signature"></i>
                                    Organization Short Name
                                </span>

                                <strong>
                                    {{ $organization->organization_logo_name ?: 'Not provided' }}
                                </strong>
                            </div>

                            {{-- Slogan --}}
                            <div class="org-detail-item">
                                <span class="org-detail-label">
                                    <i class="fas fa-quote-left"></i>
                                    Organization Slogan
                                </span>

                                <strong>
                                    {{ $organization->organization_slogan ?: 'Not provided' }}
                                </strong>
                            </div>

                            {{-- Location --}}
                            <div class="org-detail-item">
                                <span class="org-detail-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Organization Location
                                </span>

                                <strong>
                                    {{ $organization->organization_location ?: 'Not provided' }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Information --}}
            <div class="col-lg-5 mb-3">
                <div class="org-show-card h-100">
                    <div class="org-show-card-header">
                        <div class="org-show-card-icon contact">
                            <i class="fas fa-address-book"></i>
                        </div>

                        <div>
                            <h5>Contact Information</h5>
                            <p>Organization phone and contact numbers.</p>
                        </div>
                    </div>

                    <div class="org-show-card-body">
                        <div class="org-contact-list">
                            {{-- Mobile Phone 1 --}}
                            <div class="org-contact-item">
                                <div class="org-contact-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>

                                <div class="org-contact-info">
                                    <span>Mobile Phone 1</span>
                                    <strong>{{ $organization->phone_1 ?: 'Not provided' }}</strong>
                                </div>
                            </div>

                            {{-- Mobile Phone 2 --}}
                            <div class="org-contact-item">
                                <div class="org-contact-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>

                                <div class="org-contact-info">
                                    <span>Mobile Phone 2</span>
                                    <strong>{{ $organization->phone_2 ?: 'Not provided' }}</strong>
                                </div>
                            </div>

                            {{-- Land Phone 1 --}}
                            <div class="org-contact-item">
                                <div class="org-contact-icon landline">
                                    <i class="fas fa-phone"></i>
                                </div>

                                <div class="org-contact-info">
                                    <span>Land Phone 1</span>
                                    <strong>{{ $organization->land_phone_1 ?: 'Not provided' }}</strong>
                                </div>
                            </div>

                            {{-- Land Phone 2 --}}
                            <div class="org-contact-item">
                                <div class="org-contact-icon landline">
                                    <i class="fas fa-phone"></i>
                                </div>

                                <div class="org-contact-info">
                                    <span>Land Phone 2</span>
                                    <strong>{{ $organization->land_phone_2 ?: 'Not provided' }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Organization Media --}}
        <div class="org-show-card org-media-card">
            <div class="org-show-card-header">
                <div class="org-show-card-icon media">
                    <i class="fas fa-image"></i>
                </div>

                <div>
                    <h5>Organization Branding</h5>
                    <p>Official organization logo and uploaded file information.</p>
                </div>
            </div>

            <div class="org-show-card-body">
                @if ($filePath)
                    <div class="org-media-content">
                        <div class="org-media-preview">
                            @if ($fileType === 'pdf')
                                <div class="org-media-pdf">
                                    <i class="fas fa-file-pdf"></i>
                                    <span>PDF Document</span>
                                </div>
                            @else
                                <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer"
                                    class="org-media-image-link">

                                    <img src="{{ $filePath }}" alt="Organization Logo">
                                </a>
                            @endif
                        </div>

                        <div class="org-media-info">
                            <span class="org-media-status">
                                <i class="fas fa-check-circle"></i>
                                File Available
                            </span>

                            <h6>Organization Logo</h6>
                            <p> Official branding file associated with this organization. </p>
                            <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer"
                                class="org-media-view-btn">

                                <i class="fas fa-external-link-alt"></i>
                                {{ $fileType === 'pdf' ? 'View PDF Document' : 'View Full Logo' }}
                            </a>
                        </div>
                    </div>
                @else
                    <div class="org-media-empty">
                        <div class="org-media-empty-icon">
                            <i class="fas fa-image"></i>
                        </div>

                        <div>
                            <h6>No Organization File Available</h6>
                            <p>
                                No logo or document could be found for this organization.
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@stop
