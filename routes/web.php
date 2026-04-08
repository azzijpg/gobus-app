<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RoleSelectController;
use App\Http\Controllers\Auth\PassengerAuthController;
use App\Http\Controllers\Auth\ConductorAuthController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Passenger\DashboardController as PassengerDashboard;
use App\Http\Controllers\Passenger\RouteSearchController;
use App\Http\Controllers\Passenger\SubscriptionController;
use App\Http\Controllers\Passenger\ProfileController;
use App\Http\Controllers\Conductor\DashboardController as ConductorDashboard;

// Landing / Role Selection
Route::get('/', [RoleSelectController::class, 'index'])->name('role.select');

// Passenger Auth
Route::prefix('passenger')->group(function () {
    Route::get('login', [PassengerAuthController::class, 'showLogin'])->name('passenger.login');
    Route::post('login', [PassengerAuthController::class, 'login']);
    Route::get('register', [PassengerAuthController::class, 'showRegister'])->name('passenger.register');
    Route::post('register', [PassengerAuthController::class, 'register']);
});

// Conductor Auth
Route::prefix('conductor')->group(function () {
    Route::get('login', [ConductorAuthController::class, 'showLogin'])->name('conductor.login');
    Route::post('login', [ConductorAuthController::class, 'login']);
});

// Logout
Route::post('logout', [LogoutController::class, 'logout'])->name('logout')->middleware('auth');

// Email Verification (for passengers)
Route::middleware('auth')->group(function () {
    Route::get('email/verify', [PassengerAuthController::class, 'showVerifyEmail'])->name('passenger.verify-email');
    Route::get('email/verify/{id}/{hash}', [PassengerAuthController::class, 'verifyEmail'])
        ->middleware('signed')
        ->name('verification.verify');
    Route::post('email/verification-notification', [PassengerAuthController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

// Passenger Routes (auth + verified + passenger role)
Route::middleware(['auth', 'verified', 'role:passenger'])->prefix('passenger')->group(function () {
    Route::get('dashboard', [PassengerDashboard::class, 'index'])->name('passenger.dashboard');

    Route::get('search', [RouteSearchController::class, 'index'])->name('passenger.search');
    Route::post('search', [RouteSearchController::class, 'search'])->name('passenger.search.results');
    Route::get('stops', [RouteSearchController::class, 'stops'])->name('passenger.stops');

    Route::get('subscribe/{route}/{company}', [SubscriptionController::class, 'selectPlan'])->name('passenger.select-plan');
    Route::post('subscribe/payment', [SubscriptionController::class, 'payment'])->name('passenger.payment');
    Route::post('subscribe/process', [SubscriptionController::class, 'processPayment'])->name('passenger.process-payment');
    Route::get('qr-pass/{subscription}', [SubscriptionController::class, 'showQrPass'])->name('passenger.qr-pass');

    Route::get('profile', [ProfileController::class, 'show'])->name('passenger.profile');
    Route::put('profile', [ProfileController::class, 'update'])->name('passenger.profile.update');
});

// Conductor Routes (auth + conductor role)
Route::middleware(['auth', 'role:conductor'])->prefix('conductor')->group(function () {
    Route::get('dashboard', [ConductorDashboard::class, 'index'])->name('conductor.dashboard');
    Route::post('scan', [ConductorDashboard::class, 'scan'])->name('conductor.scan');
    Route::get('api/passengers', [ConductorDashboard::class, 'getPassengers'])->name('conductor.passengers');
});
