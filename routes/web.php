<?php

use App\Http\Controllers\AdminCommitteeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\MemberRegistrationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - CF Club (Community Fitness Club)
|--------------------------------------------------------------------------
*/

// Public Registration & Portal Routes
Route::get('/', [MemberRegistrationController::class, 'index'])->name('home');
Route::get('/register', [MemberRegistrationController::class, 'create'])->name('register');
Route::post('/register', [MemberRegistrationController::class, 'store'])->name('register.store');
Route::get('/registration/success/{form_id}', [MemberRegistrationController::class, 'success'])->name('registration.success');
Route::get('/status', [MemberRegistrationController::class, 'status'])->name('status.check');
Route::post('/status', [MemberRegistrationController::class, 'status'])->name('status.query');
Route::get('/guidelines', [MemberRegistrationController::class, 'guidelines'])->name('guidelines');

// Printable Form & Digital ID Card
Route::get('/print-form/{form_id}', [MemberRegistrationController::class, 'printForm'])->name('print.form');
Route::get('/id-card/{id}', [MemberRegistrationController::class, 'idCard'])->name('id.card');

// Public Committee Roster & Separate Committee Application Form (Strictly for Registered Members)
Route::get('/committees', [CommitteeController::class, 'index'])->name('committees.index');
Route::get('/committee/apply', [CommitteeController::class, 'createApplication'])->name('committee.apply');
Route::post('/committee/apply', [CommitteeController::class, 'storeApplication'])->name('committee.apply.store');
Route::get('/committee/lookup-member', [CommitteeController::class, 'lookupMember'])->name('committee.lookup.member');
Route::get('/committee/apply/success/{app_no}', [CommitteeController::class, 'applicationSuccess'])->name('committee.apply.success');

// Unified Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Authenticated Route Redirection
Route::get('/dashboard', function () {
    if (!Auth::check()) return redirect()->route('login');
    $user = Auth::user();
    if ($user->isAdmin() || $user->hasRole('super_admin') || $user->hasRole('admin') || $user->hasRole('verifier')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('member.dashboard');
})->middleware('auth')->name('dashboard');

// Member Protected Portal Routes
Route::middleware(['auth'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [MemberDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [MemberDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [MemberDashboardController::class, 'updatePassword'])->name('password.update');
});

// Admin Protected Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('index');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Members Management & Verification
    Route::get('/members', [AdminController::class, 'members'])->name('members.index');
    Route::get('/members/{id}', [AdminController::class, 'show'])->name('members.show');
    Route::get('/members/{id}/edit', [AdminController::class, 'edit'])->name('members.edit');
    Route::put('/members/{id}', [AdminController::class, 'update'])->name('members.update');
    Route::post('/members/{id}/verify', [AdminController::class, 'verifyMember'])->name('members.verify');
    Route::post('/members/{id}/status', [AdminController::class, 'updateStatus'])->name('members.status');
    Route::delete('/members/{id}', [AdminController::class, 'destroy'])->name('members.destroy');
    
    // Committee Management System
    Route::get('/committees', [AdminCommitteeController::class, 'index'])->name('committees.index');
    Route::post('/committees', [AdminCommitteeController::class, 'store'])->name('committees.store');
    Route::get('/committees/{id}', [AdminCommitteeController::class, 'show'])->name('committees.show');
    Route::put('/committees/{id}', [AdminCommitteeController::class, 'update'])->name('committees.update');
    Route::delete('/committees/{id}', [AdminCommitteeController::class, 'destroy'])->name('committees.destroy');
    Route::post('/committees/{id}/members', [AdminCommitteeController::class, 'addMember'])->name('committees.members.add');
    Route::delete('/committees/{id}/members/{member_id}', [AdminCommitteeController::class, 'removeMember'])->name('committees.members.remove');
    Route::get('/committee-applications', [AdminCommitteeController::class, 'applications'])->name('committee.applications');
    Route::post('/committee-applications/{id}/approve', [AdminCommitteeController::class, 'approveApplication'])->name('committee.applications.approve');

    // Super Admin: Admin Users & Role Permissions
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Export
    Route::get('/export/csv', [AdminController::class, 'exportCsv'])->name('export.csv');
});

// cPanel Deployment & Maintenance Routes (Protected by Secret Key or Super Admin)
Route::prefix('cpanel-deploy')->name('cpanel.')->group(function () {
    Route::get('/', [\App\Http\Controllers\CpanelDeployController::class, 'dashboard'])->name('dashboard');
    Route::post('/migrate', [\App\Http\Controllers\CpanelDeployController::class, 'migrate'])->name('migrate');
    Route::post('/seed', [\App\Http\Controllers\CpanelDeployController::class, 'seed'])->name('seed');
    Route::post('/storage-link', [\App\Http\Controllers\CpanelDeployController::class, 'storageLink'])->name('storage-link');
    Route::post('/optimize', [\App\Http\Controllers\CpanelDeployController::class, 'optimize'])->name('optimize');
});
