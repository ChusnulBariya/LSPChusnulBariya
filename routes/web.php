<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\User\AnnouncementController as UserAnnouncementController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ComplaintController as UserComplaintController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\PaymentController as UserPaymentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserVerificationController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\BillController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\ComplaintCategoryController;
use App\Http\Controllers\Admin\ComplaintTypeController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ActivityLogController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Auth Routes (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest', 'prevent.back'])->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'adminLogin']);

    // Password Reset
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user', 'prevent.back'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/announcements', [UserAnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/{announcement}', [UserAnnouncementController::class, 'show'])->name('announcements.show');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Payments (Merchant only)
    Route::get('/payments', [UserPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [UserPaymentController::class, 'show'])->name('payments.show');
    Route::post('/payments/{payment}/pay', [UserPaymentController::class, 'pay'])->name('payments.pay');
    Route::get('/payments/{payment}/proof', [UserPaymentController::class, 'downloadProof'])->name('payments.proof');

    // Complaints (requires verified account)
    Route::middleware('verified.account')->group(function () {
        Route::get('/complaints', [UserComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [UserComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [UserComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/{complaint}', [UserComplaintController::class, 'show'])->name('complaints.show');
    });

    // API for dynamic form
    Route::get('/api/categories/{category}/types', [UserComplaintController::class, 'getTypesByCategory'])->name('api.category.types');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin', 'prevent.back'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // User verification
    Route::get('/users', [UserVerificationController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserVerificationController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/verify', [UserVerificationController::class, 'verify'])->name('users.verify');
    Route::patch('/users/{user}/reject', [UserVerificationController::class, 'reject'])->name('users.reject');

    // Complaints
    Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::get('/complaints/{complaint}/video', [AdminComplaintController::class, 'streamVideo'])->name('complaints.video');
    Route::patch('/complaints/{complaint}/status', [AdminComplaintController::class, 'updateStatus'])->name('complaints.update-status');

    // Bill Management (Daftar Tagihan)
    Route::get('/bills', [BillController::class, 'index'])->name('bills.index');
    Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
    Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
    Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');
    Route::get('/bills/{bill}/edit', [BillController::class, 'edit'])->name('bills.edit');
    Route::put('/bills/{bill}', [BillController::class, 'update'])->name('bills.update');
    Route::patch('/bills/{bill}/cancel', [BillController::class, 'cancel'])->name('bills.cancel');

    // Payment verification
    Route::get('/payments', [PaymentVerificationController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [PaymentVerificationController::class, 'show'])->name('payments.show');
    Route::patch('/payments/{payment}/approve', [PaymentVerificationController::class, 'approve'])->name('payments.approve');
    Route::patch('/payments/{payment}/reject', [PaymentVerificationController::class, 'reject'])->name('payments.reject');
    Route::get('/payments/{payment}/proof', [PaymentVerificationController::class, 'downloadProof'])->name('payments.proof');

    // Payment settings (Pengaturan Pembayaran)
    Route::get('/payment-settings', [PaymentSettingController::class, 'edit'])->name('payments.settings');
    Route::put('/payment-settings', [PaymentSettingController::class, 'update'])->name('payments.settings.update');

    // Categories CRUD
    Route::resource('categories', ComplaintCategoryController::class)->except(['show']);

    // Complaint Types CRUD
    Route::resource('types', ComplaintTypeController::class)->except(['show']);

    // Announcements CRUD
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Activity logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});
