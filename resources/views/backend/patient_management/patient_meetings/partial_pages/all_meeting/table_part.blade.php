    <div class="card-body">
        <div class="table-responsive">
            <table class="table all-meeting-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Specialist</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th width="100">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($patientMeetings as $meeting)
                        <tr>
                            <td>
                                <span class="all-meeting-number">{{ $meeting->meeting_number }} </span>
                            </td>

                            <td>
                                <div class="all-meeting-patient">
                                    <img src="{{ $meeting->patient_image }}" class="all-meeting-patient-image"
                                        alt="Patient" data-patient-info
                                        data-patient-info-url="{{ $meeting->patient ? route('patients.info', $meeting->patient->id) : '' }}"
                                        title="View patient information">

                                    <div class="all-meeting-patient-info">
                                        <span class="all-meeting-patient-name">
                                            {{ $meeting->patient_display_name }}
                                        </span>

                                        <span class="all-meeting-patient-code">
                                            {{ $meeting->patient_display_code }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="all-meeting-patient">
                                    <img src="{{ $meeting->specialist_image }}" class="all-meeting-patient-image"
                                        alt="Specialist">

                                    <span class="all-meeting-specialist">
                                        {{ $meeting->specialist_display_name }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="all-meeting-date">{{ $meeting->formatted_date }}</span>
                            </td>

                            <td>
                                <span class="all-meeting-time">
                                    <i class="far fa-clock"></i>
                                    {{ $meeting->formatted_time }}
                                </span>
                            </td>

                            <td>
                                <span class="all-meeting-status all-meeting-status-{{ $meeting->status_class }}">
                                    {{ $meeting->formatted_status }}
                                </span>
                            </td>

                            <td>
                                <span class="all-meeting-type">{{ $meeting->formatted_type }}</span>
                            </td>

                            <td>
                                <div class="all-meeting-actions">
                                    <a href="{{ route('patient_meetings.show', $meeting->id) }}"
                                        class="btn btn-sm btn-outline-primary all-meeting-action-btn"
                                        title="View Meeting">
                                        View
                                    </a>

                                    <a href="{{ route('patient_meetings.edit', $meeting->id) }}"
                                        class="btn btn-sm btn-outline-warning all-meeting-action-btn"
                                        title="Edit Meeting">Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="all-meeting-empty">
                                    <div class="all-meeting-empty-icon">
                                        <i class="far fa-calendar-times"></i>
                                    </div>

                                    <h5>No Meetings Found</h5>

                                    <p>
                                        No patient meetings match your current search criteria.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
