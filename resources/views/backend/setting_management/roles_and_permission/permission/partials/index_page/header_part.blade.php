
<div class="permission-page-header">

    <div class="permission-header-content">

        <div class="permission-header-icon">
            <i class="fas fa-shield-alt"></i>
        </div>

        <div class="permission-header-text">
            <h1>Permissions Management</h1>
            <p>
                Manage application permissions, access rules, and authorization.
            </p>
        </div>

    </div>

    @if (auth()->check() && auth()->user()->hasRole('admin'))
        <button
            type="button"
            id="delete-selected"
            class="btn btn-danger permission-delete-selected d-none"
            disabled
        >
            <i class="fas fa-trash-alt me-2"></i>
            Delete Selected
            <span id="selectedPermissionRowsCount" class="permission-delete-count">0</span>
        </button>
    @endif

</div>
