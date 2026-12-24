  <div class="maintenance-control-card">
      <div class="maintenance-control-header">
          <div class="maintenance-control-heading">
              <div class="maintenance-control-icon">
                  <i class="fas fa-power-off"></i>
              </div>

              <div>
                  <h5>Website Availability</h5>
                  <p>Control public access to your website.</p>
              </div>
          </div>

          <span class="maintenance-config-label">
              PRIMARY CONTROL
          </span>
      </div>

      <div class="maintenance-toggle-area">
          <div class="maintenance-toggle-information">
              <span class="maintenance-toggle-label">
                  {{ $maintenanceEnabled ? 'Maintenance Mode Enabled' : 'Maintenance Mode Disabled' }}
              </span>

              <p id="maintenanceToggleDescription">
                  {{ $maintenanceEnabled
                      ? 'Your website is currently operating in maintenance mode.'
                      : 'Your website is currently available to visitors.' }}
              </p>
          </div>

          <label class="maintenance-switch" for="maintenanceSwitch">
              <input type="checkbox" id="maintenanceSwitch" name="is_maintenance" value="1"
                  {{ $maintenanceEnabled ? 'checked' : '' }}>

              <span class="maintenance-switch-track">
                  <span class="maintenance-switch-thumb"></span>
              </span>
          </label>
      </div>

      <div class="maintenance-current-state">
          <div class="maintenance-state-indicator">
              <span
                  class="maintenance-state-dot {{ $maintenanceEnabled ? 'state-dot-active' : 'state-dot-live' }}"></span>

              <span id="maintenanceStateText">
                  {{ $maintenanceEnabled ? 'SYSTEM IN MAINTENANCE' : 'SYSTEM OPERATIONAL' }}
              </span>
          </div>

          <span class="maintenance-state-caption">
              {{ $maintenanceEnabled ? 'Public access restricted' : 'Public access available' }}
          </span>
      </div>
  </div>
