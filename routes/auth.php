<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\RoleAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register/{role}', [RoleAuthController::class, 'showRegisterForm'])
        ->where('role', 'user|vendor|admin')
        ->name('register');

    Route::post('register/{role}', [RoleAuthController::class, 'register'])
        ->where('role', 'user|vendor|admin')
        ->name('register.perform');

    Route::get('login/{role}', [RoleAuthController::class, 'showLoginForm'])
        ->where('role', 'user|vendor|admin')
        ->name('login');

    Route::post('login/{role}', [RoleAuthController::class, 'login'])
        ->where('role', 'user|vendor|admin')
        ->name('login.perform');

    Route::get('forgot-password/{role}', [PasswordResetLinkController::class, 'create'])
        ->where('role', 'user|vendor|admin')
        ->name('password.request');

    Route::post('forgot-password/{role}', [PasswordResetLinkController::class, 'store'])
        ->where('role', 'user|vendor|admin')
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
