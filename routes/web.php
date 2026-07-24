<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BookletEntryController as AdminBookletController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\UniversityController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Staff\BookletEntryController as StaffBookletController;

require __DIR__.'/auth.php';

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Matrix
    Route::get('/matrix', [AdminBookletController::class, 'matrix'])->name('matrix');

    // Booklet Entries
    // Booklet Entries
    Route::get('/booklets', [AdminBookletController::class, 'index'])->name('booklets.index');
    Route::get('/booklets/create', [AdminBookletController::class, 'create'])->name('booklets.create');
    Route::post('/booklets', [AdminBookletController::class, 'store'])->name('booklets.store');
    Route::get('/booklets/{bookletEntry}', [AdminBookletController::class, 'show'])->name('booklets.show');
    Route::get('/booklets/{bookletEntry}/edit', [AdminBookletController::class, 'edit'])->name('booklets.edit');
    Route::put('/booklets/{bookletEntry}', [AdminBookletController::class, 'update'])->name('booklets.update');
    Route::post('/booklets/{bookletEntry}/mark-paid', [AdminBookletController::class, 'markPaid'])->name('booklets.markPaid');
    Route::post('/booklets/{bookletEntry}/revert-paid', [AdminBookletController::class, 'revertPaid'])->name('booklets.revertPaid');

   // Audit Log
    Route::get('/audit-logs', [AdminDashboard::class, 'auditLogs'])->name('audit.index');
    // Payment History
    Route::get('/payment-history', [AdminDashboard::class, 'paymentHistory'])->name('payment.history');
    
    // Users (staff management)
    Route::resource('users', AdminUserController::class);

    // Universities
    Route::resource('universities', UniversityController::class);

    // Vendors
    Route::resource('vendors', VendorController::class);
    Route::post('/vendors/{vendor}/contacts', [VendorController::class, 'addContact'])->name('vendors.contacts.store');
});

// Staff Routes
Route::prefix('staff')->name('staff.')->middleware(['auth', 'staff'])->group(function () {
    Route::get('/dashboard', [StaffDashboard::class, 'index'])->name('dashboard');
    // Vendors
    Route::get('/vendors', [App\Http\Controllers\Staff\VendorController::class, 'index'])->name('vendors.index');
    Route::get('/vendors/create', [App\Http\Controllers\Staff\VendorController::class, 'create'])->name('vendors.create');
    Route::post('/vendors', [App\Http\Controllers\Staff\VendorController::class, 'store'])->name('vendors.store');
    Route::get('/vendors/{vendor}', [App\Http\Controllers\Staff\VendorController::class, 'show'])->name('vendors.show');
    Route::post('/vendors/{vendor}/contacts', [App\Http\Controllers\Staff\VendorController::class, 'addContact'])->name('vendors.contacts.store');

    // Matrix
    Route::get('/matrix', [StaffBookletController::class, 'matrix'])->name('matrix');

    // Booklet Entries
    Route::get('/booklets', [StaffBookletController::class, 'index'])->name('booklets.index');
    Route::get('/booklets/create', [StaffBookletController::class, 'create'])->name('booklets.create');
    Route::post('/booklets', [StaffBookletController::class, 'store'])->name('booklets.store');
    Route::get('/booklets/{bookletEntry}', [StaffBookletController::class, 'show'])->name('booklets.show');
    Route::get('/booklets/{bookletEntry}/edit', [StaffBookletController::class, 'edit'])->name('booklets.edit');
    Route::put('/booklets/{bookletEntry}', [StaffBookletController::class, 'update'])->name('booklets.update');
    Route::post('/booklets/{bookletEntry}/remind', [StaffBookletController::class, 'sendReminder'])->name('booklets.remind');
});

// Redirect after login based on role
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('staff.dashboard');
})->middleware('auth')->name('dashboard');