<?php

use App\Http\Controllers\AdminCommitteeController;
use App\Http\Controllers\AdminComplaintController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminEventController;
use App\Http\Controllers\AdminEventParticipantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\MemberRegistrationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Chandrima Fitness Club
|--------------------------------------------------------------------------
*/

// Public Registration & Portal Routes
Route::get('/', [MemberRegistrationController::class, 'index'])->name('home');
Route::get('/register', [MemberRegistrationController::class, 'create'])->name('register');
Route::post('/register', [MemberRegistrationController::class, 'store'])->middleware('throttle:15,10,register-store:')->name('register.store');
Route::get('/registration/success/{form_id}', [MemberRegistrationController::class, 'success'])->name('registration.success');
Route::get('/status', [MemberRegistrationController::class, 'status'])->name('status.check');
Route::post('/status', [MemberRegistrationController::class, 'status'])->middleware('throttle:10,10,status-query:')->name('status.query');
Route::get('/guidelines', [MemberRegistrationController::class, 'guidelines'])->name('guidelines');

// Public Events & Event-wise Fund Collection Portal
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
Route::post('/events/{slug}/donate', [EventController::class, 'donate'])->middleware('throttle:10,10,events-donate:')->name('events.donate');
Route::get('/events/receipt/{receipt_no}', [EventController::class, 'receipt'])->name('events.receipt');

// Public Complaints & Feedback Portal
Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
Route::post('/complaints', [ComplaintController::class, 'store'])->middleware('throttle:5,10,complaints-store:')->name('complaints.store');
Route::get('/complaints/track', [ComplaintController::class, 'track'])->middleware('throttle:20,1,complaints-track:')->name('complaints.track');
Route::get('/complaints/lookup-member', [ComplaintController::class, 'memberLookup'])->middleware('throttle:15,1,complaints-lookup-member:')->name('complaints.lookup.member');

// Printable Form & Digital ID Card
Route::get('/print-form/{form_id}', [MemberRegistrationController::class, 'printForm'])->name('print.form');
Route::get('/id-card/{id}', [MemberRegistrationController::class, 'idCard'])->name('id.card');

// Public Committee Roster & Separate Committee Application Form (Strictly for Registered Members)
Route::get('/committees', [CommitteeController::class, 'index'])->middleware(['noscrape', 'throttle:30,1,committees-index:'])->name('committees.index');
Route::get('/benefits', [\App\Http\Controllers\PartnerController::class, 'index'])->name('benefits');
Route::get('/members', [\App\Http\Controllers\MemberDirectoryController::class, 'index'])->middleware(['noscrape', 'throttle:30,1,members-directory:'])->name('members.directory');
Route::get('/committee/apply', [CommitteeController::class, 'createApplication'])->name('committee.apply');
Route::post('/committee/apply', [CommitteeController::class, 'storeApplication'])->middleware('throttle:5,10,committee-apply-store:')->name('committee.apply.store');
Route::get('/committee/lookup-member', [CommitteeController::class, 'lookupMember'])->middleware('throttle:15,1,committee-lookup-member:')->name('committee.lookup.member');
Route::get('/committee/apply/success/{app_no}', [CommitteeController::class, 'applicationSuccess'])->name('committee.apply.success');

// Unified Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,login-submit:')->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Member Portal Protected Routes (For logged-in members)
Route::middleware(['auth'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [MemberDashboardController::class, 'profile'])->name('profile');
    Route::match(['post', 'put'], '/profile', [MemberDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/change-password', [MemberDashboardController::class, 'changePassword'])->name('password.change');
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showAdminLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'adminLogin'])->middleware('throttle:5,1,login-submit:')->name('login.submit');
    Route::post('/logout', [AuthController::class, 'adminLogout'])->name('logout');
});

