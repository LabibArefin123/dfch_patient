 <div class="row">
     {{-- Phone 1 --}}
     <div class="form-group col-md-6">
         <label for="phone_1">Mobile Phone 1</label>
         <div class="org-edit-input-icon">
             <i class="fas fa-mobile-alt"></i>

             <input type="text" name="phone_1" id="phone_1" value="{{ old('phone_1', $organization->phone_1) }}"
                 placeholder="e.g. 01XXXXXXXXX" class="form-control @error('phone_1') is-invalid @enderror">
         </div>

         @error('phone_1')
             <span class="invalid-feedback d-block">{{ $message }}</span>
         @enderror
     </div>

     {{-- Phone 2 --}}
     <div class="form-group col-md-6">
         <label for="phone_2">Mobile Phone 2</label>

         <div class="org-edit-input-icon">
             <i class="fas fa-mobile-alt"></i>

             <input type="text" name="phone_2" id="phone_2" value="{{ old('phone_2', $organization->phone_2) }}"
                 placeholder="e.g. 01XXXXXXXXX" class="form-control @error('phone_2') is-invalid @enderror">
         </div>

         @error('phone_2')
             <span class="invalid-feedback d-block">{{ $message }}</span>
         @enderror
     </div>

     {{-- Land Phone 1 --}}
     <div class="form-group col-md-6">
         <label for="land_phone_1">Land Phone 1</label>

         <div class="org-edit-input-icon">
             <i class="fas fa-phone"></i>

             <input type="text" name="land_phone_1" id="land_phone_1"
                 value="{{ old('land_phone_1', $organization->land_phone_1) }}" placeholder="e.g. 02XXXXXXXX"
                 class="form-control @error('land_phone_1') is-invalid @enderror">
         </div>

         @error('land_phone_1')
             <span class="invalid-feedback d-block">{{ $message }}</span>
         @enderror
     </div>

     {{-- Land Phone 2 --}}
     <div class="form-group col-md-6">
         <label for="land_phone_2">Land Phone 2</label>

         <div class="org-edit-input-icon">
             <i class="fas fa-phone"></i>

             <input type="text" name="land_phone_2" id="land_phone_2"
                 value="{{ old('land_phone_2', $organization->land_phone_2) }}" placeholder="e.g. 02XXXXXXXX"
                 class="form-control @error('land_phone_2') is-invalid @enderror">
         </div>

         @error('land_phone_2')
             <span class="invalid-feedback d-block">{{ $message }}</span>
         @enderror
     </div>
 </div>
