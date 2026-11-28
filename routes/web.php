<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UjianAkhirController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SertifikatController;
use App\Http\Controllers\SocialLoginController;
use App\Http\Controllers\CompilerController;
use App\Http\Controllers\MateriAdminController;

// Auth
Route::post('/signup-submit', [AuthController::class, 'signupSubmit'])->name('signup.submit');
Route::post('/signin-submit', [AuthController::class, 'signinSubmit'])->name('signin.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Middleware
Route::middleware('guest')->group(function () {
    Route::get('/signin', [AuthController::class, 'showSignIn'])->name('signin');
    Route::get('/signup', [AuthController::class, 'showSignUp'])->name('signup');
    Route::get('/signup-success', [AuthController::class, 'signupSuccess'])->name('signup.success');
    Route::get('/forgot', [AuthController::class, 'showForgotForm'])->name('password.request');
});

// Forgot Password
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/', [LandingController::class, 'index']);
Route::redirect('/welcome', '/home');
Route::get('/home', [MateriController::class, 'index'])->name('welcome');
// User
Route::middleware('auth')->group(function () {
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::get('/profile/edit', [UserController::class, 'edit'])->name('profile.edit');
    Route::get('/premium', [PaymentController::class, 'pay'])->name('premium');
    Route::post('/payment/verify', [PaymentController::class, 'verifyPayment']);
    Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/ujian-akhir', [MateriController::class, 'showUjianAkhir'])->name('materi.ujianAkhir');
    Route::post('/ujian-akhir/store', [MateriController::class, 'storeUjianAkhir'])->name('materi.storeUjianAkhir');
    Route::get('/sertifikat/download', [SertifikatController::class, 'download'])->name('sertifikat.download');
    Route::get('/sertifikat/verify/{serial}', [SertifikatController::class, 'verify'])->name('sertifikat.verify');
    // Compiler C++ online
    Route::post('/compiler/run', [CompilerController::class, 'run'])->name('compiler.run');
});

// Materi
foreach (range(1, 6) as $level) {
    $max = match ($level) {
        1 => 4,
        2 => 5,
        3 => 3,
        4 => 4,
        5 => 5,
        6 => 1, // Level 6 saat ini memiliki 1 studi kasus proyek kasir
    };

    // Tentukan middleware berdasarkan level: Level 1-3 gratis (auth), Level 4-6 butuh isPremium
    $levelMiddleware = $level <= 3 ? ['auth'] : ['auth', 'isPremium'];

    // Route materi per sub-bab
    for ($i = 1; $i <= $max; $i++) {
        Route::get("/materi/{$level}.{$i}", function () use ($level, $i) {
            return app(MateriController::class)->show($level, $i);
        })->middleware($levelMiddleware)
          ->name("materi.{$level}.{$i}");
    }

    // Route latihan setelah semua sub-bab di level itu
    Route::get("/materi/{$level}.latihan", function () use ($level) {
        return app(MateriController::class)->latihan($level);
    })->middleware($levelMiddleware)
      ->name("materi.{$level}.latihan");
}

// Simpan hasil kuis latihan (cek level premium ditangani di controller)
Route::post('/materi/{level}/latihan', [MateriController::class, 'storeQuizResult'])
    ->middleware('auth')
    ->name('materi.storeQuizResult');

// Admin Routes
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('questions', QuestionController::class);
    Route::resource('ujian', UjianAkhirController::class);
    Route::get('/users', [AdminController::class, 'users'])->name('users.data_pengguna');
    Route::get('/users-list', [AdminController::class, 'users'])->name('users.index');
    Route::resource('materi-cms', MateriAdminController::class);
    Route::get('/', [AdminController::class, 'index'])->name('admin.home');
});

// Google Routes
Route::get('/auth/google', [SocialLoginController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback']);

// Facebook Routes
Route::get('/auth/facebook', [SocialLoginController::class, 'redirectToFacebook'])->name('login.facebook');
Route::get('/auth/facebook/callback', [SocialLoginController::class, 'handleFacebookCallback']);