// Admin Panel Routes (Protected by auth and role)
Route::middleware(['auth', 'role:super_admin|admin|verifier|event_manager', 'event.scope'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [AdminController::class, 'dashboard'])->name('index');

    // Member Management & Verification System
    Route::get('/members', [AdminController::class, 'members'])->name('members.index');
    Route::get('/members/list-pdf', [AdminController::class, 'membersPdf'])->middleware('role:super_admin')->name('members.pdf');
    Route::get('/members/list-pdf/download', [AdminController::class, 'membersPdfDownload'])->middleware(['role:super_admin', 'throttle:10,1,members-pdf-download:'])->name('members.pdf.download');
    Route::get('/members/{id}', [AdminController::class, 'show'])->name('members.show');
    Route::get('/members/{id}/edit', [AdminController::class, 'edit'])->name('members.edit');
    Route::put('/members/{id}', [AdminController::class, 'update'])->name('members.update');
    Route::post('/members/{id}/verify', [AdminController::class, 'verifyMember'])->name('members.verify');
    Route::post('/members/{id}/status', [AdminController::class, 'updateStatus'])->name('members.status');
    Route::delete('/members/{id}', [AdminController::class, 'destroy'])->middleware('role:super_admin')->name('members.destroy');
    
    // Committee Management System
    Route::get('/committees', [AdminCommitteeController::class, 'index'])->name('committees.index');
    Route::post('/committees', [AdminCommitteeController::class, 'store'])->middleware('role:super_admin|admin')->name('committees.store');
    Route::get('/committees/{id}', [AdminCommitteeController::class, 'show'])->name('committees.show');
    Route::put('/committees/{id}', [AdminCommitteeController::class, 'update'])->middleware('role:super_admin|admin')->name('committees.update');
    Route::delete('/committees/{id}', [AdminCommitteeController::class, 'destroy'])->middleware('role:super_admin')->name('committees.destroy');
    Route::post('/committees/{id}/members', [AdminCommitteeController::class, 'addMember'])->middleware('role:super_admin|admin')->name('committees.members.add');
    Route::delete('/committees/{id}/members/{member_id}', [AdminCommitteeController::class, 'removeMember'])->middleware('role:super_admin')->name('committees.members.remove');
    Route::get('/committee-applications', [AdminCommitteeController::class, 'applications'])->name('committee.applications');
    Route::post('/committee-applications/toggle', [AdminCommitteeController::class, 'toggleApplications'])->middleware('role:super_admin')->name('committee.applications.toggle');
    Route::post('/committee-applications/{id}/approve', [AdminCommitteeController::class, 'approveApplication'])->middleware('role:super_admin|admin')->name('committee.applications.approve');

    // Event & Fund Collection Management
    Route::get('/events', [AdminEventController::class, 'index'])->middleware('role:super_admin|admin|event_manager')->name('events.index');
    Route::get('/events/create', [AdminEventController::class, 'create'])->middleware('role:super_admin|admin|event_manager')->name('events.create');
    Route::post('/events', [AdminEventController::class, 'store'])->middleware('role:super_admin|admin|event_manager')->name('events.store');
    Route::get('/events/{id}/edit', [AdminEventController::class, 'edit'])->middleware('role:super_admin|admin|event_manager')->name('events.edit');
    Route::put('/events/{id}', [AdminEventController::class, 'update'])->middleware('role:super_admin|admin|event_manager')->name('events.update');
    Route::delete('/events/{id}', [AdminEventController::class, 'destroy'])->middleware('role:super_admin')->name('events.destroy');
    Route::get('/events/{id}/donations', [AdminEventController::class, 'donations'])->middleware('role:super_admin|admin|event_manager')->name('events.donations');
    Route::get('/events/{id}/donations/export', [AdminEventController::class, 'exportDonations'])->middleware('role:super_admin|admin|event_manager')->name('events.donations.export');
    Route::post('/events/{id}/donations/cash', [AdminEventController::class, 'storeCashDonation'])->middleware('role:super_admin|admin|event_manager')->name('events.donations.cash');
    Route::get('/events/{id}/accounts', [AdminEventController::class, 'accounts'])->middleware('role:super_admin|admin|event_manager')->name('events.accounts');
    Route::get('/events/{id}/accounts/export', [AdminEventController::class, 'exportAccounts'])->middleware('role:super_admin|admin|event_manager')->name('events.accounts.export');
    Route::post('/events/{id}/expenses', [AdminEventController::class, 'storeExpense'])->middleware('role:super_admin|admin|event_manager')->name('events.expenses.store');
    Route::delete('/expenses/{expenseId}', [AdminEventController::class, 'destroyExpense'])->middleware('role:super_admin')->name('events.expenses.destroy');
    Route::get('/events/{id}/sponsors', [AdminEventController::class, 'sponsors'])->middleware('role:super_admin|admin|event_manager')->name('events.sponsors');
    Route::post('/events/{id}/sponsors', [AdminEventController::class, 'storeSponsor'])->middleware('role:super_admin|admin|event_manager')->name('events.sponsors.store');
    Route::put('/sponsors/{sponsorId}', [AdminEventController::class, 'updateSponsor'])->middleware('role:super_admin|admin|event_manager')->name('events.sponsors.update');
    Route::delete('/sponsors/{sponsorId}', [AdminEventController::class, 'destroySponsor'])->middleware('role:super_admin')->name('events.sponsors.destroy');
    // Event participants (members + guests, member fee / guest fee)
    Route::middleware('role:super_admin|admin|event_manager')->group(function () {
        Route::get('/events/{id}/report.pdf', [AdminEventController::class, 'reportPdf'])->middleware('throttle:10,1,events-report:')->name('events.report');
        Route::get('/events/{id}/participants', [AdminEventParticipantController::class, 'index'])->name('events.participants');
        Route::get('/events/{id}/participants/search', [AdminEventParticipantController::class, 'search'])->name('events.participants.search');
        Route::post('/events/{id}/participants/members', [AdminEventParticipantController::class, 'storeMembers'])->name('events.participants.members');
        Route::post('/events/{id}/participants/guest', [AdminEventParticipantController::class, 'storeGuest'])->name('events.participants.guest');
        Route::get('/events/{id}/participants/pdf', [AdminEventParticipantController::class, 'pdf'])->middleware('throttle:10,1,events-participants-pdf:')->name('events.participants.pdf');
        Route::put('/participants/{pid}', [AdminEventParticipantController::class, 'update'])->name('events.participants.update');
        Route::delete('/participants/{pid}', [AdminEventParticipantController::class, 'destroy'])->name('events.participants.destroy');
        Route::post('/participants/{pid}/pay', [AdminEventParticipantController::class, 'pay'])->name('events.participants.pay');
    });
    Route::post('/donations/{id}/status', [AdminEventController::class, 'updateDonationStatus'])->middleware('role:super_admin|admin|event_manager')->name('donations.status');

    // Complaint & Feedback Management
    Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{id}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::post('/complaints/{id}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.status');
    Route::delete('/complaints/{id}', [AdminComplaintController::class, 'destroy'])->middleware('role:super_admin')->name('complaints.destroy');

    // Site Settings & SEO Configuration
    // Member discounts / partner businesses
    Route::get('/partners', [\App\Http\Controllers\PartnerController::class, 'adminIndex'])->middleware('role:super_admin|admin')->name('partners.index');
    Route::post('/partners', [\App\Http\Controllers\PartnerController::class, 'store'])->middleware('role:super_admin|admin')->name('partners.store');
    Route::put('/partners/{id}', [\App\Http\Controllers\PartnerController::class, 'update'])->middleware('role:super_admin|admin')->name('partners.update');
    Route::delete('/partners/{id}', [\App\Http\Controllers\PartnerController::class, 'destroy'])->middleware('role:super_admin')->name('partners.destroy');

    // SMS Gateway & Group SMS
    Route::get('/sms', [\App\Http\Controllers\AdminSmsController::class, 'index'])->name('sms.index');
    Route::post('/sms/settings', [\App\Http\Controllers\AdminSmsController::class, 'saveSettings'])->middleware('role:super_admin')->name('sms.settings');
    Route::post('/sms/birthday', [\App\Http\Controllers\AdminSmsController::class, 'saveBirthday'])->middleware('role:super_admin')->name('sms.birthday');
    Route::post('/sms/welcome', [\App\Http\Controllers\AdminSmsController::class, 'saveWelcome'])->middleware('role:super_admin')->name('sms.welcome');
    Route::post('/sms/test', [\App\Http\Controllers\AdminSmsController::class, 'test'])->middleware('throttle:5,1,sms-test:')->middleware('role:super_admin')->name('sms.test');
    Route::post('/sms/count', [\App\Http\Controllers\AdminSmsController::class, 'count'])->middleware('role:super_admin')->name('sms.count');
    Route::post('/sms/send', [\App\Http\Controllers\AdminSmsController::class, 'send'])->middleware('throttle:10,1,sms-send:')->middleware('role:super_admin')->name('sms.send');

    Route::get('/settings', [\App\Http\Controllers\AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\AdminSettingController::class, 'update'])->middleware('role:super_admin|admin')->name('settings.update');

    // Super Admin: Admin Users & Role Permissions
    Route::get('/logs', [\App\Http\Controllers\AdminLogController::class, 'index'])->middleware('role:super_admin')->name('logs.index');
    Route::post('/logs/clear', [\App\Http\Controllers\AdminLogController::class, 'clear'])->middleware('role:super_admin')->name('logs.clear');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->middleware('role:super_admin')->name('users.destroy');

    // Export
    Route::get('/export/csv', [AdminController::class, 'exportCsv'])->middleware('role:super_admin')->name('export.csv');
});

