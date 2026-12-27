 <div class="row">
     {{-- Organization Name --}}
     <div class="form-group col-md-6">
         <label for="name">Organization Name <span class="required-star">*</span></label>
         <input type="text" name="name" id="name" value="{{ old('name', $organization->name) }}"
             placeholder="Enter organization name" class="form-control @error('name') is-invalid @enderror">

         @error('name')
             <span class="invalid-feedback">{{ $message }}</span>
         @enderror
     </div>

     {{-- Short Name --}}
     <div class="form-group col-md-6">
         <label for="organization_logo_name"> Organization Short Name <span class="required-star">*</span></label>
         <input type="text" name="organization_logo_name" id="organization_logo_name"
             value="{{ old('organization_logo_name', $organization->organization_logo_name) }}"
             placeholder="Enter short name" class="form-control @error('organization_logo_name') is-invalid @enderror">

         @error('organization_logo_name')
             <span class="invalid-feedback">{{ $message }}</span>
         @enderror
     </div>

     {{-- Location --}}
     <div class="form-group col-md-6">
         <label for="organization_location">Organization Location <span class="required-star">*</span></label>
         <input type="text" name="organization_location" id="organization_location"
             value="{{ old('organization_location', $organization->organization_location) }}"
             placeholder="Enter organization location"
             class="form-control @error('organization_location') is-invalid @enderror">

         @error('organization_location')
             <span class="invalid-feedback">{{ $message }}</span>
         @enderror
     </div>

     {{-- Slogan --}}
     <div class="form-group col-md-6">
         <label for="organization_slogan"> Organization Slogan <span class="required-star">*</span></label>
         <input type="text" name="organization_slogan" id="organization_slogan"
             value="{{ old('organization_slogan', $organization->organization_slogan) }}"
             placeholder="Enter organization slogan"
             class="form-control @error('organization_slogan') is-invalid @enderror">

         @error('organization_slogan')
             <span class="invalid-feedback">{{ $message }}</span>
         @enderror
     </div>
 </div>
