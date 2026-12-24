 @if ($verificationPending)
     <div class="twofa-verification-panel">
         <div class="twofa-verification-header">
             <div class="twofa-verification-icon">
                 <i class="fas fa-envelope-open-text"></i>
             </div>

             <div>
                 <h6>Verify Your Account</h6>
                 <p>Enter the six-digit verification code sent to your email.</p>
             </div>

             <span class="twofa-pending-badge">Pending Verification</span>
         </div>

         <form action="{{ route('settings.2fa.verify') }}" method="POST" class="twofa-verify-form">
             @csrf
             <div class="twofa-code-group">
                 <label for="twoFactorCode">Verification Code</label>

                 <input type="text" id="twoFactorCode" name="code" class="form-control"
                     placeholder="Enter 6-digit code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                     autocomplete="one-time-code" required>
             </div>

             <button type="submit" class="twofa-verify-btn">
                 <i class="fas fa-check-circle"></i>
                 Verify Code
             </button>
         </form>

         <div class="twofa-resend-section">
             <div>
                 <i class="fas fa-info-circle"></i>
                 Didn't receive your verification code?
             </div>

             <form action="{{ route('settings.2fa.resend') }}" method="POST">
                 @csrf

                 <button type="submit" class="twofa-resend-btn">
                     <i class="fas fa-redo-alt"></i>
                     Resend Code
                 </button>
             </form>
         </div>
     </div>
 @elseif ($twoFactorEnabled && $twoFactorVerified)
     {{-- Verified --}}
     <div class="twofa-success-panel">
         <div class="twofa-success-icon">
             <i class="fas fa-shield-alt"></i>
         </div>

         <div>
             <h6>Your Account Is Protected</h6>
             <p>
                 Two-factor authentication is enabled and your
                 account verification is complete.
             </p>
         </div>

         <span class="twofa-verified-badge">
             <i class="fas fa-check-circle"></i>
             Verified
         </span>
     </div>
 @else
     {{-- Disabled --}}
     <div class="twofa-disabled-panel">
         <div class="twofa-disabled-icon">
             <i class="fas fa-lock-open"></i>
         </div>

         <div>
             <h6>Additional Protection Is Disabled</h6>
             <p>
                 Enable two-factor authentication to add another
                 layer of security to your account.
             </p>
         </div>
     </div>
 @endif
