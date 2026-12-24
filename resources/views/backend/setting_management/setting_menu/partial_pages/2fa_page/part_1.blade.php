 <div class="twofa-overview">
     <div class="twofa-overview-card">
         <div class="twofa-overview-icon twofa-icon-blue">
             <i class="fas fa-user-shield"></i>
         </div>

         <div>
             <span>Security Feature</span>
             <h4>Two-Factor Auth</h4>
             <small>Additional account protection</small>
         </div>
     </div>

     <div class="twofa-overview-card">
         <div class="twofa-overview-icon {{ $twoFactorEnabled ? 'twofa-icon-green' : 'twofa-icon-orange' }}">
             <i class="fas {{ $twoFactorEnabled ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
         </div>

         <div>
             <span>Authentication Status</span>
             <h4>{{ $twoFactorEnabled ? 'Enabled' : 'Disabled' }}</h4>
             <small>{{ $twoFactorEnabled ? 'Security feature activated' : 'Additional protection inactive' }}</small>
         </div>
     </div>

     <div class="twofa-overview-card">
         <div class="twofa-overview-icon {{ $twoFactorVerified ? 'twofa-icon-green' : 'twofa-icon-orange' }}">
             <i class="fas {{ $twoFactorVerified ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
         </div>

         <div>
             <span>Verification Status</span>
             <h4>{{ $twoFactorVerified ? 'Verified' : 'Pending' }}</h4>
             <small>{{ $twoFactorVerified ? 'No pending verification' : 'Verification required' }}</small>
         </div>
     </div>

     <div class="twofa-overview-card">
         <div class="twofa-overview-icon twofa-icon-purple">
             <i class="fas fa-envelope"></i>
         </div>

         <div>
             <span>Verification Method</span>
             <h4>Email Code</h4>
             <small>One-time verification code</small>
         </div>
     </div>
 </div>
