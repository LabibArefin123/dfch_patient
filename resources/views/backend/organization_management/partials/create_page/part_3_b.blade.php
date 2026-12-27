  <div class="form-group org-upload-group">
      <label for="organization_picture">
          Organization Logo <span class="required-star">*</span>
      </label>

      <div class="org-upload-wrapper">
          <div class="org-upload-icon">
              <i class="fas fa-cloud-upload-alt"></i>
          </div>

          <div class="org-upload-content">
              <input type="file" name="organization_picture" id="organization_picture" accept="image/*"
                  class="@error('organization_picture') is-invalid @enderror">

              <span class="org-upload-hint">
                  Choose an organization logo from your device.
              </span>
          </div>
      </div>

      @error('organization_picture')
          <span class="text-danger org-upload-error">{{ $message }}</span>
      @enderror

      <div id="orgLogoPreview" class="org-logo-preview" style="display: none;">
          <img id="orgPreviewImage" src="" alt="Organization Logo Preview">

          <div>
              <strong>Logo Preview</strong>
              <span>Your selected organization logo.</span>
          </div>
      </div>
  </div>
