<div class="df-content-header">
    <div class="df-header-main">
        <div class="df-header-icon">
            <i class="fas fa-th-large"></i>
        </div>

        <div class="df-header-navigation">
            <div class="df-breadcrumb">
                <span class="df-breadcrumb-parent">Workspace</span>
                <i class="fas fa-chevron-right"></i>
                <strong>Dashboard</strong>
            </div>

            <span class="df-header-caption">
                Hospital management workspace
            </span>
        </div>
    </div>

    <div class="df-content-header-right">

        <div class="df-secure-indicator">
            <span class="df-secure-icon">
                <i class="fas fa-shield-alt"></i>
            </span>

            <div class="df-secure-info">
                <strong>Secure workspace</strong>
                <small>Protected environment</small>
            </div>
        </div>

        <div class="df-header-date">
            <span class="df-date-icon">
                <i class="far fa-calendar-alt"></i>
            </span>

            <div class="df-date-info">
                <small>Today's Date</small>
                <strong>{{ now()->timezone(config('app.timezone'))->format('D, d M Y') }}</strong>
            </div>
        </div>

    </div>

</div>
