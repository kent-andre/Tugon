<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CalendarController as AdminCalendar;
use App\Http\Controllers\Admin\DocumentRequestController as AdminDocuments;
use App\Http\Controllers\Admin\EmergencyTeamController;
use App\Http\Controllers\Admin\EvidencePhotoController;
use App\Http\Controllers\Admin\OfficialController;
use App\Http\Controllers\Admin\PhotoReviewController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminConcernController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BlotterController;
use App\Http\Controllers\ConcernController;
use App\Http\Controllers\ConcernStatusController;
use App\Http\Controllers\OfficialAccountController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Resident\AccountController;
use App\Http\Controllers\Resident\CalendarController as ResidentCalendar;
use App\Http\Controllers\Resident\DocumentRequestController as ResidentDocuments;
use App\Http\Controllers\Resident\PortalController;
use App\Http\Controllers\Resident\PushSubscriptionController;
use App\Http\Controllers\Resident\TourController;
use App\Http\Controllers\ResidentAccountController;
use App\Http\Controllers\ResidentAuthController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureResident;
use App\Http\Middleware\SetLocale;
use App\Support\AuditLog;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');
Route::view('/offline', 'offline')->name('offline'); // cached by public/sw.js and shown when there is no connection
Route::post('/concerns', [ConcernController::class, 'store'])->middleware('throttle:5,1,concerns')->name('concerns.store');
Route::get('/concerns/status/{code}', [ConcernStatusController::class, 'show'])
    ->where('code', '[A-Za-z0-9-]{1,30}')
    ->middleware('throttle:60,1,status');

Route::view('/login', 'auth.login', ['role' => 'resident'])->name('login');
Route::view('/admin-login', 'auth.login', ['role' => 'admin']);

// Resident login and registration (residents table)
Route::post('/login', [ResidentAuthController::class, 'login'])
    ->middleware('throttle:10,1,login')
    ->name('login.resident');
Route::post('/register', [ResidentAuthController::class, 'register'])->middleware('throttle:5,1,register');

// Official login (admins table)
Route::post('/admin-login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1,admin-login') // 5 tries per minute
    ->name('login.admin');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::get('/register', fn () => view('auth.register'));
Route::get('/emergency-hotlines', fn () => view('resident.emergency-hotlines'));
Route::get('/faq', fn () => view('resident.faq'));
// Language switch for the public site: remembered for this visit, then back to the same page
Route::get('/lang/{locale}', function (string $locale) {
    if (array_key_exists($locale, SetLocale::LOCALES)) {
        session(['locale' => $locale]);
    }

    return redirect()->back(fallback: url('/'));
})->where('locale', '[a-z]{2,3}')->name('lang.switch');

// Public site pages (the landing page used to hold all of these as sections)
Route::view('/report', 'public.report')->name('public.report');
Route::view('/about', 'public.about')->name('public.about');
// Signed-in residents keep their portal version of Services; everyone else sees the public page
Route::get('/services', fn () => view(session('resident_logged_in') ? 'resident.services' : 'public.services'))->name('public.services');
// Transparency totals moved to the public landing page
Route::redirect('/transparency', '/about#transparency')->name('resident.transparency');
Route::view('/check-status', 'check-status');

// Resident pages, need a signed-in resident
Route::middleware(EnsureResident::class)->group(function () {
    // Blotters start as a concern; officials file the blotter from it (BlotterController::storeFromConcern)
    Route::redirect('/blotter-report', '/submit-concern');
    Route::get('/profile', [PortalController::class, 'profile']);
    Route::get('/settings', fn () => view('resident.settings'));
    Route::get('/submit-concern', fn () => view('resident.submit-concern'));
});

Route::post('/logout', function () {
    $wasResident = session('resident_logged_in');

    if (session('admin_logged_in')) {
        AuditLog::record('Logged out', 'Accounts');
    }
    // New session and CSRF token, so nothing from the old login carries over
    session()->invalidate();
    session()->regenerateToken();

    // Residents land back on the login page with a confirmation; everyone else goes to the landing page
    if ($wasResident) {
        return redirect()->route('login')->with('status', __('You have logged out successfully.'));
    }

    return redirect('/');
})->name('logout');

