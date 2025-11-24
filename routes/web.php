<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TherapyController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\TherapyInvoiceController;
use App\Http\Controllers\MedicineInvoiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customers
    Route::resource('customers', CustomerController::class);

    // Therapies
    Route::resource('therapies', TherapyController::class);

    // Medicines
    Route::resource('medicines', MedicineController::class);

    // Doctors
    Route::resource('doctors', DoctorController::class);

    // Therapy Invoices
    Route::resource('therapy-invoices', TherapyInvoiceController::class);
    Route::post('therapy-invoices/{therapyInvoice}/complete', [TherapyInvoiceController::class, 'complete'])->name('therapy-invoices.complete');
    Route::post('therapy-invoices/{therapyInvoice}/payment', [TherapyInvoiceController::class, 'addPayment'])->name('therapy-invoices.payment');

    // Medicine Invoices
    Route::resource('medicine-invoices', MedicineInvoiceController::class);
    Route::post('medicine-invoices/{medicineInvoice}/payment', [MedicineInvoiceController::class, 'addPayment'])->name('medicine-invoices.payment');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/therapy', [ReportController::class, 'therapy'])->name('reports.therapy');
    Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/dues', [ReportController::class, 'dues'])->name('reports.dues');
    Route::get('reports/expiry', [ReportController::class, 'expiry'])->name('reports.expiry');

    // Users (Admin only)
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});
