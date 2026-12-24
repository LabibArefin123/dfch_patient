<div class="maintenance-message-card">
    <div class="maintenance-card-heading">
        <div class="maintenance-card-heading-icon">
            <i class="fas fa-comment-alt"></i>
        </div>
        <div>
            <h5>Maintenance Announcement</h5>
            <p>Customize the message displayed to website visitors.</p>
        </div>
    </div>

    <div class="maintenance-form-group">
        <div class="maintenance-label-row">
            <label for="maintenanceMessage">
                Visitor Message
                <span class="maintenance-required-mark">*</span>
            </label>

            <span class="maintenance-field-hint">
                <i class="fas fa-pen"></i>
                Customizable
            </span>
        </div>

        <textarea name="maintenance_message" id="maintenanceMessage"
            class="form-control maintenance-textarea @error('maintenance_message') is-invalid @enderror" rows="5"
            placeholder="We are currently performing scheduled maintenance. Please check back soon...">{{ old('maintenance_message', $maintenanceMessage) }}</textarea>

        @error('maintenance_message')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="maintenance-input-footer">
            <span>
                <i class="fas fa-info-circle"></i>
                This announcement is shown when maintenance mode is enabled.
            </span>

            <span id="maintenanceCharCount">0 characters</span>
        </div>
    </div>
</div>
