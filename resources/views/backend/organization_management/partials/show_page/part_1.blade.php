  <div class="org-show-profile">
      <div class="org-profile-main">
          <div class="org-profile-logo">
              @if ($filePath && $fileType !== 'pdf')
                  <img src="{{ $filePath }}" alt="{{ $organization->name }} Logo">
              @elseif ($filePath && $fileType === 'pdf')
                  <div class="org-profile-pdf-icon">
                      <i class="fas fa-file-pdf"></i>
                  </div>
              @else
                  <div class="org-profile-placeholder">
                      <i class="fas fa-building"></i>
                  </div>
              @endif
          </div>

          <div class="org-profile-info">
              <span class="org-profile-label"> ORGANIZATION PROFILE</span>
              <h4>{{ $organization->name }}</h4>
              <div class="org-profile-meta">
                  @if ($organization->organization_logo_name)
                      <span>
                          <i class="fas fa-tag"></i>
                          {{ $organization->organization_logo_name }}
                      </span>
                  @endif

                  @if ($organization->organization_location)
                      <span>
                          <i class="fas fa-map-marker-alt"></i>
                          {{ $organization->organization_location }}
                      </span>
                  @endif
              </div>

              @if ($organization->organization_slogan)
                  <p class="org-profile-slogan"> "{{ $organization->organization_slogan }}" </p>
              @endif
          </div>
      </div>

      <div class="org-profile-status">
          <span class="org-status-dot"></span>
          Organization Record
      </div>
  </div>
