  <div class="datetime-form-section">
      <div class="datetime-section-heading">
          <div class="datetime-section-icon datetime-purple">
              <i class="fas fa-calendar-alt"></i>
          </div>

          <div>
              <h6>Date Format</h6>
              <p>Choose how dates should appear throughout the application.</p>
          </div>
      </div>

      <div class="row datetime-format-options">
          @foreach ($dateFormats as $format => $preview)
              <div class="col-md-6">
                  <label class="datetime-format-option" for="date_{{ str_replace([' ', ',', '-'], '_', $format) }}">

                      <input type="radio" name="date_format" id="date_{{ str_replace([' ', ',', '-'], '_', $format) }}"
                          value="{{ $format }}"
                          {{ old('date_format', $currentDateFormat) == $format ? 'checked' : '' }} required>

                      <div class="datetime-format-option-content">
                          <div class="datetime-format-check">
                              <i class="fas fa-check"></i>
                          </div>

                          <span class="datetime-format-preview">{{ $preview }}</span>
                          <span class="datetime-format-code">{{ $format }}</span>
                      </div>
                  </label>
              </div>
          @endforeach
      </div>
  </div>
