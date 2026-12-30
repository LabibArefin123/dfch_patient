  <div class="specialist-summary-grid">
      <div class="specialist-summary-card total-card">
          <div class="summary-card-content">
              <span class="summary-label">Total Specialists</span>
              <h3>{{ $specialists->total() }}</h3>
              <span class="summary-description">Registered specialists</span>
          </div>

          <div class="summary-icon">
              <i class="fas fa-user-md"></i>
          </div>
      </div>

      <div class="specialist-summary-card active-card">
          <div class="summary-card-content">
              <span class="summary-label">Active Specialists</span>
              <h3>{{ $specialists->where('is_active', true)->count() }}</h3>
              <span class="summary-description">Currently active</span>
          </div>

          <div class="summary-icon">
              <i class="fas fa-user-check"></i>
          </div>
      </div>

      <div class="specialist-summary-card inactive-card">
          <div class="summary-card-content">
              <span class="summary-label">Inactive Specialists</span>
              <h3>{{ $specialists->where('is_active', false)->count() }}</h3>
              <span class="summary-description">Currently inactive</span>
          </div>

          <div class="summary-icon">
              <i class="fas fa-user-clock"></i>
          </div>
      </div>
  </div>
