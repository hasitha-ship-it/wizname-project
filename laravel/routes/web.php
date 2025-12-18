<?php

use Illuminate\Support\Facades\Route;

// Email debug route
require __DIR__.'/test-email-debug.php';

Route::get('/', function () {
    return view('home');
});


// API routes for registration validation (must be before Auth::routes)
Route::get('/api/check-username', [App\Http\Controllers\Auth\RegisterController::class, 'checkUsername'])->name('api.check.username');
Route::get('/api/check-email', [App\Http\Controllers\Auth\RegisterController::class, 'checkEmail'])->name('api.check.email');

// Admin Authentication Routes (must be before Auth::routes)
Route::get('/admin/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('admin.logout');

Auth::routes(['verify' => true]);

// Override logout route to track logout timestamp
Route::post('/logout', [App\Http\Controllers\Auth\LogoutController::class, 'logout'])->name('logout');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
    Route::get('/domains', [App\Http\Controllers\AdminController::class, 'domains'])->name('admin.domains');
    Route::get('/hosting', [App\Http\Controllers\AdminController::class, 'hosting'])->name('admin.hosting');
    Route::post('/hosting/{id}/suspend', [App\Http\Controllers\AdminController::class, 'suspendHosting'])->name('admin.hosting.suspend');
    Route::get('/orders', [App\Http\Controllers\AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/{id}/details', [App\Http\Controllers\AdminController::class, 'getOrderDetails'])->name('admin.orders.details');
    Route::get('/invoices', [App\Http\Controllers\AdminController::class, 'invoices'])->name('admin.invoices');
    Route::get('/invoices/{id}/download', [App\Http\Controllers\AdminController::class, 'downloadInvoice'])->name('admin.invoices.download');
    Route::post('/invoices/{id}/resend', [App\Http\Controllers\AdminController::class, 'resendInvoice'])->name('admin.invoices.resend');
    Route::get('/support', [App\Http\Controllers\AdminController::class, 'support'])->name('admin.support');
    Route::get('/settings', [App\Http\Controllers\AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/admin-users/create', [App\Http\Controllers\AdminController::class, 'createAdminUser'])->name('admin.users.create');
    Route::put('/admin-users/{id}', [App\Http\Controllers\AdminController::class, 'updateAdminUser'])->name('admin.users.update');
    Route::delete('/admin-users/{id}', [App\Http\Controllers\AdminController::class, 'deleteAdminUser'])->name('admin.users.delete');
    Route::get('/customers/{id}', [App\Http\Controllers\AdminController::class, 'getCustomerDetails'])->name('admin.customers.details');
    Route::delete('/customers/{id}', [App\Http\Controllers\AdminController::class, 'deleteCustomer'])->name('admin.customers.delete');
    Route::get('/users/{id}/details', [App\Http\Controllers\AdminController::class, 'getUserDetails'])->name('admin.users.details');
    Route::post('/users/{id}/send-email', [App\Http\Controllers\AdminController::class, 'sendEmailToUser'])->name('admin.users.send-email');
    Route::post('/users/{id}/suspend', [App\Http\Controllers\AdminController::class, 'suspendUser'])->name('admin.users.suspend');
    Route::get('/whois', [App\Http\Controllers\WhoisController::class, 'index'])->name('admin.whois');
    Route::post('/whois/lookup', [App\Http\Controllers\WhoisController::class, 'lookup'])->name('admin.whois.lookup');
    
    // Domain Pricing Management
    Route::get('/domain-prices', [App\Http\Controllers\Admin\DomainPriceController::class, 'index'])->name('admin.domain-prices.index');
    Route::put('/domain-prices/{id}', [App\Http\Controllers\Admin\DomainPriceController::class, 'update'])->name('admin.domain-prices.update');
    Route::post('/domain-prices/upload', [App\Http\Controllers\Admin\DomainPriceController::class, 'uploadCsv'])->name('admin.domain-prices.upload');
    Route::get('/domain-prices/template', [App\Http\Controllers\Admin\DomainPriceController::class, 'downloadTemplate'])->name('admin.domain-prices.template');
    Route::get('/domain-prices/export', [App\Http\Controllers\Admin\DomainPriceController::class, 'export'])->name('admin.domain-prices.export');
    
    // Hosting Plans Management
    Route::get('/hosting/plans', [App\Http\Controllers\AdminHostingController::class, 'index'])->name('admin.hosting.plans');
    Route::get('/hosting/plans/get/{type}', [App\Http\Controllers\AdminHostingController::class, 'getPlans'])->name('admin.hosting.plans.get');
    Route::post('/hosting/plans', [App\Http\Controllers\AdminHostingController::class, 'store'])->name('admin.hosting.plans.store');
    Route::put('/hosting/plans/{id}', [App\Http\Controllers\AdminHostingController::class, 'update'])->name('admin.hosting.plans.update');
    Route::delete('/hosting/plans/{id}', [App\Http\Controllers\AdminHostingController::class, 'destroy'])->name('admin.hosting.plans.destroy');
    Route::post('/hosting/plans/update-order', [App\Http\Controllers\AdminHostingController::class, 'updateOrder'])->name('admin.hosting.plans.update-order');
    
    // Promo Codes Management
    Route::get('/promo-codes', [App\Http\Controllers\Admin\PromoCodeController::class, 'index'])->name('admin.promo-codes');
    Route::get('/promo-codes/extensions', [App\Http\Controllers\Admin\PromoCodeController::class, 'getExtensions'])->name('admin.promo-codes.extensions');
    Route::post('/promo-codes', [App\Http\Controllers\Admin\PromoCodeController::class, 'store'])->name('admin.promo-codes.store');
    Route::put('/promo-codes/{id}', [App\Http\Controllers\Admin\PromoCodeController::class, 'update'])->name('admin.promo-codes.update');
    Route::delete('/promo-codes/{id}', [App\Http\Controllers\Admin\PromoCodeController::class, 'destroy'])->name('admin.promo-codes.destroy');
    Route::post('/promo-codes/{id}/toggle', [App\Http\Controllers\Admin\PromoCodeController::class, 'toggle'])->name('admin.promo-codes.toggle');
});

// User Dashboard Routes
Route::middleware(['auth', 'store.intended'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/my-domains', [App\Http\Controllers\UserController::class, 'domains'])->name('user.domains');
    Route::get('/my-hosting', [App\Http\Controllers\UserController::class, 'hosting'])->name('user.hosting');
    Route::get('/my-invoices', [App\Http\Controllers\UserController::class, 'invoices'])->name('user.invoices');
    Route::get('/offers', [App\Http\Controllers\UserController::class, 'offers'])->name('user.offers');
    Route::get('/billing', [App\Http\Controllers\UserController::class, 'billing'])->name('user.billing');
    Route::get('/notifications', [App\Http\Controllers\UserController::class, 'notifications'])->name('user.notifications');
    Route::get('/settings', [App\Http\Controllers\UserController::class, 'settings'])->name('user.settings');
    Route::get('/help', [App\Http\Controllers\UserController::class, 'help'])->name('user.help');
    
    // Settings update routes
    Route::post('/settings/profile', [App\Http\Controllers\UserController::class, 'updateProfile'])->name('user.settings.profile');
    Route::post('/settings/password', [App\Http\Controllers\UserController::class, 'updatePassword'])->name('user.settings.password');
    Route::post('/settings/preferences', [App\Http\Controllers\UserController::class, 'updatePreferences'])->name('user.settings.preferences');
    
    // Offer API routes
    Route::post('/api/domains/search', [App\Http\Controllers\UserController::class, 'searchDomain'])->name('api.domains.search');
    Route::post('/api/offers/submit', [App\Http\Controllers\UserController::class, 'submitOffer'])->name('api.offers.submit');
    Route::get('/api/offers/received', [App\Http\Controllers\UserController::class, 'getReceivedOffers'])->name('api.offers.received');
    
    // Notification routes
    Route::get('/api/notifications/recent', [App\Http\Controllers\NotificationController::class, 'getRecent'])->name('api.notifications.recent');
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('user.notifications');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    
    // Wallet routes
    Route::post('/wallet/topup', [App\Http\Controllers\WalletController::class, 'topUp'])->name('wallet.topup');
    Route::get('/wallet/payment/{transaction}', [App\Http\Controllers\WalletController::class, 'payment'])->name('wallet.payment');
    Route::post('/wallet/payment/{transaction}/callback', [App\Http\Controllers\WalletController::class, 'paymentCallback'])->name('wallet.callback');
    Route::get('/api/wallet/balance', [App\Http\Controllers\WalletController::class, 'getBalance'])->name('api.wallet.balance');
    
    // Aliases for backward compatibility
    Route::post('/user/search-domain', [App\Http\Controllers\UserController::class, 'searchDomain'])->name('user.searchDomain');
    Route::post('/user/submit-offer', [App\Http\Controllers\UserController::class, 'submitOffer'])->name('user.submitOffer');
});

// Email Verification Route (outside auth middleware)
Route::get('/email/verify/{token}/{email}', [App\Http\Controllers\VerificationController::class, 'verify'])->name('admin.verify');

// Domain Check Routes
Route::get('/domain-check', [App\Http\Controllers\DomainCheckController::class, 'index'])->name('domain.check');
Route::get('/domain-check/price-list', [App\Http\Controllers\DomainCheckController::class, 'priceList'])->name('domain.price.list');
Route::get('/domain-check/name-generator', [App\Http\Controllers\DomainCheckController::class, 'nameGenerator'])->name('domain.name.generator');
Route::post('/domain-check', [App\Http\Controllers\DomainCheckController::class, 'check'])->name('domain.check.post');

// Domain Check API Routes
Route::post('/api/domain-check', [App\Http\Controllers\DomainCheckController::class, 'checkApi'])->name('api.domain.check');
Route::post('/api/domain-suggestions', [App\Http\Controllers\DomainCheckController::class, 'getSuggestions'])->name('api.domain.suggestions');
Route::get('/api/domain-pricing', [App\Http\Controllers\DomainCheckController::class, 'getPricingList'])->name('api.domain.pricing');

// Cart Routes
Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart');
Route::get('/cart/count', [App\Http\Controllers\CartController::class, 'getCount'])->name('cart.count');
Route::delete('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::delete('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update-period/{id}', [App\Http\Controllers\CartController::class, 'updatePeriod'])->name('cart.updatePeriod');
Route::post('/cart/update-hosting/{id}', [App\Http\Controllers\CartController::class, 'updateHosting'])->name('cart.updateHosting');
Route::get('/view-item', [App\Http\Controllers\CartController::class, 'viewItem'])->name('cart.view-item');
Route::get('/api/cart/domains', [App\Http\Controllers\CartController::class, 'getCartDomains'])->name('api.cart.domains');
Route::post('/cart/apply-promo', [App\Http\Controllers\CartController::class, 'applyPromoCode'])->name('cart.apply-promo');
Route::delete('/cart/remove-promo', [App\Http\Controllers\CartController::class, 'removePromoCode'])->name('cart.remove-promo');
Route::get('/api/hosting-plans/{type}', [App\Http\Controllers\CartController::class, 'getHostingPlans'])->name('api.hosting-plans');

// Checkout Route (requires authentication)
Route::middleware(['auth', 'store.intended'])->group(function () {
    Route::get('/checkout', [App\Http\Controllers\CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success', [App\Http\Controllers\CheckoutController::class, 'success'])->name('checkout.success');
});


// Forgot Password Routes
Route::get('/forgot-password', [App\Http\Controllers\ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [App\Http\Controllers\ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [App\Http\Controllers\ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [App\Http\Controllers\ForgotPasswordController::class, 'resetPassword'])->name('password.update');

// Test Email Route (for debugging only - remove in production)
Route::get('/test-email', function () {
    try {
        \Mail::raw('This is a test email from WizName Admin Panel', function ($message) {
            $message->to('hasitha@codewox.com')
                    ->subject('Test Email from WizName');
        });
        
        return 'Test email sent successfully! Check your inbox at hasitha@codewox.com';
    } catch (\Exception $e) {
        return 'Email sending failed: ' . $e->getMessage();
    }
});
