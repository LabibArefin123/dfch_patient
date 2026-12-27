  <div class="org-show-card org-media-card">
      <div class="org-show-card-header">
          <div class="org-show-card-icon media">
              <i class="fas fa-image"></i>
          </div>

          <div>
              <h5>Organization Branding</h5>
              <p>Official organization logo and uploaded file information.</p>
          </div>
      </div>

      <div class="org-show-card-body">
          @if ($filePath)
              <div class="org-media-content">
                  <div class="org-media-preview">
                      @if ($fileType === 'pdf')
                          <div class="org-media-pdf">
                              <i class="fas fa-file-pdf"></i>
                              <span>PDF Document</span>
                          </div>
                      @else
                          <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer"
                              class="org-media-image-link">
                              <img src="{{ $filePath }}" alt="Organization Logo">
                          </a>
                      @endif
                  </div>

                  <div class="org-media-info">
                      <span class="org-media-status">
                          <i class="fas fa-check-circle"></i>
                          File Available
                      </span>

                      <h6>Organization Logo</h6>
                      <p> Official branding file associated with this organization. </p>
                      <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer"
                          class="org-media-view-btn">

                          <i class="fas fa-external-link-alt"></i>
                          {{ $fileType === 'pdf' ? 'View PDF Document' : 'View Full Logo' }}
                      </a>
                  </div>
              </div>
          @else
              <div class="org-media-empty">
                  <div class="org-media-empty-icon">
                      <i class="fas fa-image"></i>
                  </div>

                  <div>
                      <h6>No Organization File Available</h6>
                      <p>
                          No logo or document could be found for this organization.
                      </p>
                  </div>
              </div>
          @endif
      </div>
  </div>
