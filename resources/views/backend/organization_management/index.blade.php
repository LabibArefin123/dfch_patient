
@extends('adminlte::page')

@section('title', 'Organizations')

@section('adminlte_css')
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_overview.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_actions.css') }}">
    <link rel="stylesheet" href="{{ asset('css/backend/organization_page/index_page/org_resp.css') }}">
@stop

@section('content_header')
    <div class="org-page-header">
        <div class="org-header-content">
            <div class="org-header-icon">
                <i class="fas fa-building"></i>
            </div>

            <div>
                <h1 class="org-page-title">Organizations</h1>
                <p class="org-page-subtitle">
                    Manage your organization profiles, logos and contact information.
                </p>
            </div>
        </div>

        <a href="{{ route('organizations.create') }}" class="org-add-btn">
            <i class="fas fa-plus"></i>
            <span>Add Organization</span>
        </a>
    </div>
@stop

@section('content')

    <div class="org-overview">
        <div class="org-overview-card">
            <div class="org-overview-icon org-icon-blue">
                <i class="fas fa-building"></i>
            </div>
            <div>
                <span class="org-overview-label">Total Organizations</span>
                <h3>{{ $organizations->total() }}</h3>
            </div>
        </div>

        <div class="org-overview-card">
            <div class="org-overview-icon org-icon-green">
                <i class="fas fa-image"></i>
            </div>
            <div>
                <span class="org-overview-label">Organizations with Logos</span>
                <h3>{{ $organizations->getCollection()->whereNotNull('logo_url')->count() }}</h3>
            </div>
        </div>

        <div class="org-overview-card">
            <div class="org-overview-icon org-icon-orange">
                <i class="fas fa-file-pdf"></i>
            </div>
            <div>
                <span class="org-overview-label">PDF Documents</span>
                <h3>{{ $organizations->getCollection()->where('logo_type', 'pdf')->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="org-main-card">

        <div class="org-card-header">
            <div>
                <h5>
                    <i class="fas fa-list-ul"></i>
                    Organization Directory
                </h5>
                <p>View and manage all registered organizations.</p>
            </div>

            <div class="org-record-count">
                <i class="fas fa-database"></i>
                {{ $organizations->total() }} Records
            </div>
        </div>

        <div class="org-table-wrapper">
            <table class="table org-table text-nowrap" id="dataTables">
                <thead>
                    <tr>
                        <th class="text-center">SL</th>
                        <th class="text-center">Logo</th>
                        <th>Logo Name</th>
                        <th>Organization</th>
                        <th>Phone 1</th>
                        <th>Phone 2</th>
                        <th>Land Phone 1</th>
                        <th>Land Phone 2</th>
                        <th>Location</th>
                        <th>Slogan</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($organizations as $organization)
                        <tr>
                            <td class="text-center org-sl">
                                {{ $organizations->firstItem() + $loop->index }}
                            </td>

                            <td class="text-center">
                                @if ($organization->logo_url)
                                    @if ($organization->logo_type === 'pdf')
                                        <a href="{{ $organization->logo_url }}"
                                            target="_blank"
                                            class="org-pdf-link">
                                            <i class="fas fa-file-pdf"></i>
                                            PDF
                                        </a>
                                    @else
                                        <a href="{{ $organization->logo_url }}"
                                            target="_blank"
                                            class="org-logo-link">
                                            <img src="{{ $organization->logo_url }}"
                                                alt="{{ $organization->name }} Logo"
                                                class="org-logo">
                                        </a>
                                    @endif
                                @else
                                    <span class="org-no-file">
                                        <i class="fas fa-image"></i>
                                        No File
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="org-logo-name">
                                    {{ $organization->organization_logo_name ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <div class="org-name-cell">
                                    <span class="org-name">
                                        {{ $organization->name }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="org-contact">
                                    <i class="fas fa-phone-alt"></i>
                                    {{ $organization->phone_1 ?: '—' }}
                                </span>
                            </td>

                            <td>{{ $organization->phone_2 ?: '—' }}</td>

                            <td>{{ $organization->land_phone_1 ?: '—' }}</td>

                            <td>{{ $organization->land_phone_2 ?: '—' }}</td>

                            <td>
                                <span class="org-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $organization->organization_location ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="org-slogan">
                                    {{ $organization->organization_slogan ?: '—' }}
                                </span>
                            </td>

                            <td>
                                <div class="org-actions">
                                    <a href="{{ route('organizations.show', $organization->id) }}"
                                        class="org-action-btn org-show-btn"
                                        title="View Organization">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('organizations.edit', $organization->id) }}"
                                        class="org-action-btn org-edit-btn"
                                        title="Edit Organization">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('organizations.destroy', $organization->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this organization?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="org-action-btn org-delete-btn"
                                            title="Delete Organization">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">
                                <div class="org-empty-state">
                                    <div class="org-empty-icon">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <h5>No Organizations Found</h5>
                                    <p>Start by adding your first organization.</p>

                                    <a href="{{ route('organizations.create') }}"
                                        class="org-add-btn">
                                        <i class="fas fa-plus"></i>
                                        Add Organization
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($organizations->hasPages())
            <div class="org-pagination">
                <div class="org-pagination-info">
                    Showing {{ $organizations->firstItem() }} to
                    {{ $organizations->lastItem() }} of
                    {{ $organizations->total() }} organizations
                </div>

                {{ $organizations->links() }}
            </div>
        @endif

    </div>

@stop
