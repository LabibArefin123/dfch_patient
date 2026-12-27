<div class="meeting-today-filter">
    <form method="GET" action="{{ route('patient_meetings.today') }}" id="meetingTodayFilterForm">
        <div class="row align-items-end">
            <div class="col-lg-5 col-md-5 mb-3 mb-lg-0">
                <label for="meetingSearch">Search Meetings</label>
                <div class="meeting-search-wrapper">
                    <i class="fas fa-search"></i>

                    <input type="text" name="search" id="meetingSearch" value="{{ $search }}"
                        class="form-control" placeholder="Patient name, code or specialist...">

                    <button type="button" class="meeting-search-clear" id="meetingSearchClear" title="Clear search">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="col-lg-3 col-md-3 mb-3 mb-lg-0">
                <label for="meetingStatus">Meeting Status</label>
                <div class="meeting-select-wrapper">
                    <i class="fas fa-filter"></i>

                    <select name="status" id="meetingStatus" class="form-control">
                        <option value="">All Status</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}> Completed</option>
                        <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}> Cancelled
                        </option>
                    </select>
                </div>
            </div>

            <div class="col-lg-2 col-md-2 col-6 mb-3 mb-lg-0">
                <button type="submit" class="meeting-filter-btn">
                    <i class="fas fa-search mr-1"></i>
                    Search
                </button>
            </div>

            <div class="col-lg-2 col-md-2 col-6 mb-3 mb-lg-0">
                <a href="{{ route('patient_meetings.today') }}" class="meeting-reset-btn">
                    <i class="fas fa-redo-alt mr-1"></i>
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>
