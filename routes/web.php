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

use App\Http\Controllers\Buyer\ProductCatalogController as CatalogController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\WishlistController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\OrderHistoryController;
use App\Http\Controllers\Buyer\ReviewController;
use App\Http\Controllers\Buyer\DisputeTicketController;
use App\Http\Controllers\Buyer\LiveTrackingController;
use App\Http\Controllers\Buyer\ChatController as BuyerChat;

use App\Http\Controllers\Rider\DashboardController as RiderDashboard;
use App\Http\Controllers\Rider\OrderPoolController as RiderPool;
use App\Http\Controllers\Rider\DeliveryProgressController as RiderDelivery;
use App\Http\Controllers\Rider\GpsBroadcasterController;

// Public Shopping Routes
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/product/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Wishlist Routes (Protected by Auth)
Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

// Buyer Protected Routes (Checkout, Orders, Reviews, Disputes)
Route::middleware('auth')->group(function () {
    // Checkout & Payment
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // Order History & Chat
    Route::get('/my-orders', [OrderHistoryController::class, 'index'])->name('buyer.orders.index');
    Route::get('/my-orders/{order}', [OrderHistoryController::class, 'show'])->name('buyer.orders.show');
    Route::get('/my-orders/{order}/chat', [BuyerChat::class, 'show'])->name('buyer.chat.show');
    Route::post('/my-orders/{order}/chat', [BuyerChat::class, 'sendMessage'])->name('buyer.chat.send');

    // Reviews & Disputes
    Route::post('/review/store', [ReviewController::class, 'store'])->name('buyer.reviews.store');
    Route::post('/dispute/store', [DisputeTicketController::class, 'store'])->name('buyer.disputes.store');
});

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


// Rider Delivery Routes
Route::middleware(['auth', 'role:Delivery Guy'])->prefix('rider')->name('rider.')->group(function () {
    Route::get('/dashboard', [RiderDashboard::class, 'index'])->name('dashboard');
    
    // Order Pool & Task Acceptance
    Route::get('/pool', [RiderPool::class, 'index'])->name('pool.index');
    Route::post('/pool/{order}/accept', [RiderPool::class, 'acceptTask'])->name('pool.accept');

    // Delivery Progress & Photo Proof
    Route::get('/delivery/{order}', [RiderDelivery::class, 'show'])->name('delivery.show');
    Route::post('/delivery/{order}/status', [RiderDelivery::class, 'updateStatus'])->name('delivery.status');
});

// Rider GPS Broadcaster Routes
Route::middleware(['auth', 'role:Delivery Guy'])->group(function () {
    Route::get('/rider/broadcast/{order}', [GpsBroadcasterController::class, 'showBroadcaster'])->name('rider.broadcast.view');
    Route::post('/rider/broadcast/{order}', [GpsBroadcasterController::class, 'broadcast'])->name('rider.broadcast.send');
});

// Buyer Live Tracking Route
Route::middleware(['auth'])->group(function () {
    Route::get('/tracking/{order}', [LiveTrackingController::class, 'show'])->name('buyer.tracking.show');
});