<?php

use App\Http\Controllers\Reader\AccountController;
use App\Http\Controllers\Reader\AuthController;
use App\Http\Controllers\Reader\CommentController;
use App\Http\Controllers\Reader\ContributorApplicationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('reader.register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('reader.register.submit');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('reader.login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('reader.login.submit');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('reader.password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('reader.password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('reader.password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('reader.logout');

Route::middleware('reader')->group(function () {
    Route::get('/akun', [AccountController::class, 'index'])->name('reader.account');
    Route::get('/akun/profil', [AccountController::class, 'editProfile'])->name('reader.profile.edit');
    Route::put('/akun/profil', [AccountController::class, 'updateProfile'])->name('reader.profile.update');
    Route::get('/akun/pengaturan', [AccountController::class, 'settings'])->name('reader.settings');
    Route::put('/akun/pengaturan/password', [AccountController::class, 'updatePassword'])->name('reader.password.change');
    Route::get('/akun/komentar', [CommentController::class, 'history'])->name('reader.comments');
    Route::get('/akun/bookmark', [AccountController::class, 'bookmarks'])->name('reader.bookmarks');
    Route::get('/akun/riwayat-bacaan', [AccountController::class, 'readingHistory'])->name('reader.reading-history');

    Route::get('/akun/kontributor', [ContributorApplicationController::class, 'index'])->name('reader.contributor.index');
    Route::get('/akun/kontributor/pengajuan', [ContributorApplicationController::class, 'create'])->name('reader.contributor.apply');
    Route::post('/akun/kontributor/pengajuan', [ContributorApplicationController::class, 'store'])->middleware('throttle:5,10')->name('reader.contributor.apply.store');
    Route::get('/akun/kontributor/status', [ContributorApplicationController::class, 'status'])->name('reader.contributor.status');

    Route::post('/artikel/{article:slug}/komentar', [CommentController::class, 'store'])->middleware('throttle:10,1')->name('reader.comments.store');
    Route::put('/akun/komentar/{comment}', [CommentController::class, 'update'])->name('reader.comments.update');
    Route::delete('/akun/komentar/{comment}', [CommentController::class, 'destroy'])->name('reader.comments.destroy');
});
