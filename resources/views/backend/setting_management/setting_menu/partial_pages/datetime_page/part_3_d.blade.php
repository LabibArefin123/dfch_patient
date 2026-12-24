<div class="datetime-form-section">
    <div class="datetime-section-heading">
        <div class="datetime-section-icon datetime-green">
            <i class="fas fa-clock"></i>
        </div>

        <div>
            <h6>Time Format</h6>
            <p>Choose your preferred time display style.</p>
        </div>
    </div>

    <div class="row datetime-format-options">
        @foreach ($timeFormats as $format => $preview)
            <div class="col-md-6">
                <label class="datetime-format-option" for="time_{{ str_replace([' ', ':'], '_', $format) }}">

                    <input type="radio" name="time_format" id="time_{{ str_replace([' ', ':'], '_', $format) }}"
                        value="{{ $format }}"
                        {{ old('time_format', $currentTimeFormat) == $format ? 'checked' : '' }} required>

                    <div class="datetime-format-option-content">
                        <div class="datetime-format-check">
                            <i class="fas fa-check"></i>
                        </div>

                        <span class="datetime-format-preview">
                            {{ $preview }}
                        </span>

                        <span class="datetime-format-code">
                            {{ $format === 'h:i A' ? '12-Hour Format' : '24-Hour Format' }}
                        </span>
                    </div>
                </label>
            </div>
        @endforeach
    </div>
</div>
