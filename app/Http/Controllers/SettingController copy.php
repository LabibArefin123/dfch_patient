<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\App;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.setting_management.setting_menu.index');
    }

    public function show2FA()
    {
        $user = auth()->user();
        return view('backend.setting_management.setting_menu.security_setting.2fa', compact('user'));
    }

    // Toggle 2FA on/off
    public function toggle2FA()
    {
        $user = auth()->user();

        // Only allow disabling if 2FA is verified
        $twoFactorVerified = !$user->two_factor_code; // null means verified

        if ($user->two_factor_enabled && !$twoFactorVerified) {
            return back()->with('error', 'You must verify 2FA before disabling it.');
        }

        $user->two_factor_enabled = !$user->two_factor_enabled;

        if ($user->two_factor_enabled) {
            // Generate new code when enabling
            $user->two_factor_code = rand(100000, 999999);
            $user->two_factor_expires_at = now()->addMinutes(10);
        } else {
            // Reset fields when disabling
            $user->two_factor_code = null;
            $user->two_factor_expires_at = null;
        }

        $user->save();

        return back()->with('success', 'Two-Factor Authentication updated successfully.');
    }

    // Verify 2FA code
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $user = auth()->user();

        if ($request->code != $user->two_factor_code) {
            return back()->with('error', 'Invalid 2FA code.');
        }

        // Mark verified by clearing code
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        $user->save();

        return back()->with('success', '2FA verified successfully. You can now disable it if you want.');
    }

    // Resend 2FA code
    public function resend()
    {
        $user = auth()->user();

        if (!$user->two_factor_enabled) {
            return back()->with('error', '2FA is not enabled.');
        }

        $user->two_factor_code = rand(100000, 999999);
        $user->two_factor_expires_at = now()->addMinutes(10);
        $user->save();

        return back()->with('success', 'A new 2FA code has been sent.');
    }

    public function password_policy()
    {
        return view('backend.setting_management.setting_menu.security_setting.password_policy');
    }

    // Show timeout settings page
    public function showTimeout()
    {
        // Get current timeout from config or database; default 15 sec
        $timeout = config('session.lifetime') ?? 0.25;
        $standardTimes = [0.25, 0.5, 1, 2, 5, 10, 15, 30, 60];
        return view('backend.setting_management.setting_menu.security_setting.timeout', compact('timeout', 'standardTimes'));
    }

    // Update timeout
    // Update session timeout
    public function updateTimeout(Request $request)
    {
        $request->validate([
            'timeout' => 'required|numeric|min:0.25', // 15s minimum
        ]);

        $timeout = $request->timeout;

        // Save in DB for future reference (optional)
        $user = auth()->user();
        $user->session_timeout = $timeout; // add this column in users table if you want per-user timeout
        $user->save();

        // Update current session lifetime dynamically
        config(['session.lifetime' => $timeout * 60]); // session.lifetime is in MINUTES
        session()->put('session_lifetime', $timeout * 60); // store in session for JS tracking if needed

        return back()->with('success', 'Session timeout updated successfully.');
    }

    public function databaseBackup()
    {
        return view('backend.setting_management.setting_menu.backup_setting.database_backup');
    }

    public function downloadDatabase()
    {
        try {
            // DB Credentials
            $db   = env('DB_DATABASE', 'dfch_patient');
            $user = env('DB_USERNAME', 'root');
            $pass = env('DB_PASSWORD', '');
            $host = env('DB_HOST', '127.0.0.1');
            $port = env('DB_PORT', '3306');

            // File name
            $fileName = $db . '_backup_' . now()->format('Y-m-d_H-i-s') . '.sql';
            $backupPath = storage_path('app/backups/' . $fileName);

            // Laragon mysqldump full path
            $mysqldump = 'E:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe';

            // Build safe command
            $command = "\"{$mysqldump}\" "
                . "--host=\"{$host}\" "
                . "--port=\"{$port}\" "
                . "--user=\"{$user}\" ";

            if (!empty($pass)) {
                $command .= "--password=\"{$pass}\" ";
            }

            $command .= "\"{$db}\" > \"{$backupPath}\"";

            // Execute command
            shell_exec($command);

            // Check file is created correctly
            if (!file_exists($backupPath) || filesize($backupPath) < 50) {
                return back()->with('error', '❌ Database backup failed. File is empty or not created.');
            }

            // Download SQL file
            return response()->download($backupPath, $fileName);
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function logs(Request $request)
    {
        $logs = [];

        // ----------------------------
        // 1. Handle Date Range
        // ----------------------------
        $range = $request->range ?? 'today';

        if ($range === 'custom' && $request->start_date && $request->end_date) {
            $start = Carbon::parse($request->start_date)->startOfDay();
            $end   = Carbon::parse($request->end_date)->endOfDay();
        } else {
            switch ($range) {
                case 'yesterday':
                    $start = Carbon::yesterday()->startOfDay();
                    $end   = Carbon::yesterday()->endOfDay();
                    break;
                case '7days':
                    $start = now()->subDays(7);
                    $end   = now();
                    break;
                case '1month':
                    $start = now()->subMonth();
                    $end   = now();
                    break;
                case '2months':
                    $start = now()->subMonths(2);
                    $end   = now();
                    break;
                case '3months':
                    $start = now()->subMonths(3);
                    $end   = now();
                    break;
                case '6months':
                    $start = now()->subMonths(6);
                    $end   = now();
                    break;
                case '1year':
                    $start = now()->subYear();
                    $end   = now();
                    break;
                case 'today':
                default:
                    $start = now()->startOfDay();
                    $end   = now()->endOfDay();
            }
        }

        // ----------------------------
        // 2. Get ALL log files
        // ----------------------------
        $logPath  = storage_path('logs');
        $logFiles = glob($logPath . '/laravel-*.log');

        $allLogs = [];
        $serial  = 1;

        foreach ($logFiles as $logFile) {

            // Extract date from filename
            preg_match('/laravel-(\d{4}-\d{2}-\d{2})\.log$/', $logFile, $matches);

            if (!isset($matches[1])) continue;

            $fileDate = Carbon::parse($matches[1]);

            // Skip files outside range
            if ($fileDate->lt($start) || $fileDate->gt($end)) {
                continue;
            }

            if (!file_exists($logFile)) continue;

            $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            $lineBuffer = '';
            $lineDate   = null;
            $lineLevel  = null;

            foreach ($lines as $line) {

                if (preg_match('/^\[(.*?)\]\s(\w+)\.([A-Z]+):\s(.*)$/', $line, $match)) {

                    // Save previous log
                    if ($lineBuffer) {
                        $allLogs[] = [
                            'serial'    => $serial++,
                            'timestamp' => $lineDate,
                            'level'     => $lineLevel,
                            'message'   => $lineBuffer
                        ];
                    }

                    // New log entry
                    try {
                        $lineDate = Carbon::parse($match[1]);
                    } catch (\Exception $e) {
                        $lineDate = null;
                    }

                    $lineLevel  = $match[3] ?? 'INFO';
                    $lineBuffer = $match[4] ?? '';
                } else {
                    // Multiline (stack trace)
                    $lineBuffer .= "\n" . trim($line);
                }
            }

            // Last log in file
            if ($lineBuffer) {
                $allLogs[] = [
                    'serial'    => $serial++,
                    'timestamp' => $lineDate,
                    'level'     => $lineLevel,
                    'message'   => $lineBuffer
                ];
            }
        }

        // ----------------------------
        // 3. Filter logs by timestamp
        // ----------------------------
        $logs = array_filter($allLogs, function ($log) use ($start, $end) {
            if (!$log['timestamp']) return true;
            return $log['timestamp']->between($start, $end);
        });

        // Sort newest first
        usort($logs, function ($a, $b) {
            return $b['timestamp'] <=> $a['timestamp'];
        });

        // ----------------------------
        // 4. AJAX DataTables Response
        // ----------------------------
        if ($request->ajax()) {

            return DataTables::of($logs)

                ->addColumn('message_display', function ($log) {
                    return e(explode("\n", $log['message'])[0]);
                })

                ->addColumn('details', function ($log) {
                    if (str_contains($log['message'], "\n")) {
                        return '
                        <button class="btn btn-sm btn-info" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#trace' . $log['serial'] . '">
                            View
                        </button>

                        <div class="collapse mt-1" id="trace' . $log['serial'] . '">
                            <pre class="mb-0" style="font-size:12px;">'
                            . e($log['message']) .
                            '</pre>
                        </div>
                    ';
                    }
                    return '-';
                })

                ->editColumn('timestamp', function ($log) {
                    return $log['timestamp']
                        ? $log['timestamp']->format('Y-m-d H:i:s')
                        : '-';
                })

                ->editColumn('level', function ($log) {
                    $class = match ($log['level']) {
                        'ERROR' => 'badge bg-danger',
                        'WARNING' => 'badge bg-warning',
                        default => 'badge bg-secondary',
                    };

                    return '<span class="' . $class . '">' . $log['level'] . '</span>';
                })

                ->rawColumns(['details', 'level'])
                ->make(true);
        }

        // ----------------------------
        // 5. Normal View
        // ----------------------------
        return view(
            'backend.setting_management.setting_menu.log_setting.log',
            compact('logs', 'range')
        );
    }

    public function clearLogs(Request $request)
    {
        // Determine which log file to clear
        $fileDate = $request->file ?? now()->format('Y-m-d'); // default: today
        $logFile = storage_path("logs/laravel-{$fileDate}.log");

        try {
            if (file_exists($logFile)) {
                file_put_contents($logFile, ''); // Clear the log file
                return redirect()->route('settings.logs')
                    ->with('success', "Log file '{$fileDate}' cleared successfully!");
            }

            return redirect()->route('settings.logs')
                ->with('warning', "Log file '{$fileDate}' does not exist.");
        } catch (\Exception $e) {
            return redirect()->route('settings.logs')
                ->with('error', 'Failed to clear logs: ' . $e->getMessage());
        }
    }
    public function maintenance()
    {
        $user = User::first();

        $maintenanceEnabled = (bool) ($user->is_maintenance ?? false);
        $maintenanceMessage = $user->maintenance_message ?? '';

        return view(
            'backend.setting_management.setting_menu.backup_setting.maintenance',
            compact('user', 'maintenanceEnabled', 'maintenanceMessage')
        );
    }

    // Update maintenance mode
    public function maintenanceUpdate(Request $request)
    {
        $request->validate([
            'maintenance_message' => 'nullable|string|max:255',
        ]);

        $user = User::first(); // single global maintenance record

        $user->is_maintenance = $request->has('is_maintenance'); // TRUE / FALSE
        $user->maintenance_message = $request->maintenance_message;

        $user->save();

        return back()->with('success', 'Maintenance mode updated successfully.');
    }


    public function language()
    {
        $currentLanguage = session('app_locale', app()->getLocale());
        $currentLanguage = in_array($currentLanguage, ['en', 'bn']) ? $currentLanguage : 'en';
        return view('backend.setting_management.setting_menu.language_setting.language', compact('currentLanguage'));
    }

    public function updateLanguage(Request $request)
    {
        $validated = $request->validate([
            'app_language' => 'required|in:en,bn',
        ]);

        $locale = $validated['app_language'];

        // Save selected language in session
        session()->put('app_locale', $locale);

        // Apply language immediately
        App::setLocale($locale);

        return back()->with(
            'success',
            __('Language updated successfully!')
        );
    }

    public function dateTime()
    {
        $currentTimezone = config('app.timezone', 'UTC');
        $currentDateFormat = config('app.date_format', 'Y-m-d');
        $currentTimeFormat = config('app.time_format', 'h:i A');
        $dateFormats = [
            'Y-m-d' => '2025-12-31',
            'd-m-Y' => '31-12-2025',
            'd M, Y' => '31 Dec, 2025',
            'l, d F Y' => 'Wednesday, 31 December 2025',
        ];

        $timeFormats = [
            'h:i A' => '07:30 PM',
            'H:i' => '19:30',
        ];
        return view(
            'backend.setting_management.setting_menu.system_setting.date_time',
            compact('currentTimezone', 'currentDateFormat', 'currentTimeFormat', 'dateFormats', 'timeFormats')
        );
    }

    public function updateDateTime(Request $request)
    {
        // Save timezone
        config(['app.timezone' => $request->timezone]);
        date_default_timezone_set($request->timezone);

        // Save formats
        setting(['date_format' => $request->date_format])->save();
        setting(['time_format' => $request->time_format])->save();

        return back()->with('success', 'Date & Time settings updated successfully.');
    }


    public function theme()
    {
        $currentTheme = Session::get('theme_mode', 'light');

        $allowedThemes = [
            'light',
            'dark',
            'ocean',
            'lavender',
            'mint',
        ];

        if (!in_array($currentTheme, $allowedThemes, true)) {
            $currentTheme = 'light';
        }

        $selectedTheme = old('theme_mode', $currentTheme);

        return view(
            'backend.setting_management.setting_menu.ui_setting.theme',
            compact('currentTheme', 'selectedTheme')
        );
    }

    public function updateTheme(Request $request)
    {
        $validated = $request->validate([
            'theme_mode' => [
                'required',
                Rule::in(['light', 'dark', 'ocean', 'lavender', 'mint']),
            ],
        ]);

        Session::put('theme_mode', $validated['theme_mode']);

        return redirect()
            ->route('settings.theme')
            ->with('success', 'Your dashboard theme has been updated successfully.');
    }

    public function notificationSettings()
    {
        $user = auth()->user(); // or User::first() if global
        return view('backend.setting_management.setting_menu.notifications_setting.index', compact('user'));
    }

    public function notificationUpdate(Request $request)
    {
        $user = auth()->user(); // or User::first() for global setting

        $user->is_notifications = $request->has('is_notifications');
        $user->save();

        return back()->with('success', 'Notification settings updated successfully.');
    }


    public function sendTestNotification()
    {
        $user = auth()->user();

        if (!$user->is_notifications) {
            return back()->with('error', 'Notifications are disabled for your account.');
        }

        try {
            Mail::raw('This is a test notification email.', function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Test Notification');
            });

            return back()->with('success', 'Test notification email sent successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    public function debugbar()
    {
        $user = Auth::user();
        return view('backend.setting_management.setting_menu.debug_bar', compact('user'));
    }

    public function updateDebugbar(Request $request)
    {
        $user = Auth::user();

        $user->is_debugbar = $request->has('is_debugbar') ? 1 : 0;
        $user->save();

        return redirect()->back()->with('success', 'Debugbar setting updated successfully!');
    }

    public function devTimer()
    {
        $timerLimit = Auth::user()->timer_limit ?? 60;

        return view(
            'backend.setting_management.setting_menu.security_setting.dev_timer',
            [
                'timerLimit' => $timerLimit,
                'timerSettingsUnlocked' => session(
                    'developer_timer_settings_unlocked',
                    false
                ),
            ]
        );
    }

    public function updateDevTimer(Request $request)
    {
        $validated = $request->validate([
            'timer_limit' => [
                'required',
                'integer',
                'min:15',
                'max:480',
            ],
        ]);

        Auth::user()->update([
            'timer_limit' => $validated['timer_limit'],
        ]);

        return redirect()
            ->route('settings.dev_timer')
            ->with('success', 'Developer mode timer settings updated successfully.');
    }

    public function verifyDeveloperTimerKey(Request $request)
    {
        $validated = $request->validate([
            'unlock_key' => ['required', 'string'],
        ]);

        $configuredKey = config('services.developer_mode.unlock_key');

        if (
            !$configuredKey ||
            !hash_equals($configuredKey, $validated['unlock_key'])
        ) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid developer access key.',
            ], 403);
        }

        $request->session()->put('developer_timer_settings_unlocked', true);

        return response()->json([
            'status' => 'success',
            'message' => 'Developer timer settings unlocked.',
        ]);
    }

    public function developerUnlock(Request $request)
    {
        $validated = $request->validate([
            'unlock_key' => ['required', 'string'],
        ]);

        $configuredKey = config('services.developer_mode.unlock_key');

        if (
            !$configuredKey ||
            !hash_equals($configuredKey, $validated['unlock_key'])
        ) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid developer access key.',
            ], 403);
        }

        $startedAt = now();
        $timerLimit = (int) config('services.developer_mode.default_timer', 60);

        $expiresAt = $startedAt->copy()->addMinutes($timerLimit);

        $request->session()->regenerate();

        $request->session()->put([
            'developer_mode' => true,
            'developer_mode_started_at' => $startedAt->toIso8601String(),
            'developer_mode_expires_at' => $expiresAt->toIso8601String(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Developer mode activated.',
            'redirect' => route('login'),
            'expires_in' => $timerLimit * 60,
        ]);
    }


    public function disableDeveloperMode(Request $request)
    {
        // Only administrators can turn off Developer Mode.
        abort_unless(
            $request->user() && $request->user()->hasRole('admin'),
            403,
            'You are not authorized to disable Developer Mode.'
        );

        $request->session()->forget([
            'developer_mode',
            'developer_mode_started_at',
            'developer_mode_expires_at',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Developer Mode has been turned off successfully.',
        ]);
    }
}
