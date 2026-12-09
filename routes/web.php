<?php

use App\Http\Controllers\WelcomePageController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\SpecialistController;
use App\Http\Controllers\SpecialistCardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\GlobalAjaxController;
use App\Http\Controllers\PatientSummaryHelperController;
use App\Http\Controllers\PatientDocumentHelperController;
use App\Http\Controllers\PatientPhotoHelperController;
use App\Http\Controllers\PatientEmergencyHelperController;
use App\Http\Controllers\PatientDraftHelperController;

use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientInfoController;
use App\Http\Controllers\PatientDraftController;
use App\Http\Controllers\PatientMeetingController;
use App\Http\Controllers\PatientEmergencyController;
use App\Http\Controllers\PatientCancerPhotoController;
use App\Http\Controllers\ReportController;

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\SystemUserController;
use App\Http\Controllers\UserDeviceController;
use App\Http\Controllers\BanUserController;
use App\Http\Controllers\BannedDeviceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SystemProblemController;
use App\Http\Controllers\SystemProblemNotifyController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\Auth\LoginController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', [WelcomePageController::class, 'index'])->name('welcome');
Route::post('/system-problem/store', [WelcomePageController::class, 'system_problem_store'])->name('system_problem.store');

//Specialist Part
Route::get('/prof-dr-akm-fazlul-hoque', [WelcomePageController::class, 'doc_1'])->name('doc_1');
Route::get('/dr-asif-almas-haque', [WelcomePageController::class, 'doc_2'])->name('doc_2');
Route::get('/dr-fatema-sharmin-anny', [WelcomePageController::class, 'doc_3'])->name('doc_3');
Route::get('/dr-sakib-sarwat-haque', [WelcomePageController::class, 'doc_4'])->name('doc_4');
Route::get('/dr-asma-husain-noora', [WelcomePageController::class, 'doc_5'])->name('doc_5');

//Facility Part 
Route::get('/emergency-department', [WelcomePageController::class, 'facility_1_emergency'])->name('facility_1');
Route::get('/intensive-care-unit-icu', [WelcomePageController::class, 'facility_2_icu'])->name('facility_2');
Route::get('/operation-theater-ot', [WelcomePageController::class, 'facility_3_ot'])->name('facility_3');
Route::get('/post-operative-recovery-room', [WelcomePageController::class, 'facility_4_post_op'])->name('facility_4');
Route::get('/ward', [WelcomePageController::class, 'facility_5_ward'])->name('facility_5');
Route::get('/cabin', [WelcomePageController::class, 'facility_6_cabin'])->name('facility_6');
Route::get('/laboratory', [WelcomePageController::class, 'facility_7_laboratory'])->name('facility_7');
Route::get('/radiology-and-imaging', [WelcomePageController::class, 'facility_8_radiology_and_image'])->name('facility_8');
Route::get('/ecg', [WelcomePageController::class, 'facility_9_ecg'])->name('facility_9');
Route::get('/colonoscopy', [WelcomePageController::class, 'facility_10_colonoscopy'])->name('facility_10');
Route::get('/pharmacy', [WelcomePageController::class, 'facility_11_pharmacy'])->name('facility_11');
Route::get('/24-hour-ambulance-service', [WelcomePageController::class, 'facility_12_emergency'])->name('facility_12');

Route::get('/user_profile', function () {
    return view('user_profile');
})->middleware(['auth', 'verified'])->name('profile');

