<div class="row language-overview-row">
    <div class="col-lg-4 col-md-6">
        <div class="language-overview-card">
            <div class="language-overview-icon language-blue">
                <i class="fas fa-globe-americas"></i>
            </div>

            <div>
                <span>Available Languages</span>
                <h3>02 Languages</h3>
                <small>Supported system languages</small>
            </div>

        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="language-overview-card">
            <div class="language-overview-icon language-purple">
                <i class="fas fa-check-circle"></i>
            </div>

            <div>
                <span>Current Language</span>
                <h3>{{ $currentLanguage === 'bn' ? 'বাংলা' : 'English' }}</h3>
                <small>Currently active language</small>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="language-overview-card">
            <div class="language-overview-icon language-green">
                <i class="fas fa-sync-alt"></i>
            </div>

            <div>
                <span>Language Preference</span>
                <h3>System Wide</h3>
                <small>Applies across the application</small>
            </div>
        </div>
    </div>
</div>
