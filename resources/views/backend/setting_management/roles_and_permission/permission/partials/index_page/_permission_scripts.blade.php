{{-- ==========================================
    Permission Scripts & Dependencies
========================================== --}}

{{-- Toastr CSS --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


{{-- ==========================================
    Existing Permissions Data
========================================== --}}

<script>
    window.existingPermissions = @json(\Spatie\Permission\Models\Permission::pluck('name'));

    window.permissionBulkDeleteUrl = @json(route('permissions.deleteSelected'));

    window.permissionCsrfToken = @json(csrf_token());
</script>


{{-- ==========================================
    Toastr JS
========================================== --}}

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

