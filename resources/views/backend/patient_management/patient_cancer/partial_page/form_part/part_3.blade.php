  <div class="cancer-content-section">
      <div class="cancer-section-heading">
          <div class="cancer-section-icon remarks-icon">
              <i class="fas fa-comment-medical"></i>
          </div>

          <div>
              <h4>Patient Cancer Remarks</h4>
              <p>Additional medical information and observations.</p>
          </div>
      </div>

      <div class="cancer-field-group">
          <textarea name="cancer_remarks" id="cancer_remarks" class="form-control cancer-textarea" rows="6"
              placeholder="Enter patient cancer remarks...">{{ old('cancer_remarks', $patientCancerPhoto->cancer_remarks ?? '') }}</textarea>
      </div>
  </div>
