@if ($isEdit)
    <div class="cancer-content-section">
        <div class="cancer-section-heading">
            <div class="cancer-section-icon upload-icon">
                <i class="fas fa-images"></i>
            </div>

            <div>
                <h4>Existing X-Ray Images</h4>
                <p>Review existing images and select unwanted images for deletion.</p>
            </div>
        </div>

        @if (count($oldPhotos))
            <div class="row" id="existingImageContainer">
                @foreach ($oldPhotos as $photoIndex => $photo)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3 existing-image-card">
                        <div class="card preview-card h-100">
                            <a href="{{ asset($photo) }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ asset($photo) }}" class="card-img-top preview-image"
                                    alt="Existing X-Ray image">
                            </a>

                            <div class="card-body">

                                <small class="text-muted d-block mb-2">
                                    <i class="fas fa-clock mr-1"></i>

                                    {{ !empty($photoLastUpdated[$photo]) ? $photoLastUpdated[$photo]->format('d M Y, h:i A') : 'Unknown' }}
                                </small>

                                <div class="form-check">

                                    <input class="form-check-input delete-image-checkbox" type="checkbox"
                                        name="delete_images[]" value="{{ $photo }}"
                                        id="delete_image_{{ $photoIndex }}">

                                    <label class="form-check-label text-danger" for="delete_image_{{ $photoIndex }}">
                                        Delete Image
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="cancer-empty-upload">
                <i class="far fa-folder-open"></i>
                <span>No existing X-Ray images found.</span>
            </div>

        @endif

    </div>

@endif