// Admin pages, need an official login. Roles: captain, secretary, staff.
Route::middleware(EnsureAdmin::class)->prefix('admin')->group(function () {
    // Every official
    Route::get('/dashboard', [AdminConcernController::class, 'dashboard']);
    Route::get('/concerns', [AdminConcernController::class, 'index']);
    Route::post('/concerns/{code}', [AdminConcernController::class, 'update'])
        ->where('code', 'PB-[0-9]{4}-[A-Z0-9]{4,6}');
    Route::get('/map', [AdminConcernController::class, 'map']);
    Route::get('/blotters', [BlotterController::class, 'index']);
    Route::get('/password', [OfficialAccountController::class, 'passwordForm']);
    Route::post('/password', [OfficialAccountController::class, 'changePassword']);

    // Punong Barangay and Secretary
    Route::middleware('role:captain,secretary')->group(function () {
        Route::post('/concerns/{code}/blotter', [BlotterController::class, 'storeFromConcern'])
            ->where('code', 'PB-[0-9]{4}-[A-Z0-9]{4,6}');
        Route::post('/blotters/{blotter}', [BlotterController::class, 'update'])->whereNumber('blotter');
        Route::get('/blotters/{blotter}/summons', [BlotterController::class, 'printSummons'])->whereNumber('blotter');
        Route::get('/blotters/{blotter}/cfa', [BlotterController::class, 'printCfa'])->whereNumber('blotter');

        Route::get('/accounts', [ResidentAccountController::class, 'index']);
        Route::post('/accounts/{resident}/approve', [ResidentAccountController::class, 'approve'])->whereNumber('resident');
        Route::post('/accounts/{resident}/reject', [ResidentAccountController::class, 'reject'])->whereNumber('resident');
        Route::post('/accounts/{resident}/details', [ResidentAccountController::class, 'updateDetails'])->whereNumber('resident');
        Route::get('/accounts/{resident}/id', [ResidentAccountController::class, 'idPhoto'])->whereNumber('resident');

        Route::get('/audit-log', [AuditLogController::class, 'index']);
    });

    // Punong Barangay only
    Route::middleware('role:captain')->group(function () {
        Route::get('/official-accounts', [OfficialAccountController::class, 'index']);
        Route::post('/official-accounts', [OfficialAccountController::class, 'store']);
        Route::post('/official-accounts/{admin}', [OfficialAccountController::class, 'update'])->whereNumber('admin');
    });
});

// ===================== RESIDENT PASSWORD RESET (guests) =====================
Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'send'])->middleware('throttle:3,1,forgot-password')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->where('token', '[A-Za-z0-9]{64}')->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:10,1,reset-password')->name('password.update');

