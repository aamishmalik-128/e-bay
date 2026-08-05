<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

// Homepage route
Route::get('/', function () {
    return view('welcome');
})->name('home');

//guest authentication routes
Route::middleware('guest')->group(function(){
    Route::get('/register',[RegisterController::class,'showRegistrationForm'])->name('register');
    Route::post('/register',[RegisterController::class,'register']);

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [UserProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');
});


// Temporary Dashboard Placeholder Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', fn() => 'Super Admin Dashboard')->name('admin.dashboard');
    Route::get('/seller/dashboard', fn() => 'Seller Dashboard')->name('seller.dashboard');
    Route::get('/rider/dashboard', fn() => 'Rider Dashboard')->name('rider.dashboard');
});