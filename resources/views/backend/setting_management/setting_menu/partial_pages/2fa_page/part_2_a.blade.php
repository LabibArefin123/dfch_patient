  <div class="twofa-card-header">
      <div class="twofa-card-heading">
          <div class="twofa-card-heading-icon">
              <i class="fas fa-fingerprint"></i>
          </div>

          <div>
              <h5>Account Authentication Settings</h5>
              <p>Manage your additional account security.</p>
          </div>
      </div>

      <span class="twofa-header-status {{ $twoFactorEnabled ? 'status-enabled' : 'status-disabled' }}">
          <span></span>
          {{ $twoFactorEnabled ? 'Enabled' : 'Disabled' }}
      </span>
  </div>