// ===================== ADMIN =====================
Route::middleware(EnsureAdmin::class)->prefix('admin')->name('admin.')->group(function () {

    // Calendar: every role can view; captain and secretary add, edit and delete.
    Route::get('/calendar', [AdminCalendar::class, 'index'])->name('calendar');
    Route::get('/calendar/feed', [AdminCalendar::class, 'feed'])->name('calendar.feed');
    Route::middleware('role:captain,secretary')->group(function () {
        Route::post('/calendar/events', [AdminCalendar::class, 'store'])->name('calendar.store');
        Route::put('/calendar/events/{event}', [AdminCalendar::class, 'update'])->whereNumber('event')->name('calendar.update');
        Route::delete('/calendar/events/{event}', [AdminCalendar::class, 'destroy'])->whereNumber('event')->name('calendar.destroy');
    });

    // Old 3D map link: redirects to /admin/map?view=3d
    Route::get('/map/3d', [AdminConcernController::class, 'map3d'])->name('map.3d');

    // Emergency team status on the dashboard: every official
    Route::post('/emergency-team', [EmergencyTeamController::class, 'update'])->name('emergency-team');

    // Concern photos: only logged-in officials can open them
    Route::get('/concerns/{code}/photo', [EvidencePhotoController::class, 'show'])
        ->where('code', 'PB-[0-9]{4}-[A-Z0-9]{4,6}')
        ->name('concerns.photo');

    // Photo check (Step 8): every official who handles concerns can mark a
    // flagged photo as OK or keep the flag.
    Route::post('/concerns/{code}/photo-review', [PhotoReviewController::class, 'update'])
        ->where('code', 'PB-[0-9]{4}-[A-Z0-9]{4,6}')
        ->name('concerns.photo-review');

    // "Fixed in Alejal" story for the home page (resolved reports only)
    Route::post('/concerns/{code}/story', [StoryController::class, 'update'])
        ->where('code', 'PB-[0-9]{4}-[A-Z0-9]{4,6}')
        ->name('concerns.story');

    // Document requests: captain and secretary. Staff only handle concerns
    // and view blotters (Step 5 roles).
    Route::middleware('role:captain,secretary')->group(function () {
        Route::get('/documents', [AdminDocuments::class, 'index'])->name('documents');
        Route::post('/documents/{document}', [AdminDocuments::class, 'update'])->whereNumber('document')->name('documents.update');
        Route::get('/documents/{document}/files/{index}', [AdminDocuments::class, 'file'])
            ->whereNumber(['document', 'index'])->name('documents.file');
        Route::get('/documents/{document}/print', [AdminDocuments::class, 'printDocument'])
            ->whereNumber('document')->name('documents.print');
    });

    // Public-facing content: captain and secretary only.
    Route::middleware('role:captain,secretary')->group(function () {
        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::post('/announcements/popup', [AnnouncementController::class, 'savePopup'])->name('announcements.popup');
        Route::post('/announcements/popup/toggle', [AnnouncementController::class, 'togglePopup'])->name('announcements.popup.toggle');
        Route::post('/announcements/{announcement}/popup', [AnnouncementController::class, 'useAsPopup'])->whereNumber('announcement')->name('announcements.use-as-popup');
        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->whereNumber('announcement')->name('announcements.update');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->whereNumber('announcement')->name('announcements.destroy');

        Route::get('/officials', [OfficialController::class, 'index'])->name('officials');
        Route::post('/officials', [OfficialController::class, 'store'])->name('officials.store');
        Route::put('/officials/{official}', [OfficialController::class, 'update'])->whereNumber('official')->name('officials.update');
        Route::delete('/officials/{official}', [OfficialController::class, 'destroy'])->whereNumber('official')->name('officials.destroy');
    });
});

// ===================== RESIDENT (logged in + approved) =====================
Route::middleware(EnsureResident::class)->group(function () {
    Route::get('/home', [PortalController::class, 'home'])->name('resident.home');
    Route::post('/tour/complete', TourController::class)->middleware('throttle:10,1,tour')->name('resident.tour.complete');
    Route::get('/announcements', [PortalController::class, 'announcements'])->name('resident.announcements');
    Route::get('/officials', [PortalController::class, 'officials'])->name('resident.officials');
    Route::get('/my-reports', [PortalController::class, 'myReports'])->name('resident.my-reports');

    // Settings > Change Password
    Route::post('/settings/password', [AccountController::class, 'updatePassword'])
        ->middleware('throttle:5,1,password')->name('resident.password');

    // Settings > Notifications (phone push notifications)
    Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])
        ->middleware('throttle:10,1,push')->name('resident.push.subscribe');
    Route::post('/push/unsubscribe', [PushSubscriptionController::class, 'destroy'])
        ->middleware('throttle:10,1,push')->name('resident.push.unsubscribe');

    Route::get('/calendar', [ResidentCalendar::class, 'index'])->name('resident.calendar');
    Route::get('/calendar/feed', [ResidentCalendar::class, 'feed'])->name('resident.calendar.feed');

    Route::get('/request-document', [ResidentDocuments::class, 'create'])->name('resident.request-document');
    Route::post('/request-document/{type}', [ResidentDocuments::class, 'store'])
        ->whereIn('type', ['clearance', 'residency', 'indigency', 'business', 'vaccination', 'id'])
        ->middleware('throttle:10,1,documents')
        ->name('resident.request-document.store');
});

// Emergency team status the landing page checks every minute (public)
Route::get('/emergency-team/status', [EmergencyTeamController::class, 'status'])->name('emergency-team.status');
