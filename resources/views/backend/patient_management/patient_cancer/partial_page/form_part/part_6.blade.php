  <div class="cancer-content-section">
      <div class="cancer-section-heading">
          <div class="cancer-section-icon description-icon">
              <i class="fas fa-notes-medical"></i>
          </div>

          <div>
              <h4>X-Ray Description</h4>
              <p>Write detailed findings from the X-Ray examination.</p>
          </div>
      </div>

      <div class="cancer-field-group">
          <textarea name="{{ $isEdit ? 'xray_description' : 'xray_description[]' }}" id="xray_description"
              class="form-control cancer-textarea" rows="7" placeholder="Enter detailed X-Ray description...">{{ old($isEdit ? 'xray_description' : 'xray_description.0', $patientCancerPhoto->xray_description ?? '') }}</textarea>
      </div>
  </div>
