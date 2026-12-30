@extends('adminlte::page')

@section('title', 'Specialists Information')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/index_page/index_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/index_page/index_summary.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/index_page/index_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/index_page/index_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/specialist_page/index_page/index_resp.css') }}">
@stop

@section('content')

    {{-- Page Header --}}
    <div class="specialist-page-header">
        <div class="specialist-header-content">
            <div class="specialist-header-icon">
                <i class="fas fa-user-md"></i>
            </div>

            <div>
                <h1>Specialist Management</h1>
                <p>Manage hospital specialists, professional profiles and information.</p>
            </div>
        </div>

        <div class="specialist-header-actions">
            <a href="{{ route('specialists.create') }}" class="specialist-add-btn">
                <i class="fas fa-plus"></i>
                <span>Add Specialist</span>
            </a>
        </div>
    </div>

    {{-- Summary Section --}}
    <div class="specialist-summary-grid">

        <div class="specialist-summary-card total-card">
            <div class="summary-card-content">
                <span class="summary-label">Total Specialists</span>
                <h3>{{ $specialists->total() }}</h3>
                <span class="summary-description">Registered specialists</span>
            </div>

            <div class="summary-icon">
                <i class="fas fa-user-md"></i>
            </div>
        </div>

        <div class="specialist-summary-card active-card">
            <div class="summary-card-content">
                <span class="summary-label">Active Specialists</span>
                <h3>{{ $specialists->where('is_active', true)->count() }}</h3>
                <span class="summary-description">Currently active</span>
            </div>

            <div class="summary-icon">
                <i class="fas fa-user-check"></i>
            </div>
        </div>

        <div class="specialist-summary-card inactive-card">
            <div class="summary-card-content">
                <span class="summary-label">Inactive Specialists</span>
                <h3>{{ $specialists->where('is_active', false)->count() }}</h3>
                <span class="summary-description">Currently inactive</span>
            </div>

            <div class="summary-icon">
                <i class="fas fa-user-clock"></i>
            </div>
        </div>

    </div>

    {{-- Specialist Table Card --}}
    <div class="card specialist-table-card">

        <div class="card-header specialist-table-header">

            <div class="specialist-table-heading">
                <div class="table-heading-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>

                <div>
                    <h3>Hospital Specialists</h3>
                    <p>View and manage registered medical professionals.</p>
                </div>
            </div>

            <div class="specialist-table-count">
                <i class="fas fa-users"></i>
                <span>{{ $specialists->total() }} Specialists</span>
            </div>

        </div>

        <div class="card-body specialist-table-body">

            <div class="table-responsive">

                <table class="table specialist-table text-nowrap" id="dataTables">

                    <thead>
                        <tr>
                            <th class="text-center">SL</th>
                            <th class="text-center">Photo</th>
                            <th>Specialist Information</th>
                            <th>Designation</th>
                            <th>Academic Degree</th>
                            <th class="text-center">Position</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($specialists as $specialist)
                            @php
                                $photoPath = null;

                                if ($specialist->photo) {
                                    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                                        $path = public_path(
                                            'uploads/images/welcome_page/doctors/' . $specialist->photo . '.' . $ext,
                                        );

                                        if (file_exists($path)) {
                                            $photoPath = asset(
                                                'uploads/images/welcome_page/doctors/' .
                                                    $specialist->photo .
                                                    '.' .
                                                    $ext,
                                            );

                                            break;
                                        }
                                    }

                                    if (!$photoPath) {
                                        $directPath = public_path(
                                            'uploads/images/welcome_page/doctors/' . $specialist->photo,
                                        );

                                        if (file_exists($directPath)) {
                                            $photoPath = asset(
                                                'uploads/images/welcome_page/doctors/' . $specialist->photo,
                                            );
                                        }
                                    }
                                }

                                $image = $photoPath ?: asset('uploads/images/default.jpg');
                            @endphp

                            <tr>

                                {{-- Serial --}}
                                <td class="text-center specialist-serial">
                                    {{ $loop->iteration}}
                                </td>

                                {{-- Photo --}}
                                <td class="text-center">
                                    <div class="specialist-photo-wrapper">

                                        <img src="{{ $image }}" alt="{{ $specialist->name }}"
                                            class="specialist-photo zoomable" loading="lazy" data-bs-toggle="modal"
                                            data-bs-target="#imageZoomModal" data-bs-img-src="{{ $image }}">

                                    </div>
                                </td>

                                {{-- Name --}}
                                <td>
                                    <div class="specialist-info">

                                        <span class="specialist-name">
                                            {{ $specialist->name }}
                                        </span>

                                        <span class="specialist-subtitle">
                                            <i class="fas fa-user-md"></i>
                                            Medical Specialist
                                        </span>

                                    </div>
                                </td>

                                {{-- Designation --}}
                                <td>
                                    <span class="specialist-designation">
                                        {{ $specialist->designation ?: 'Not specified' }}
                                    </span>
                                </td>

                                {{-- Degree --}}
                                <td>
                                    <span class="specialist-degree">
                                        <i class="fas fa-graduation-cap"></i>
                                        {{ $specialist->degree ?: 'Not specified' }}
                                    </span>
                                </td>

                                {{-- Position --}}
                                <td class="text-center">
                                    <span class="specialist-position">
                                        {{ $specialist->position ?? 'N/A' }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="text-center">

                                    @if ($specialist->is_active)
                                        <span class="specialist-status active">
                                            <span class="status-indicator"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="specialist-status inactive">
                                            <span class="status-indicator"></span>
                                            Inactive
                                        </span>
                                    @endif

                                </td>

                                {{-- Actions --}}
                                <td class="text-center">

                                    <div class="specialist-action-grid">

                                        <a href="{{ route('specialists.show', $specialist->id) }}"
                                            class="specialist-action-btn btn-profile" title="View Specialist Profile">

                                            <i class="fas fa-user-md"></i>
                                            <span>Profile</span>

                                        </a>

                                        <a href="{{ route('specialist-cards.show', $specialist->id) }}"
                                            class="specialist-action-btn btn-card" title="View Specialist Card">

                                            <i class="fas fa-id-card"></i>
                                            <span>Card</span>

                                        </a>

                                        <a href="{{ route('specialists.edit', $specialist->id) }}"
                                            class="specialist-action-btn btn-edit" title="Edit Specialist">

                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>

                                        </a>

                                        <form action="{{ route('specialists.destroy', $specialist->id) }}" method="POST"
                                            class="specialist-action-form">

                                            @csrf
                                            @method('DELETE')

                                            <button type="button" class="specialist-action-btn btn-delete"
                                                title="Delete Specialist"
                                                onclick="triggerDeleteModal('{{ route('specialists.destroy', $specialist->id) }}')">

                                                <i class="fas fa-trash-alt"></i>
                                                <span>Delete</span>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">

                                    <div class="specialist-empty-state">

                                        <div class="empty-state-icon">
                                            <i class="fas fa-user-md"></i>
                                        </div>

                                        <h4>No Specialists Found</h4>

                                        <p>
                                            There are currently no registered specialists.
                                            Add a specialist to get started.
                                        </p>

                                        <a href="{{ route('specialists.create') }}" class="specialist-add-btn">

                                            <i class="fas fa-plus"></i>
                                            Add Specialist

                                        </a>

                                    </div>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if ($specialists->hasPages())
            <div class="card-footer specialist-table-footer">
                {{ $specialists->links() }}
            </div>
        @endif

    </div>

@stop
