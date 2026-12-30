@extends('adminlte::page')

@section('title', 'Specialist Details')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/show_page/show_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/show_page/show_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/show_page/show_information.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/show_page/show_biography.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/show_page/show_resp.css') }}">
@stop

@section('content')
    <div class="specialist-show-header">
        <div class="specialist-show-heading">
            <div class="specialist-show-heading-icon"><i class="fas fa-user-md"></i></div>
            <div>
                <h1>Specialist Profile</h1>
                <p>View professional information and specialist biography.</p>
            </div>
        </div>
        <div class="specialist-show-actions">
            <a href="{{ route('specialists.edit', $specialist->id) }}" class="specialist-show-btn edit-btn"><i
                    class="fas fa-edit"></i> Edit Profile</a>
            <a href="{{ route('specialists.index') }}" class="specialist-show-btn back-btn"><i
                    class="fas fa-arrow-left"></i> Back to List</a>
        </div>
    </div>

    <div class="row specialist-show-layout">
        {{-- Profile Sidebar --}}
        <div class="col-lg-4">
            <div class="card specialist-profile-card">
                <div class="specialist-profile-banner">
                    <div class="profile-banner-decoration"></div>
                    <span class="profile-banner-label"><i class="fas fa-hospital-alt"></i> Medical Professional</span>
                </div>
                <div class="card-body specialist-profile-body">
                    <div class="specialist-profile-photo-wrapper">
                        <img src="{{ $photoUrl }}" alt="{{ $specialist->name }}"
                            class="specialist-profile-photo zoomable" data-bs-toggle="modal"
                            data-bs-target="#imageZoomModal" data-bs-img-src="{{ $photoUrl }}">
                    </div>
                    <div class="specialist-profile-identity">
                        <h2>{{ $specialist->name }}</h2>
                        <p>{{ $specialist->designation ?: 'Designation not specified' }}</p>
                        <span class="specialist-degree-badge"><i class="fas fa-graduation-cap"></i>
                            {{ $specialist->degree ?: 'Degree not specified' }}</span>
                    </div>
                    <div class="specialist-profile-divider"></div>
                    <div class="specialist-profile-meta">
                        <div class="profile-meta-item">
                            <div class="profile-meta-icon position-icon"><i class="fas fa-sort-numeric-up"></i></div>
                            <div>
                                <span>Display Position</span>
                                <strong>#{{ $specialist->position ?? 'N/A' }}</strong>
                            </div>
                        </div>
                        <div class="profile-meta-item">
                            <div class="profile-meta-icon status-icon"><i class="fas fa-toggle-on"></i></div>
                            <div>
                                <span>Account Status</span>
                                @if ($specialist->is_active)
                                    <strong class="profile-active-status"><span></span> Active</strong>
                                @else
                                    <strong class="profile-inactive-status"><span></span> Inactive</strong>
                                @endif
                            </div>
                        </div>
                        <div class="profile-meta-item">
                            <div class="profile-meta-icon id-icon"><i class="fas fa-fingerprint"></i></div>
                            <div>
                                <span>Specialist ID</span>
                                <strong>#{{ $specialist->id }}</strong>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('specialist-cards.show', $specialist->id) }}" class="specialist-card-link"><i
                            class="fas fa-id-card"></i> View Specialist Card <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        {{-- Right Information --}}
        <div class="col-lg-8">
            {{-- Professional Information --}}
            <div class="card specialist-information-card">
                <div class="card-header specialist-section-header">
                    <div class="specialist-section-heading">
                        <div class="section-heading-icon information-icon"><i class="fas fa-id-card"></i></div>
                        <div>
                            <h3>Professional Information</h3>
                            <p>Specialist identification and professional details.</p>
                        </div>
                    </div>
                    <span class="specialist-section-label">Profile Details</span>
                </div>
                <div class="card-body specialist-information-body">
                    <div class="specialist-information-grid">
                        <div class="specialist-information-item">
                            <span><i class="fas fa-user"></i> Full Name</span>
                            <strong>{{ $specialist->name ?: 'Not provided' }}</strong>
                        </div>
                        <div class="specialist-information-item">
                            <span><i class="fas fa-stethoscope"></i> Designation</span>
                            <strong>{{ $specialist->designation ?: 'Not provided' }}</strong>
                        </div>
                        <div class="specialist-information-item">
                            <span><i class="fas fa-graduation-cap"></i> Academic Degree</span>
                            <strong>{{ $specialist->degree ?: 'Not provided' }}</strong>
                        </div>
                        <div class="specialist-information-item">
                            <span><i class="fas fa-link"></i> Profile Slug</span>
                            <strong class="specialist-slug">{{ $specialist->slug ?: 'Not generated' }}</strong>
                        </div>
                        <div class="specialist-information-item">
                            <span><i class="fas fa-sort-numeric-up"></i> Display Position</span>
                            <strong>{{ $specialist->position ?? 'Not assigned' }}</strong>
                        </div>
                        <div class="specialist-information-item">
                            <span><i class="fas fa-toggle-on"></i> Publication Status</span>
                            @if ($specialist->is_active)
                                <strong class="information-status active">Active</strong>
                            @else
                                <strong class="information-status inactive">Inactive</strong>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Biography --}}
            <div class="card specialist-biography-card">
                <div class="card-header specialist-section-header">
                    <div class="specialist-section-heading">
                        <div class="section-heading-icon biography-icon"><i class="fas fa-file-medical-alt"></i></div>
                        <div>
                            <h3>Biography & Details</h3>
                            <p>Professional background and specialist description.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body specialist-biography-body">
                    @if (filled($specialist->details))
                        <div class="specialist-biography-content">
                            {!! $specialist->details !!}
                        </div>
                    @else
                        <div class="specialist-biography-empty">
                            <div><i class="fas fa-file-alt"></i></div>
                            <h4>No Biography Available</h4>
                            <p>Professional biography and additional details have not been added yet.</p>
                            <a href="{{ route('specialists.edit', $specialist->id) }}"><i class="fas fa-edit"></i> Add
                                Biography</a>
                        </div>
                    @endif
                </div>
            </div>
            
            {{-- Record Information --}}
            <div class="card specialist-record-card">
                <div class="card-header specialist-section-header">
                    <div class="specialist-section-heading">
                        <div class="section-heading-icon record-icon"><i class="fas fa-history"></i></div>
                        <div>
                            <h3>Record Information</h3>
                            <p>Specialist profile creation and modification history.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body specialist-record-body">
                    <div class="specialist-record-item">
                        <div class="record-icon-circle created-record"><i class="fas fa-calendar-plus"></i></div>
                        <div>
                            <span>Created At</span>
                            <strong>{{ $specialist->created_at?->format('d M Y, h:i A') ?? 'Not available' }}</strong>
                        </div>
                    </div>
                    <div class="specialist-record-item">
                        <div class="record-icon-circle updated-record"><i class="fas fa-clock"></i></div>
                        <div>
                            <span>Last Updated</span>
                            <strong>{{ $specialist->updated_at?->format('d M Y, h:i A') ?? 'Not available' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
