 <div class="datetime-form-section">
     <div class="datetime-section-heading">
         <div class="datetime-section-icon datetime-blue">
             <i class="fas fa-globe"></i>
         </div>

         <div>
             <h6>System Timezone</h6>
             <p>Select the timezone used by your application.</p>
         </div>
     </div>

     <div class="datetime-field-group">

         <label for="timezone">
             Timezone
             <span class="datetime-required">*</span>
         </label>

         <select name="timezone" id="timezone" class="datetime-select" required>
             @foreach (timezone_identifiers_list() as $tz)
                 <option value="{{ $tz }}" {{ old('timezone', $currentTimezone) == $tz ? 'selected' : '' }}>
                     {{ $tz }}
                 </option>
             @endforeach
         </select>

         <small>
             <i class="fas fa-info-circle"></i>
             This timezone determines how application timestamps are interpreted.
         </small>
     </div>
 </div>
