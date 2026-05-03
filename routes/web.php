<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\CarouselController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $carousels = \App\Models\Carousel::where('is_active', true)->orderBy('order')->get();
    return view('welcome', compact('carousels'));
});

require __DIR__.'/auth.php';

// ==========================
// AUTHENTICATED ROUTES
// ==========================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // DASHBOARD (Centralized)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin',     [DashboardController::class, 'index'])->name('admin');

    // 👑 OWNER ONLY (Reports)
    Route::middleware('role:owner')->group(function() {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/financial', [ReportController::class, 'financialReport'])->name('reports.financial');
        Route::get('reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
        Route::get('reports/purchases', [ReportController::class, 'purchaseReport'])->name('reports.purchases');
        Route::get('reports/export', [ReportController::class, 'exportPdf'])->name('reports.export');
    });

    // ==========================
    // 👑 ADMIN ONLY
    Route::middleware('role:admin')->group(function() {
        Route::resource('carousel', CarouselController::class);
    });
    // Write: Admin Only
    Route::middleware('role:admin')->group(function() {
        Route::get('user/create',      [UserController::class, 'create'])->name('user.create');
        Route::post('user',            [UserController::class, 'store'])->name('user.store');
        Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('user/{user}',      [UserController::class, 'update'])->name('user.update');
        Route::delete('user/{user}',   [UserController::class, 'destroy'])->name('user.destroy');
    });
    // Read: Admin & Owner
    Route::get('user',          [UserController::class, 'index'])->middleware('role:admin,owner')->name('user.index');
    Route::get('user/{user}',   [UserController::class, 'show'])->middleware('role:admin,owner')->name('user.show');

    // ==========================
    // 🔧 SERVICES & SPAREPART
    // ==========================
    // Write Services: Admin Only
    Route::middleware('role:admin')->group(function() {
        Route::get('services/create',    [ServicesController::class, 'create'])->name('services.create');
        Route::post('services',          [ServicesController::class, 'store'])->name('services.store');
        Route::get('services/{id}/edit', [ServicesController::class, 'edit'])->name('services.edit');
        Route::put('services/{id}',      [ServicesController::class, 'update'])->name('services.update');
        Route::delete('services/{id}',   [ServicesController::class, 'destroy'])->name('services.destroy');
    });
    // Read Services: Admin & Mekanik
    Route::get('services',        [ServicesController::class, 'index'])->middleware('role:admin,mekanik')->name('services.index');
    Route::get('services/{id}',   [ServicesController::class, 'show'])->middleware('role:admin,mekanik')->name('services.show');
    // Sparepart
    Route::get('sparepart', [SparepartController::class, 'index'])->middleware('role:admin,mekanik')->name('sparepart.index');
    Route::post('sparepart/{id}/add-stock', [SparepartController::class, 'addStock'])->middleware('role:admin')->name('sparepart.addStock');
    Route::resource('sparepart', SparepartController::class)->middleware('role:admin')->except(['index', 'show']);
    // ==========================
    // 📅 BOOKING
    // ==========================
    // Offline Booking: Kasir & Mekanik
    Route::middleware('role:kasir,mekanik')->group(function() {
        Route::get('booking/offline', [BookingController::class, 'offlineCreate'])->name('booking.offline');
        Route::post('booking/offline', [BookingController::class, 'offlineStore'])->name('booking.offline.store');
    });

    // Create/Store: Mekanik (Walk-in) & Customer (Online)
    Route::get('booking/create', [BookingController::class, 'create'])->middleware('role:mekanik,customer')->name('booking.create');
    Route::post('booking',       [BookingController::class, 'store'])->middleware('role:mekanik,customer')->name('booking.store');
    // Read: Admin, Mekanik, Kasir, Owner, Customer
    Route::get('booking',          [BookingController::class, 'index'])->middleware('role:admin,mekanik,kasir,owner,customer')->name('booking.index');
    Route::get('booking/{booking}', [BookingController::class, 'show'])->middleware('role:admin,mekanik,kasir,owner,customer')->name('booking.show');
    // Update: Kasir Only (Assign Mechanic, etc.)
    Route::get('booking/{booking}/edit', [BookingController::class, 'edit'])->middleware('role:kasir')->name('booking.edit');
    Route::put('booking/{booking}',      [BookingController::class, 'update'])->middleware('role:kasir')->name('booking.update');
    Route::post('booking/{booking}/assign', [BookingController::class, 'assignMechanic'])->middleware('role:kasir')->name('booking.assign');
    // Delete: Admin Only
    Route::delete('booking/{booking}',   [BookingController::class, 'destroy'])->middleware('role:admin')->name('booking.destroy');

    // ==========================
    // 🚗 VEHICLE
    // ==========================
    // CRUD: Admin & Customer
    Route::middleware('role:admin,customer')->group(function() {
        Route::get('vehicle/create',      [VehicleController::class, 'create'])->name('vehicle.create');
        Route::post('vehicle',            [VehicleController::class, 'store'])->name('vehicle.store');
        Route::get('vehicle/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicle.edit');
        Route::put('vehicle/{vehicle}',      [VehicleController::class, 'update'])->name('vehicle.update');
        Route::delete('vehicle/{vehicle}',   [VehicleController::class, 'destroy'])->name('vehicle.destroy');
    });
    // Read: Admin, Mekanik, Customer
    Route::get('vehicle',          [VehicleController::class, 'index'])->middleware('role:admin,mekanik,customer')->name('vehicle.index');
    Route::get('vehicle/{vehicle}', [VehicleController::class, 'show'])->middleware('role:admin,mekanik,customer')->name('vehicle.show');

    // ==========================
    // 💰 TRANSAKSI & PEMBAYARAN
    // ==========================
    // Direct Sparepart Sale: Kasir Only
    Route::middleware('role:kasir')->group(function() {
        Route::get('transaksi/direct-sparepart', [TransactionController::class, 'directSparepartCreate'])->name('transaksi.direct-sparepart');
        Route::post('transaksi/direct-sparepart', [TransactionController::class, 'directSparepartStore'])->name('transaksi.direct-sparepart.store');
    });

    // CRUD Transaksi: Kasir Only (Admin Read Only)
    Route::middleware('role:kasir')->group(function() {
        Route::get('transaksi/create',      [TransactionController::class, 'create'])->name('transaksi.create');
        Route::post('transaksi',            [TransactionController::class, 'store'])->name('transaksi.store');
        Route::get('transaksi/{transaksi}/edit', [TransactionController::class, 'edit'])->name('transaksi.edit');
        Route::put('transaksi/{transaksi}',      [TransactionController::class, 'update'])->name('transaksi.update');
        Route::delete('transaksi/{transaksi}',   [TransactionController::class, 'destroy'])->name('transaksi.destroy');
    });
    // Read: Admin, Kasir, Owner, Customer
    Route::get('transaksi',          [TransactionController::class, 'index'])->middleware('role:admin,kasir,owner,customer')->name('transaksi.index');
    Route::get('transaksi/{transaksi}', [TransactionController::class, 'show'])->middleware('role:admin,kasir,owner,customer')->name('transaksi.show');
    Route::get('transaksi/{transaksi}/print', [InvoiceController::class, 'print'])->middleware('role:admin,kasir,owner,customer')->name('transaksi.print');
    Route::get('transaksi/{id}/pay', [TransactionController::class, 'pay'])->middleware('role:customer')->name('transaksi.pay');
    Route::get('transaksi/{id}/finish-payment', [TransactionController::class, 'finishPayment'])->middleware('role:customer')->name('transaksi.finish-payment');
    // Pembayaran: Kasir Only
    Route::resource('payment', PaymentController::class)->middleware('role:kasir')->except(['index', 'show']);
    Route::get('payment', [PaymentController::class, 'index'])->middleware('role:admin,kasir,owner')->name('payment.index');
    Route::get('payment/{payment}', [PaymentController::class, 'show'])->middleware('role:admin,kasir,owner')->name('payment.show');

    // ==========================
    // 👥 CUSTOMER MANAGEMENT & PROFILE
    // ==========================
    Route::resource('customer', CustomerController::class)->middleware('role:admin');
    Route::get('profile', [UserController::class, 'profile'])->name('profile.edit');
    Route::put('profile', [UserController::class, 'profileUpdate'])->name('profile.update');

});