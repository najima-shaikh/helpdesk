<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\PaymentController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [MarketplaceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [MarketplaceController::class, 'show'])->name('services.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/requirements', [RequestController::class, 'index'])->name('requests.index');
    Route::get('/requirements/create', [RequestController::class, 'create'])->middleware('role:customer')->name('requests.create');
    Route::post('/requirements', [RequestController::class, 'store'])->middleware('role:customer')->name('requests.store');
    Route::get('/requirements/{serviceRequest}', [RequestController::class, 'show'])->name('requests.show');

    Route::post('/requirements/{serviceRequest}/quotations', [QuotationController::class, 'store'])
        ->middleware('role:provider')->name('quotations.store');
    Route::post('/quotations/{quotation}/accept', [QuotationController::class, 'accept'])
        ->middleware('role:customer')->name('quotations.accept');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::post('/bookings/{booking}/payment', [PaymentController::class, 'createOrder'])->name('payments.create');
    Route::post('/payments/verify', [PaymentController::class, 'verify'])->name('payments.verify');

    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::get('/support/create', [SupportController::class, 'create'])->name('support.create');
    Route::post('/support', [SupportController::class, 'store'])->name('support.store');
    Route::get('/support/{ticket}', [SupportController::class, 'show'])->name('support.show');
    Route::post('/support/{ticket}/replies', [SupportController::class, 'reply'])->name('support.reply');
});
