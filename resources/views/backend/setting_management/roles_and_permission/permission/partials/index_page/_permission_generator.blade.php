{{-- Smart Permission Generator --}}
<div class="card permission-generator-card mb-4">

    <div class="card-header bg-white border-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h5 class="mb-1 fw-bold">
                    <i class="fas fa-magic text-primary me-1"></i>
                    Smart Permission Generator
                </h5>

                <small class="text-muted">
                    Generate resource permissions or individual route permissions.
                </small>
            </div>

            <div class="permission-counter-badge">
                <span id="permissionSelectedCount">0</span>
                Selected
            </div>

        </div>
    </div>

    <div class="card-body">

        <div class="form-group">
            <label for="permissionResourceInput" class="fw-semibold">
                Resource / Route Permission
            </label>

            <div class="permission-generator-input-group">
                <input type="text" id="permissionResourceInput" class="form-control permission-input"
                    placeholder="Example: carriers or settings.dev_timer" autocomplete="off">

                <button type="button" id="generatePermissionsBtn" class="btn btn-primary generate-permissions-btn"
                    data-bs-toggle="modal" data-bs-target="#permissionGeneratorModal">
                    <i class="fas fa-wand-magic-sparkles me-1"></i>
                    Generate
                </button>
            </div>

            <small class="text-muted d-block mt-2">
                Enter a plural resource name (e.g. carriers) or an exact
                route permission (e.g. settings.dev_timer).
            </small>
        </div>

        {{-- Selected Permissions --}}
        <div id="selectedPermissionWrapper" class="selected-permission-wrapper mt-4">
        </div>

    </div>

    <div class="card-footer bg-white border-0 text-end">

        <button type="button" id="saveAllPermissions" class="btn btn-primary save-final-btn d-none">
            <i class="fas fa-save me-1"></i>
            Save Permissions
        </button>

    </div>

</div>

{{-- Hidden Permission Save Form --}}
<form method="POST" action="{{ route('permissions.store') }}" id="permissionSaveForm">
    @csrf
    <div id="generatedPermissionInputs"></div>
</form>
