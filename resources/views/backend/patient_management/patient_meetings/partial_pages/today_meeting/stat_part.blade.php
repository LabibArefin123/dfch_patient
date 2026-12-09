<div class="meeting-today-stats">
    <div class="meeting-stat-card stat-total">
        <div class="meeting-stat-info">
            <span>Total Meetings</span>
            <h3>{{ $patientMeetings->total() }}</h3>
            <small>Scheduled for today</small>
        </div>

        <div class="meeting-stat-icon">
            <i class="fas fa-calendar-check"></i>
        </div>
    </div>

    <div class="meeting-stat-card stat-completed">
        <div class="meeting-stat-info">
            <span>Completed</span>
            <h3>{{ $completedCount }}</h3>
            <small>Successfully completed</small>
        </div>

        <div class="meeting-stat-icon">
            <i class="fas fa-check-circle"></i>
        </div>
    </div>

    <div class="meeting-stat-card stat-pending">
        <div class="meeting-stat-info">
            <span>Pending</span>
            <h3>{{ $pendingCount }}</h3>
            <small>Awaiting completion</small>
        </div>

        <div class="meeting-stat-icon">
            <i class="fas fa-clock"></i>
        </div>
    </div>
</div>
