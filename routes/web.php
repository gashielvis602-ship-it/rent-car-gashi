<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Api\VehicleApiController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/vehicles', [PublicController::class, 'vehicles'])->name('vehicles.index');
Route::get('/vehicles/{vehicle}', [PublicController::class, 'show'])->name('vehicles.show');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'sendContact'])->name('contact.send');
Route::post('/bookings', [PublicController::class, 'storeBooking'])->name('bookings.store');
Route::get('/login', [PublicController::class, 'loginForm'])->name('login');
Route::post('/login', [PublicController::class, 'login'])->name('login.submit');
Route::get('/register', [PublicController::class, 'registerForm'])->name('register');
Route::post('/register', [PublicController::class, 'register'])->name('register.submit');
Route::post('/logout', [PublicController::class, 'logout'])->name('logout');

Route::prefix('api')->group(function () {
    Route::get('/vehicles', [VehicleApiController::class, 'index']);
    Route::get('/vehicles/{vehicle}', [VehicleApiController::class, 'show']);
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/vehicles', [VehicleApiController::class, 'store']);
        Route::put('/vehicles/{vehicle}', [VehicleApiController::class, 'update']);
        Route::delete('/vehicles/{vehicle}', [VehicleApiController::class, 'destroy']);
    });
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('vehicles', VehicleController::class);
    Route::resource('bookings', BookingController::class)->except(['create', 'store']);
});
