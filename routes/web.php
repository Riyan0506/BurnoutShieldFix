<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GoogleCalendarController;
use Illuminate\Support\Facades\Route;

// ─── Public ─────────────────────────────────────────────────
Route::get('/', fn() => view('landing'));

// ─── Language switcher (EN/ID) — works for homepage, user panel & admin ───
Route::get('/language/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])
    ->name('language.switch');

// ─── Redirect Filament login to main login page ───────────
// If admin tries to access /admin/login while not logged in, redirect to /login
Route::get('/admin/login', function () {
    return redirect('/login');
})->name('filament.admin.auth.login');

// ─── Guest only ─────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);

    // Forgot Password flow
    Route::get('/forgot-password',  [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');
});

// ─── Password reset (signed URL) — accessible to guests ────
Route::get('/reset-password/{token}',  [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/reset-password',         [ResetPasswordController::class, 'reset'])
    ->name('password.update');

// ─── Email verification ─────────────────────────────────────
//    Authenticated users (they need a session to receive the verified-link click)
Route::middleware('auth')->group(function () {
    Route::get('/email/verify',          [VerificationController::class, 'show'])
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');

    Route::post('/email/resend',         [VerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.resend');

    // ⭐ Logout MUST be accessible without 'verified' middleware —
    //    otherwise unverified users get stuck in a redirect loop.
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ─── Authenticated employee routes ──────────────────────────
Route::middleware(['web', 'auth', 'verified'])->prefix('user')->name('')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile',       [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',       [ProfileController::class, 'update'])->name('profile.update');

    // Assessments — protected by profile.completed middleware
    Route::middleware('profile.completed')->group(function () {
        Route::get('/assessments/create',  [AssessmentController::class, 'create'])->name('assessments.create');
        Route::post('/assessments',        [AssessmentController::class, 'store'])->name('assessments.store');
    });
    Route::get('/assessments/history', [AssessmentController::class, 'history'])->name('assessments.history');

    // Prediction results
    Route::get('/predictions/{prediction}', [PredictionController::class, 'show'])->name('predictions.show');

    // Google Calendar
    Route::get('/calendar',           [GoogleCalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/connect',   [GoogleCalendarController::class, 'connect'])->name('calendar.connect');
    Route::post('/calendar/sync',     [GoogleCalendarController::class, 'sync'])->name('calendar.sync');
    Route::delete('/calendar/disconnect', [GoogleCalendarController::class, 'disconnect'])->name('calendar.disconnect');
});

// Google Calendar OAuth callback - NO auth middleware, we handle authentication manually
Route::middleware(['web'])->group(function () {
    Route::get('/user/calendar/callback', [GoogleCalendarController::class, 'callback'])->name('calendar.callback');
});

// Mark calendar event as completed
Route::middleware(['web', 'auth'])->post('/calendar/complete', [GoogleCalendarController::class, 'markAsCompleted'])
    ->name('calendar.complete');
