  <div class="org-edit-section">
      <div class="org-edit-logo-layout">
          {{-- Current Logo --}}
          <div class="org-current-logo">
              <div class="org-logo-label">
                  <i class="fas fa-image"></i>
                  Current Organization Logo
              </div>

              <div class="org-current-logo-preview">
                  @if ($filePath)
                      <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer" class="org-current-logo-link">
                          <img src="{{ $filePath }}" alt="Current Organization Logo">
                      </a>

                      <div class="org-logo-info">
                          <strong>Logo Available</strong>
                          <span class="org-file-status found">
                              <i class="fas fa-check-circle"></i>
                              File found
                          </span>

                          <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer">
                              View full logo
                              <i class="fas fa-external-link-alt"></i>
                          </a>
                      </div>
                  @else
                      <div class="org-no-logo">
                          <i class="fas fa-image"></i>
                      </div>

                      <div class="org-logo-info">
                          <strong>Logo Unavailable</strong>
                          <span class="org-file-status missing">
                              <i class="fas fa-exclamation-circle"></i>
                              File not found
                          </span>
                      </div>
                  @endif
              </div>
          </div>

          {{-- Replace Logo --}}
          <div class="org-replace-logo">
              <label for="organization_picture">
                  Replace Organization Logo
              </label>

              <div class="org-edit-upload-wrapper">
                  <div class="org-edit-upload-icon">
                      <i class="fas fa-cloud-upload-alt"></i>
                  </div>

                  <div class="org-edit-upload-content">
                      <input type="file" name="organization_picture" id="organization_picture"
                          accept=".jpg,.jpeg,.png,.webp,.pdf"
                          class="@error('organization_picture') is-invalid @enderror">

                      <span> Select a new logo only if you want to replace the current one.</span>
                  </div>
              </div>

              @error('organization_picture')
                  <span class="text-danger org-edit-upload-error">
                      {{ $message }}
                  </span>
              @enderror

              {{-- New Logo Preview --}}
              <div id="orgNewLogoPreview" class="org-new-logo-preview" style="display: none;">
                  <img id="orgNewPreviewImage" src="" alt="New Organization Logo Preview">
                  <div>
                      <strong>New Logo Selected</strong>
                      <span id="orgNewLogoName"></span>
                  </div>
              </div>

              <p class="org-edit-upload-note">
                  <i class="fas fa-info-circle"></i>
                  Leave empty to keep the existing logo.
              </p>
          </div>
      </div>
  </div>
