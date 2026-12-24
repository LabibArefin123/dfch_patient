  @role('admin')
      <div class="twofa-admin-section">
          <div class="twofa-admin-heading">
              <div>
                  <i class="fas fa-user-cog"></i>
                  Administrative Verification Information
              </div>

              <span>Admin Only</span>
          </div>

          <div class="twofa-admin-grid">

              <div class="twofa-admin-item">
                  <span>Verification Code</span>
                  <strong>
                      {{ $user->two_factor_code ?? 'N/A' }}
                  </strong>
              </div>

              <div class="twofa-admin-item">
                  <span>Code Expiration</span>
                  <strong>
                      {{ $user->two_factor_expires_at
                          ? \Carbon\Carbon::parse($user->two_factor_expires_at)->format('d F Y, h:i A')
                          : 'N/A' }}
                  </strong>
              </div>

              <div class="twofa-admin-item">
                  <span>Authentication</span>
                  <strong>{{ $twoFactorEnabled ? 'Enabled' : 'Disabled' }}</strong>
              </div>

              <div class="twofa-admin-item">
                  <span>Verification</span>
                  <strong>{{ $twoFactorVerified ? 'Completed' : 'Pending' }}</strong>
              </div>
          </div>
      </div>
  @endrole
