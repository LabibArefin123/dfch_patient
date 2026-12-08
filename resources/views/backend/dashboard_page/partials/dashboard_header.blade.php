<header class="df-dashboard-hero df-reveal">
    <div class="df-hero-copy">
        <span class="df-hero-kicker"><span class="df-pulse"></span> HOSPITAL MANAGEMENT OVERVIEW</span>
        <h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, welcome back.</h1>
        <p>Here’s what’s happening across Dr. Fazlul Haque Colorectal Hospital today.</p>
        <div class="df-hero-actions">
            <a href="{{ route('patients.index') }}" class="btn df-btn-primary"><i class="fas fa-user-plus mr-2"></i>Patient directory</a>
            <button type="button" class="btn df-btn-glass" onclick="window.print()"><i class="fas fa-download mr-2"></i>Print overview</button>
        </div>
    </div>
    <div class="df-hero-art" aria-hidden="true">
        <div class="df-hero-circle circle-one"></div><div class="df-hero-circle circle-two"></div>
        <div class="df-hero-cross"><i class="fas fa-plus"></i></div>
        <div class="df-hero-orbit orbit-one"></div><div class="df-hero-orbit orbit-two"></div>
        <div class="df-hero-glass-card"><i class="fas fa-heartbeat"></i><span>Care insights</span><strong>Patient first</strong></div>
    </div>
</header>
