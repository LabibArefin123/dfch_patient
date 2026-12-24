  <div class="row datetime-overview-row">
      <div class="col-lg-4 col-md-6">
          <div class="datetime-overview-card">

              <div class="datetime-overview-icon datetime-blue">
                  <i class="fas fa-globe-asia"></i>
              </div>

              <div>
                  <span>System Timezone</span>
                  <h3>{{ $currentTimezone }}</h3>
                  <small>Currently configured timezone</small>
              </div>
          </div>
      </div>

      <div class="col-lg-4 col-md-6">
          <div class="datetime-overview-card">
              <div class="datetime-overview-icon datetime-purple">
                  <i class="fas fa-calendar-day"></i>
              </div>

              <div>
                  <span>Date Format</span>
                  <h3>{{ $dateFormats[$currentDateFormat] ?? $currentDateFormat }}</h3>
                  <small>{{ $currentDateFormat }}</small>
              </div>
          </div>
      </div>

      <div class="col-lg-4 col-md-6">
          <div class="datetime-overview-card">
              <div class="datetime-overview-icon datetime-green">
                  <i class="fas fa-stopwatch"></i>
              </div>

              <div>
                  <span>Time Format</span>
                  <h3>{{ $timeFormats[$currentTimeFormat] ?? $currentTimeFormat }}</h3>
                  <small>{{ $currentTimeFormat }}</small>
              </div>
          </div>
      </div>
  </div>
