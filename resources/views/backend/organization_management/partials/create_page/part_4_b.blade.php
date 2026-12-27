<div class="row">
    {{-- Phone 1 --}}
    <div class="form-group col-md-6">
        <label for="phone_1">Phone 1</label>

        <div class="org-input-icon">
            <i class="fas fa-mobile-alt"></i>

            <input type="text" name="phone_1" id="phone_1" value="{{ old('phone_1') }}"
                placeholder="Enter primary phone number" class="form-control @error('phone_1') is-invalid @enderror">
        </div>

        @error('phone_1')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
    </div>

    {{-- Phone 2 --}}
    <div class="form-group col-md-6">
        <label for="phone_2">Phone 2</label>

        <div class="org-input-icon">
            <i class="fas fa-mobile-alt"></i>

            <input type="text" name="phone_2" id="phone_2" value="{{ old('phone_2') }}"
                placeholder="Enter secondary phone number" class="form-control @error('phone_2') is-invalid @enderror">
        </div>

        @error('phone_2')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
    </div>

    {{-- Land Phone 1 --}}
    <div class="form-group col-md-6">
        <label for="land_phone_1">Land Phone 1</label>

        <div class="org-input-icon">
            <i class="fas fa-phone"></i>

            <input type="text" name="land_phone_1" id="land_phone_1" value="{{ old('land_phone_1') }}"
                placeholder="Enter primary landline" class="form-control @error('land_phone_1') is-invalid @enderror">
        </div>

        @error('land_phone_1')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
    </div>

    {{-- Land Phone 2 --}}
    <div class="form-group col-md-6">
        <label for="land_phone_2">Land Phone 2</label>

        <div class="org-input-icon">
            <i class="fas fa-phone"></i>

            <input type="text" name="land_phone_2" id="land_phone_2" value="{{ old('land_phone_2') }}"
                placeholder="Enter secondary landline" class="form-control @error('land_phone_2') is-invalid @enderror">
        </div>

        @error('land_phone_2')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
    </div>
</div>