// cPanel Deployment & Maintenance Routes (Protected by Secret Key or Super Admin)
Route::prefix('cpanel-deploy')->name('cpanel.')->group(function () {
    Route::get('/', [\App\Http\Controllers\CpanelDeployController::class, 'dashboard'])->name('dashboard');
    Route::post('/migrate', [\App\Http\Controllers\CpanelDeployController::class, 'migrate'])->name('migrate');
    Route::post('/seed', [\App\Http\Controllers\CpanelDeployController::class, 'seed'])->name('seed');
    Route::post('/storage-link', [\App\Http\Controllers\CpanelDeployController::class, 'storageLink'])->name('storage-link');
    Route::post('/optimize', [\App\Http\Controllers\CpanelDeployController::class, 'optimize'])->name('optimize');
});

// Safe Media & Storage Streaming Routes (Guarantees photos & uploads always serve 200 OK without 403 Forbidden on cPanel)
$serveFileHandler = function ($path) {
    // Strip redundant prefix if present in URL (e.g. app/public/ or public/)
    $cleanPath = preg_replace('#^(app/public/|public/)#i', '', ltrim($path, '/'));
    $baseDir = realpath(storage_path('app/public'));
    $filePath = realpath(storage_path('app/public/' . $cleanPath));

    // Block path traversal (../) and anything outside storage/app/public
    if (!$baseDir || !$filePath || !str_starts_with($filePath, $baseDir . DIRECTORY_SEPARATOR) || !is_file($filePath)) {
        abort(404);
    }
    
    $mimeType = match (strtolower(pathinfo($filePath, PATHINFO_EXTENSION))) {
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'pdf' => 'application/pdf',
        'ico' => 'image/x-icon',
        default => @mime_content_type($filePath) ?: 'application/octet-stream',
    };

    return response()->file($filePath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
};

Route::get('/media/{path}', $serveFileHandler)->where('path', '.*')->middleware(['noscrape', 'throttle:150,1,media:'])->name('media.file');
Route::get('/storage/{path}', $serveFileHandler)->where('path', '.*')->middleware(['noscrape', 'throttle:150,1,media:'])->name('storage.fallback');
