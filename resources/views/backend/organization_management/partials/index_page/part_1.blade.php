  <div class="org-overview">
      <div class="org-overview-card">
          <div class="org-overview-icon org-icon-blue">
              <i class="fas fa-building"></i>
          </div>
          <div>
              <span class="org-overview-label">Total Organizations</span>
              <h3>{{ $organizations->total() }}</h3>
          </div>
      </div>

      <div class="org-overview-card">
          <div class="org-overview-icon org-icon-green">
              <i class="fas fa-image"></i>
          </div>
          <div>
              <span class="org-overview-label">Organizations with Logos</span>
              <h3>{{ $organizations->getCollection()->whereNotNull('logo_url')->count() }}</h3>
          </div>
      </div>

      <div class="org-overview-card">
          <div class="org-overview-icon org-icon-orange">
              <i class="fas fa-file-pdf"></i>
          </div>
          <div>
              <span class="org-overview-label">PDF Documents</span>
              <h3>{{ $organizations->getCollection()->where('logo_type', 'pdf')->count() }}</h3>
          </div>
      </div>
  </div>
