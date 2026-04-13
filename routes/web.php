<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminController;


// Főoldal
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Autók (publikus)
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');

// Statikus oldalak
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Auth routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Foglalások
    Route::get('/bookings', [ReservationController::class, 'index'])
        ->name('bookings.index');
    Route::get('/bookings/create/{car}', [ReservationController::class, 'create'])
        ->name('bookings.create');
    Route::post('/bookings', [ReservationController::class, 'store'])
        ->name('bookings.store');
    Route::post('/bookings/{reservation}', [ReservationController::class, 'destroy'])
        ->name('bookings.destroy');

    Route::post('/reservations', [ReservationController::class, 'store'])
        ->name('reservations.store');
    Route::delete('/bookings/{reservation}', [ReservationController::class, 'destroy'])
        ->name('bookings.destroy');

    Route::get('/auto-beadas', [CarController::class, 'submit'])
        ->name('cars.submit')->middleware('auth');

    Route::post('/auto-beadas', [CarController::class, 'store'])
        ->name('cars.store')->middleware('auth');

    Route::get('/', function () {
        $featuredCars = \App\Models\Car::where('status', 'available')->take(3)->get();
        return view('welcome', compact('featuredCars'));
    })->name('home');


});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Autók
    Route::get('/cars', [AdminController::class, 'cars'])->name('cars');
    Route::get('/cars/create', [AdminController::class, 'carCreate'])->name('cars.create');
    Route::post('/cars', [AdminController::class, 'carStore'])->name('cars.store');
    Route::post('/cars/{car}/status', [AdminController::class, 'carUpdateStatus'])->name('cars.status');
    Route::delete('/cars/{car}', [AdminController::class, 'carDestroy'])->name('cars.destroy');

    // Foglalások
    Route::get('/reservations', [AdminController::class, 'reservations'])->name('reservations');
    Route::post('/reservations/{reservation}/approve', [AdminController::class, 'reservationApprove'])->name('reservations.approve');
    Route::post('/reservations/{reservation}/complete', [AdminController::class, 'reservationComplete'])->name('reservations.complete');
    Route::post('/reservations/{reservation}/cancel', [AdminController::class, 'reservationCancel'])->name('reservations.cancel');

    // Felhasználók
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [AdminController::class, 'userDestroy'])->name('users.destroy');

    Route::post('/admin/cars/{car}/update-price', [AdminController::class, 'carUpdatePrice'])->name('admin.cars.updatePrice');

});




