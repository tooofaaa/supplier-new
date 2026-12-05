<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Supplier\DashboardController;
use App\Http\Controllers\Supplier\OnboardingController;
use App\Http\Controllers\Supplier\ProductController;
use App\Http\Controllers\Supplier\CategoryController;
use App\Http\Controllers\Supplier\OrderController;
use App\Http\Controllers\Supplier\WalletController;
use App\Http\Controllers\Supplier\WarehouseController;
use App\Http\Controllers\Supplier\CompanyController;
use App\Http\Controllers\Supplier\StaffController;
use App\Http\Controllers\Supplier\SupportController;
use App\Http\Controllers\Supplier\NotificationController;

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Onboarding wizard
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('/onboarding/step/{step}', [OnboardingController::class, 'saveStep'])->name('onboarding.step');
    Route::post('/onboarding/submit', [OnboardingController::class, 'submit'])->name('onboarding.submit');

    // Products
    Route::resource('products', ProductController::class);
    Route::patch('/products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.status');

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::patch('/categories/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/confirm', [OrderController::class, 'confirm'])->middleware('throttle:orders')->name('orders.confirm');
    Route::post('/orders/{id}/reject', [OrderController::class, 'reject'])->middleware('throttle:orders')->name('orders.reject');
    Route::post('/orders/{id}/ship', [OrderController::class, 'ship'])->middleware('throttle:orders')->name('orders.ship');
    Route::post('/orders/{id}/deliver', [OrderController::class, 'deliver'])->middleware('throttle:orders')->name('orders.deliver');

    // Wallet
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/withdraw', [WalletController::class, 'requestWithdrawal'])->middleware('throttle:withdrawals')->name('wallet.withdraw');

    // Warehouse booking
    Route::get('/warehouse', [WarehouseController::class, 'index'])->name('warehouse.index');
    Route::post('/warehouse/book', [WarehouseController::class, 'book'])->name('warehouse.book');

    // Company profile
    Route::get('/company', [CompanyController::class, 'index'])->name('company.index');
    Route::patch('/company', [CompanyController::class, 'update'])->name('company.update');
    Route::post('/company/documents', [CompanyController::class, 'uploadDocument'])->middleware('throttle:uploads')->name('company.documents.upload');
    Route::post('/company/bank-accounts', [CompanyController::class, 'addBankAccount'])->name('company.bank-accounts.store');
    Route::delete('/company/bank-accounts/{id}', [CompanyController::class, 'deleteBankAccount'])->name('company.bank-accounts.destroy');

    // Staff
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff/invite', [StaffController::class, 'invite'])->name('staff.invite');
    Route::delete('/staff/{id}', [StaffController::class, 'revoke'])->name('staff.revoke');

    // Support
    Route::resource('support', SupportController::class)->only(['index', 'show', 'store']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});
