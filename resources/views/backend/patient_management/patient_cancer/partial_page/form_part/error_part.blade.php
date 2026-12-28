@if ($errors->any())
    <div class="cancer-validation-alert">
        <div class="cancer-alert-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>

        <div class="cancer-alert-content">
            <h5>Please check the following errors</h5>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
