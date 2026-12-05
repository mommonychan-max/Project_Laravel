
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ProvinceController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProvinceController as AdminProvinceController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController; 


// ==============================
// Public Website
// ==============================

// Homepage
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Provinces
Route::get('/provinces', [ProvinceController::class, 'index'])
    ->name('provinces.index');

Route::get('/provinces/{id}', [ProvinceController::class, 'show'])
    ->name('provinces.show');

// Destinations
Route::get('/destinations', [DestinationController::class, 'index'])
    ->name('destinations.index');

Route::get('/destinations/{slug}', [DestinationController::class, 'show'])
    ->name('destinations.detail');

// About
Route::view('/about', 'about')
    ->name('about');


// ==============================
// Authentication
// ==============================

// Login
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Registration
Route::get('/register', [RegisterController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.submit');
    


// ==============================
// Admin Area
// Admin login required
// ==============================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Province Management
        Route::resource('provinces', AdminProvinceController::class);
        Route::resource('destinations', AdminDestinationController::class);

    });
