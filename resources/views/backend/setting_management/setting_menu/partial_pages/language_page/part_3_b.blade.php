  <div class="language-selection-heading">
      <h6>Available Languages</h6>

      <span>
          <i class="fas fa-mouse-pointer"></i>
          Select one language
      </span>
  </div>

  <div class="row language-options">
      {{-- English --}}
      <div class="col-md-6">
          <label class="language-option {{ $currentLanguage === 'en' ? 'selected' : '' }}" for="language_en">
              <input type="radio" name="app_language" id="language_en" value="en"
                  {{ $currentLanguage === 'en' ? 'checked' : '' }}>

              <div class="language-option-top">
                  <div class="language-flag language-flag-en">
                      <i class="fas fa-globe"></i>
                  </div>

                  <div class="language-option-check">
                      <i class="fas fa-check"></i>
                  </div>
              </div>

              <div class="language-option-content">
                  <h5>English</h5>
                  <span class="language-native">English</span>

                  <p>
                      Use English throughout the application
                      interface and system navigation.
                  </p>
              </div>

              <div class="language-option-footer">
                  <span class="language-code">EN</span>

                  <span class="language-current">
                      {{ $currentLanguage === 'en' ? 'Currently Selected' : 'Select Language' }}
                  </span>
              </div>
          </label>
      </div>

      {{-- Bengali --}}
      <div class="col-md-6">
          <label class="language-option {{ $currentLanguage === 'bn' ? 'selected' : '' }}" for="language_bn">
              <input type="radio" name="app_language" id="language_bn" value="bn"
                  {{ $currentLanguage === 'bn' ? 'checked' : '' }}>

              <div class="language-option-top">
                  <div class="language-flag language-flag-bn">
                      <i class="fas fa-globe-asia"></i>
                  </div>

                  <div class="language-option-check">
                      <i class="fas fa-check"></i>
                  </div>
              </div>

              <div class="language-option-content">
                  <h5>বাংলা</h5>
                  <span class="language-native">Bangla (Bengali)</span>

                  <p>
                      অ্যাপ্লিকেশনের ইন্টারফেস এবং সিস্টেম
                      নেভিগেশন বাংলায় ব্যবহার করুন।
                  </p>
              </div>

              <div class="language-option-footer">
                  <span class="language-code">BN</span>
                  <span class="language-current">
                      {{ $currentLanguage === 'bn' ? 'বর্তমানে নির্বাচিত' : 'ভাষা নির্বাচন করুন' }}
                  </span>
              </div>
          </label>
      </div>
  </div>
