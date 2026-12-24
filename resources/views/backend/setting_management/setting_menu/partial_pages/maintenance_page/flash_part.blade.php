@if (session('success'))
    <div class="maintenance-alert maintenance-alert-success">
        <i class="fas fa-check-circle"></i>
        <div>
            <strong>Settings Updated</strong>
            <p>{{ session('success') }}</p>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="maintenance-alert maintenance-alert-danger">
        <i class="fas fa-exclamation-circle"></i>
        <div>
            <strong>Operation Failed</strong>
            <p>{{ session('error') }}</p>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="maintenance-alert maintenance-alert-danger">
        <i class="fas fa-exclamation-triangle"></i>
        <div>
            <strong>Please Check Your Input</strong>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    </div>
@endif
