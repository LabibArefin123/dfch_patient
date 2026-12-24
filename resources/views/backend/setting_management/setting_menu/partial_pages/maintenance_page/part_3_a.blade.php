<div class="maintenance-status-card">
    <div class="maintenance-status-card-top">
        <span>LIVE CONFIGURATION</span>
        <i class="fas fa-chart-line"></i>
    </div>

    <div class="maintenance-status-display {{ $maintenanceEnabled ? 'status-display-active' : 'status-display-live' }}">

        <div class="maintenance-status-symbol">
            <i class="fas {{ $maintenanceEnabled ? 'fa-tools' : 'fa-check' }}"></i>
        </div>

        <span>WEBSITE STATUS</span>

        <h4 id="maintenanceSidebarStatus">
            {{ $maintenanceEnabled ? 'Maintenance' : 'Operational' }}
        </h4>

        <p id="maintenanceSidebarDescription">
            {{ $maintenanceEnabled ? 'Visitors are seeing the maintenance state.' : 'Visitors can access your website.' }}
        </p>
    </div>

    <div class="maintenance-status-details">
        <div>
            <span>Maintenance Mode</span>
            <strong id="maintenanceDetailMode">
                {{ $maintenanceEnabled ? 'Enabled' : 'Disabled' }}
            </strong>
        </div>

        <div>
            <span>Announcement</span>
            <strong>Custom Message</strong>
        </div>

        <div>
            <span>Configuration</span>
            <strong>Database Stored</strong>
        </div>
    </div>
</div>