//Route::group(['middleware' => ['auth', 'permission']], function () {
Route::group(['middleware' => ['auth', 'check_banned_device', 'detect.attack', 'permission']],  function () {
    // Profile Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/system_dashboard', [DashboardController::class, 'system_index'])->name('dashboard.system');
    Route::get('/global-search', [DashboardController::class, 'globalSearch'])->name('global.search');
    Route::get('/search/result', [DashboardController::class, 'searchResult'])->name('search.result');

    // Organization Routes
    Route::resource('organizations', OrganizationController::class);

    // Specialist Routes
    Route::resource('specialists', SpecialistController::class);
    Route::resource('specialist-cards', SpecialistCardController::class);

    Route::get('/user_profile', [ProfileController::class, 'user_profile_show'])->name('user_profile_show');
    Route::get('/user_profile_edit', [ProfileController::class, 'user_profile_edit'])->name('user_profile_edit');
    Route::put('/user_profile_edit', [ProfileController::class, 'user_profile_update'])->name('user_profile_update');

    // Global Patient AJAX
    Route::get('/ajax/patients/search', [GlobalAjaxController::class, 'patientAjax'])->name('ajax.patients.search');
    Route::get('/ajax/patients/{patient}', [GlobalAjaxController::class, 'patientDetails'])->name('ajax.patient.details');
    Route::get('/patients/{patient}/info', [PatientInfoController::class, 'show'])->name('patients.info');
    Route::get('patients/{id}/modal-details', [GlobalAjaxController::class, 'getModalDetails'])->name('patients.modal_details');
    Route::post('patients/summary/search', [PatientSummaryHelperController::class, 'patientSummarySearch'])->name('patients.summary.search');
    Route::get('patients/summary/animation/{patient}', [PatientSummaryHelperController::class, 'patientSummaryAnimation'])->name('patients.summary.animation');

    Route::post('patients/document-search', [PatientDocumentHelperController::class, 'patientDocumentSearch'])->name('patients.document.search');
    Route::get('patients/{patient}/document-contents', [PatientDocumentHelperController::class, 'patientDocumentContents'])->name('patients.document.contents');
    Route::post('patients/photo-search', [PatientPhotoHelperController::class, 'patientPhotoSearch'])->name('patients.photo.search');
    Route::get('patients/{patient}/cancer-photo-contents', [PatientPhotoHelperController::class, 'patientCancerPhotoContents'])->name('patients.cancer.photo.contents');

    Route::post('/patients/emergency', [PatientEmergencyHelperController::class, 'updateEmergency'])->name('patients.emergency');

    Route::post('patients/drafts/save', [PatientDraftHelperController::class, 'saveDraft'])->name('patients.drafts.save');
    Route::get('patients/drafts/pending', [PatientDraftHelperController::class, 'pendingDrafts'])->name('patients.drafts.pending');
    Route::get('patients/drafts/{draft}', [PatientDraftHelperController::class, 'showDraft'])->name('patients.drafts.show');
    Route::delete('patients/drafts/{draft}', [PatientDraftHelperController::class, 'destroyDraft'])->name('patients.drafts.destroy');

    Route::get('patients/referred', [PatientController::class, 'patient_referred'])->name('patients.recommend');
    Route::post('patients/export-excel', [PatientController::class, 'exportExcel'])->name('patients.export.excel');
    Route::post('patients/export-pdf', [PatientController::class, 'exportPdf'])->name('patients.export.pdf');
    Route::post('patients/import-excel', [PatientController::class, 'importExcel'])->name('patients.import.excel');
    Route::post('patients/import-word', [PatientController::class, 'importWord'])->name('patients.import.word');
    Route::get('patients/{id}/print-card', [PatientController::class, 'printCard'])->name('patients.print_card');
    Route::get('patients/card-list', [PatientController::class, 'patientCardList',])->name('patients.card.list.index');
    Route::get('patients/card-list/search', [PatientController::class, 'patientCardListSearch',])->name('patients.card.list.search');
    Route::post('patients/delete-selected', [PatientController::class, 'deleteSelected'])->name('patients.delete_selected');
    Route::resource('patients', PatientController::class);

    Route::resource('patient_emergencies', PatientEmergencyController::class);

    Route::get('patients/{patient}/cancer-photos', [PatientCancerPhotoController::class, 'patientCancerPhotos'])->name('patients.cancer.photos');
    Route::post('patient-cancer-photos/sync', [PatientCancerPhotoController::class, 'patientsSync'])->name('patient-cancer-photos.sync');
    Route::resource('patient-cancer-photos', PatientCancerPhotoController::class);
    Route::get('patient_meetings/list', [PatientMeetingController::class, 'list'])->name('patient_meetings.list');
    Route::get('patient-meetings/today', [PatientMeetingController::class, 'today'])->name('patient_meetings.today');
    Route::get('patient_meetings/history/{specialist}', [PatientMeetingController::class, 'patientsHistory'])->name('patient_meetings.history');
    Route::resource('patient_meetings', PatientMeetingController::class);

    //Report Module
    Route::get('daily_report', [ReportController::class, 'daily_report'])->name('report.daily');
    Route::get('daily_report/pdf', [ReportController::class, 'daily_report_pdf'])->name('report.daily.pdf');
    Route::get('reports/weekly', [ReportController::class, 'weekly_report'])->name('report.weekly');
    Route::get('reports/weekly/pdf', [ReportController::class, 'weekly_report_pdf'])->name('report.weekly.pdf');
    Route::get('reports/monthly', [ReportController::class, 'monthly_report'])->name('report.monthly');
    Route::get('reports/monthly/pdf', [ReportController::class, 'monthly_report_pdf'])->name('report.monthly.pdf');
    Route::get('reports/yearly', [ReportController::class, 'yearly_report'])->name('report.yearly');
    Route::get('reports/yearly/pdf', [ReportController::class, 'yearly_report_pdf'])->name('report.yearly.pdf');
    Route::get('daily_report/excel', [ReportController::class, 'daily_report_excel'])->name('report.daily.excel');
    Route::get('reports/weekly/excel', [ReportController::class, 'weekly_report_excel'])->name('report.weekly.excel');
    Route::get('reports/monthly/excel', [ReportController::class, 'monthly_report_excel'])->name('report.monthly.excel');
    Route::get('reports/yearly/excel', [ReportController::class, 'yearly_report_excel'])->name('report.yearly.excel');

    //Setting Management
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    Route::post('/permissions/delete-selected', [PermissionController::class, 'deleteSelected'])->name('permissions.deleteSelected');
    Route::resource('ban_users', BanUserController::class);
    Route::resource('banned_devices', BannedDeviceController::class);
    Route::post('system-problems/notify/{systemProblem}', [SystemProblemController::class, 'notify'])->name('system_problems.notify');
    Route::post('/system-problems/{id}/remarks', [SystemProblemController::class, 'saveRemarks'])->name('system_problems.remarks');
    Route::resource('system_problems', SystemProblemController::class);
    Route::post('/user_devices/{id}/ban', [UserDeviceController::class, 'ban'])->name('user_devices.ban');
    Route::post('/user_devices/{id}/unban', [UserDeviceController::class, 'unban'])->name('user_devices.unban');
    Route::resource('user_devices', UserDeviceController::class);
    Route::post('/system-users/{user}/change-password', [SystemUserController::class, 'updatePassword'])->name('system_users.password.update');
    Route::resource('system_users', SystemUserController::class);
    Route::resource('security_logs', SecurityController::class);

    //Setting 
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::get('/settings/password_policy', [SettingController::class, 'password_policy'])->name('settings.password_policy');
    Route::get('/settings/2fa', [SettingController::class, 'show2FA'])->name('settings.2fa');
    Route::post('/settings/toggle-2fa', [SettingController::class, 'toggle2FA'])->name('settings.toggle2fa');
    Route::get('/settings/2fa/resend', [SettingController::class, 'resend'])->name('settings.2fa.resend');
    Route::post('/settings/2fa/verify', [SettingController::class, 'verify'])->name('settings.2fa.verify');
    Route::get('settings/notifications', [SettingController::class, 'notificationSettings'])->name('settings.notification.index');
    Route::post('settings/notifications', [SettingController::class, 'notificationUpdate'])->name('settings.notification.update');
    Route::post('settings/notifications/test', [SettingController::class, 'sendTestNotification'])->name('settings.notification.test');
    Route::get('/settings/timeout', [SettingController::class, 'showTimeout'])->name('settings.timeout');
    Route::post('/settings/timeout', [SettingController::class, 'updateTimeout'])->name('settings.timeout.update');
    Route::get('/settings/database-backup', [SettingController::class, 'databaseBackup'])->name('settings.database.backup');
    Route::post('/settings/database-backup/download', [SettingController::class, 'downloadDatabase'])->name('settings.database.backup.download');
    Route::get('/settings/logs', [SettingController::class, 'logs'])->name('settings.logs');
    Route::post('/settings/logs/clear', [SettingController::class, 'clearLogs'])->name('settings.clearLogs');
    Route::get('/settings/maintenance', [SettingController::class, 'maintenance'])->name('settings.maintenance');
    Route::post('/settings/maintenance', [SettingController::class, 'maintenanceUpdate'])->name('settings.maintenance.update');
    Route::get('/settings/language', [SettingController::class, 'language'])->name('settings.language');
    Route::post('/settings/language/update', [SettingController::class, 'updateLanguage'])->name('settings.language.update');
    Route::get('/settings/datetime', [SettingController::class, 'dateTime'])->name('settings.datetime');
    Route::post('/settings/datetime/update', [SettingController::class, 'updateDateTime'])->name('settings.datetime.update');
    Route::get('/settings/theme', [SettingController::class, 'theme'])->name('settings.theme');
    Route::post('/settings/theme/update', [SettingController::class, 'updateTheme'])->name('settings.theme.update');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity.logs.index');
    Route::delete('/activity-logs/{id}', [ActivityLogController::class, 'destroy'])->name('activity.logs.destroy');
});

require __DIR__ . '/auth.php';
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');
