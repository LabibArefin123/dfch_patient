  <div class="card-header">
      <form method="GET" action="{{ route('patient_meetings.list') }}">
          <div class="all-meeting-filter">

              <div style="flex: 1.5; min-width: 180px;">
                  <input type="text" class="form-control" name="search" value="{{ $search }}"
                      placeholder="Search patient / specialist">
              </div>

              <div style="flex: 1; min-width: 140px;">
                  <select name="status" class="form-control">
                      <option value="">All Status</option>
                      <option value="scheduled" {{ $status == 'scheduled' ? 'selected' : '' }}>
                          Scheduled
                      </option>
                      <option value="confirmed" {{ $status == 'confirmed' ? 'selected' : '' }}>
                          Confirmed
                      </option>
                      <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>
                          Completed
                      </option>
                      <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>
                          Cancelled
                      </option>
                  </select>
              </div>

              <div style="flex: 1; min-width: 145px;">
                  <input type="date" name="date" class="form-control" value="{{ $date }}">
              </div>

              <button type="submit" class="all-meeting-search-btn">
                  <i class="fas fa-search"></i>
                  Search
              </button>

              <a href="{{ route('patient_meetings.list') }}" class="all-meeting-reset-btn">
                  <i class="fas fa-redo-alt"></i>
                  Reset
              </a>

          </div>
      </form>
  </div>
