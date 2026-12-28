<div class="cancer-content-section">
    <div class="cancer-section-heading">
        <div class="cancer-section-icon upload-icon">
            <i class="fas fa-cloud-upload-alt"></i>
        </div>

        <div>
            <h4>{{ $isEdit ? 'Upload New X-Ray Images' : 'Upload X-Ray Images' }} </h4>
            <p> Select one or multiple X-Ray images for this report. </p>
        </div>
    </div>

    <div class="cancer-upload-area">
        <div class="cancer-upload-icon">
            <i class="fas fa-cloud-upload-alt"></i>
        </div>

        <div class="cancer-upload-text">
            <h5>Select X-Ray Images</h5>
            <p> JPG, JPEG, PNG and other supported image formats. </p>
        </div>

        <input type="file" name="xray_photo[]" id="xray_photo" class="cancer-file-input" multiple accept="image/*">
        <small class="cancer-field-hint">
            <i class="fas fa-info-circle"></i>
            You can select multiple images. New selections will be previewed below.
        </small>
    </div>

    {{-- Existing JS preview target --}}
    <div class="cancer-preview-wrapper">
        <div class="preview-heading">
            <h5>
                <i class="fas fa-images mr-1"></i>
                Selected Image Previews
            </h5>
        </div>

        <div class="row" id="previewContainer"></div>
    </div>
</div>
