<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\RateController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\AssignmentController;
use App\Http\Controllers\PaymentController as CustomerPaymentController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::view('/', 'users.home')->name('home');
Route::view('/home', 'users.home')->name('user.home');
Route::post('/midtrans/notification', [CustomerPaymentController::class, 'notification'])
    ->name('payments.notification');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account.info');
    Route::post('/account', [AccountController::class, 'update'])->name('account.update');

    // Orders routes
    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('/payments/checkout/{shipment}', [CustomerPaymentController::class, 'checkout'])
        ->name('payments.checkout');
    Route::get('/payments/{payment}', [CustomerPaymentController::class, 'show'])
        ->name('payments.show');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(EnsureUserHasRole::class . ':admin,manager,kasir,kurir')
        ->name('admin.dashboard');
});

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index'])
        ->middleware(EnsureUserHasRole::class . ':admin,manager,kasir')
        ->name('orders.index');

    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])
        ->middleware(EnsureUserHasRole::class . ':admin,manager,kasir')
        ->name('orders.show');

    Route::resource('shipments', ShipmentController::class)
        ->middleware(EnsureUserHasRole::class . ':admin,manager,kurir');

    Route::resource('vehicles', VehicleController::class)
        ->middleware(EnsureUserHasRole::class . ':admin,manager,kurir');

    Route::resource('drivers', DriverController::class)
        ->middleware(EnsureUserHasRole::class . ':admin,manager');

    Route::resource('rates', RateController::class)->only(['index'])
        ->middleware(EnsureUserHasRole::class . ':admin,manager');

    Route::resource('customers', CustomerController::class)->only(['index'])
        ->middleware(EnsureUserHasRole::class . ':admin,manager,kasir');

    Route::resource('payments', PaymentController::class)->only(['index', 'show', 'create', 'store'])
        ->middleware(EnsureUserHasRole::class . ':admin,manager,kasir');

    Route::resource('assignments', AssignmentController::class)->only(['index'])
        ->middleware(EnsureUserHasRole::class . ':admin,manager,kurir');
});
