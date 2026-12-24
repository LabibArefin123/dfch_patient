 <div class="timeout-main-column">
     <div class="timeout-settings-card">
         <div class="timeout-card-header">
             <div class="timeout-card-heading">
                 <div class="timeout-card-icon">
                     <i class="fas fa-sliders-h"></i>
                 </div>

                 <div>
                     <h3>Auto Logout Configuration</h3>
                     <p>Choose how long a session can remain inactive.</p>
                 </div>
             </div>

             <span class="timeout-config-badge">
                 <i class="fas fa-cog"></i>
                 Configuration
             </span>
         </div>

         <div class="timeout-card-body">
             <form action="{{ route('settings.timeout.update') }}" method="POST" id="timeoutSettingsForm">
                 @csrf
                 <div class="timeout-field-heading">
                     <label for="timeout">Auto Logout Duration</label>
                     <span>Required</span>
                 </div>

                 <div class="timeout-select-wrapper">
                     <div class="timeout-select-icon">
                         <i class="fas fa-hourglass-end"></i>
                     </div>

                     <select name="timeout" id="timeout" class="timeout-select" onchange="this.form.submit()">
                         @foreach ($standardTimes as $time)
                             <option value="{{ $time }}"
                                 {{ (string) old('timeout', $timeout ?? 5) === (string) $time ? 'selected' : '' }}>
                                 @if ($time < 1)
                                     {{ intval($time * 60) }} seconds
                                 @else
                                     {{ $time }} minute{{ $time > 1 ? 's' : '' }}
                                 @endif
                             </option>
                         @endforeach
                     </select>

                     <div class="timeout-select-arrow">
                         <i class="fas fa-chevron-down"></i>
                     </div>
                 </div>

                 <div class="timeout-field-hint">
                     <i class="fas fa-info-circle"></i>
                     <span>
                         The user will be automatically logged out after the selected
                         period of inactivity.
                     </span>
                 </div>

                 <div class="timeout-submit-note">
                     <i class="fas fa-sync-alt"></i>
                     Changes are saved automatically when you select a duration.
                 </div>
             </form>
         </div>

         <div class="timeout-card-footer">
             <div class="timeout-footer-icon">
                 <i class="fas fa-check-circle"></i>
             </div>
             <div>
                 <strong>Default duration: 5 minutes</strong>
                 <p>You can change this setting whenever your security requirements change.</p>
             </div>
         </div>
     </div>
 </div>
