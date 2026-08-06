<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\VendorController as AdminVendor;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;
use App\Http\Controllers\Admin\CommissionController as AdminCommission;
use App\Http\Controllers\Admin\DisputeController as AdminDispute;
use App\Http\Controllers\Admin\PayoutController as AdminPayout;
use App\Http\Controllers\Seller\DashboardController as SellerDashboard;
use App\Http\Controllers\Seller\StoreController as SellerStore;
use App\Http\Controllers\Seller\ProductController as SellerProduct;
use App\Http\Controllers\Seller\OrderController as SellerOrder;
use App\Http\Controllers\Seller\ChatController as SellerChat;
use App\Http\Controllers\Seller\FinancialController as SellerFinancial;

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

Route::middleware(['auth', 'role:Super Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Vendor Store Management
    Route::get('/vendors', [AdminVendor::class, 'index'])->name('vendors.index');
    Route::post('/vendors/{store}/status', [AdminVendor::class, 'updateStatus'])->name('vendors.status');
    
    // Category Management
    Route::resource('categories', AdminCategory::class)->except(['create', 'edit', 'show']);

    // Commission Settings
    Route::get('/commissions', [AdminCommission::class, 'index'])->name('commissions.index');
    Route::post('/commissions/global', [AdminCommission::class, 'updateGlobalCommission'])->name('commissions.global');
    Route::post('/commissions/category/{category}', [AdminCommission::class, 'updateCategoryCommission'])->name('commissions.category');
    Route::post('/commissions/store/{store}', [AdminCommission::class, 'updateStoreCommission'])->name('commissions.store');

    // Disputes & Chat Logs
    Route::get('/disputes', [AdminDispute::class, 'index'])->name('disputes.index');
    Route::get('/disputes/{dispute}', [AdminDispute::class, 'show'])->name('disputes.show');
    Route::post('/disputes/{dispute}/resolve', [AdminDispute::class, 'resolve'])->name('disputes.resolve');

    // Escrow Payouts
    Route::get('/payouts', [AdminPayout::class, 'index'])->name('payouts.index');
    Route::post('/payouts/{payout}/process', [AdminPayout::class, 'process'])->name('payouts.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [UserProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');
});

// Seller routes
Route::middleware(['auth', 'role:Seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerDashboard::class, 'index'])->name('dashboard');
    
    // Store Profile Setup & Management
    Route::get('/store/edit', [SellerStore::class, 'edit'])->name('store.edit');
    Route::post('/store/update', [SellerStore::class, 'update'])->name('store.update');

    // Product Management
    Route::resource('products', SellerProduct::class);

    // Orders Management
    Route::get('/orders', [SellerOrder::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SellerOrder::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [SellerOrder::class, 'updateStatus'])->name('orders.status');

    // Financials & Payouts
    Route::get('/financials', [SellerFinancial::class, 'index'])->name('financials.index');
    Route::post('/financials/payout', [SellerFinancial::class, 'requestPayout'])->name('financials.payout');

    // Live Chat & Buyer Messages
    Route::get('/chat', [SellerChat::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [SellerChat::class, 'sendMessage'])->name('chat.send');
});


// Rider Dashboard Placeholder Route
Route::middleware(['auth'])->group(function () {
    Route::get('/rider/dashboard', fn() => 'Rider Dashboard')->name('rider.dashboard');
});