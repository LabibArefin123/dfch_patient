<form action="{{ route('settings.clearLogs') }}" method="POST" id="clearLogsForm">
    @csrf

    <button type="submit" class="log-clear-btn">
        <i class="fas fa-trash-alt"></i>
        Clear All Logs
    </button>
</form>
