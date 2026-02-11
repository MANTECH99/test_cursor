<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TontineController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WebhookController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', DashboardController::class)->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/tontines', [TontineController::class, 'index'])->name('tontines.index');
    Route::get('/tontines/create', [TontineController::class, 'create'])->name('tontines.create');
    Route::post('/tontines', [TontineController::class, 'store'])->name('tontines.store');
    Route::get('/tontines/join', [TontineController::class, 'joinForm'])->name('tontines.join');
    Route::post('/tontines/join', [TontineController::class, 'join'])->name('tontines.join.store');
    Route::get('/tontines/{tontine}', [TontineController::class, 'show'])->name('tontines.show');

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/cycles/{cycle}/pay', [PaymentController::class, 'payContribution'])->name('payments.payContribution');

    Route::get('/profile', ProfileController::class)->name('profile');
});

Route::post('/webhook/dexchange', [WebhookController::class, 'dexchange'])->name('webhooks.dexchange');
