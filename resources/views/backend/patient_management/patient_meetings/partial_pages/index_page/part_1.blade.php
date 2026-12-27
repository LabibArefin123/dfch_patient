{{-- Patient Meeting Statistics --}}
<div class="meeting-statistics">
    <div class="row">

        {{-- Total Meetings --}}
        <div class="col-xl-3 col-md-6">
            <div class="meeting-stat-card stat-total">
                <div class="meeting-stat-content">
                    <span class="meeting-stat-label">Total Meetings</span>

                    <h3>{{ $patientMeetings->total() }}</h3>

                    <span class="meeting-stat-description">
                        All patient meetings
                    </span>
                </div>

                <div class="meeting-stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <div class="meeting-stat-bottom"></div>
            </div>
        </div>

        {{-- Confirmed Meetings --}}
        <div class="col-xl-3 col-md-6">
            <div class="meeting-stat-card stat-confirmed">
                <div class="meeting-stat-content">
                    <span class="meeting-stat-label">Confirmed Meetings</span>

                    <h3>{{ $patientMeetings->where('status', 'confirmed')->count() }}</h3>

                    <span class="meeting-stat-description">
                        Successfully confirmed
                    </span>
                </div>

                <div class="meeting-stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>

                <div class="meeting-stat-bottom"></div>
            </div>
        </div>

        {{-- Scheduled Meetings --}}
        <div class="col-xl-3 col-md-6">
            <div class="meeting-stat-card stat-scheduled">
                <div class="meeting-stat-content">
                    <span class="meeting-stat-label">Scheduled Meetings</span>

                    <h3>{{ $patientMeetings->where('status', 'scheduled')->count() }}</h3>

                    <span class="meeting-stat-description">
                        Awaiting confirmation
                    </span>
                </div>

                <div class="meeting-stat-icon">
                    <i class="fas fa-clock"></i>
                </div>

                <div class="meeting-stat-bottom"></div>
            </div>
        </div>

        {{-- Emergency Meetings --}}
        <div class="col-xl-3 col-md-6">
            <div class="meeting-stat-card stat-emergency">
                <div class="meeting-stat-content">
                    <span class="meeting-stat-label">Emergency Meetings</span>

                    <h3>{{ $patientMeetings->where('meeting_type', 'emergency')->count() }}</h3>

                    <span class="meeting-stat-description">
                        Emergency appointments
                    </span>
                </div>

                <div class="meeting-stat-icon">
                    <i class="fas fa-ambulance"></i>
                </div>

                <div class="meeting-stat-bottom"></div>
            </div>
        </div>

    </div>
</div>