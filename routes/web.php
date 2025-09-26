<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

//Admin Controllers
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\VendorController as AdminVendorController;
use App\Http\Controllers\Admin\PurchaseController as AdminPurchaseController;
use App\Http\Controllers\Admin\SalesController as AdminSalesController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;

//Sales Controllers
use App\Http\Controllers\Sales\DashboardController as SalesDashboardController;
use App\Http\Controllers\Sales\CustomerController as SalesCustomerController;
use App\Http\Controllers\Sales\InvoiceController as SalesInvoiceController;

//Manager Controllers
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\ProductController as ManagerProductController;
use App\Http\Controllers\Manager\VendorController as ManagerVendorController;
use App\Http\Controllers\Manager\PurchaseController as ManagerPurchaseController;
use App\Http\Controllers\Manager\CustomerController as ManagerCustomerController;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('manager')) {
            return redirect()->route('manager.dashboard');
        } elseif ($user->hasRole('salesperson')) {
            return redirect()->route('sales.dashboard');
        } else {
            abort(403);
        }
    })->name('dashboard');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard.index');
        })->name('dashboard');

        Route::resource('dashboard', AdminDashboardController::class);
        Route::resource('users', AdminUserController::class);
        Route::resource('products', AdminProductController::class);
        Route::resource('vendors', AdminVendorController::class);
        Route::resource('customers', AdminCustomerController::class);
        Route::resource('purchases', AdminPurchaseController::class);
        Route::resource('sales', AdminSalesController::class);
    });

    Route::middleware(['role:manager'])->prefix('manager')->name('manager.')->group(function () {

        Route::get('/dashboard', function () {
            return view('manager.dashboard.index');
        })->name('dashboard');

        Route::resource('dashboard', ManagerDashboardController::class);
        Route::resource('products', ManagerProductController::class);
        Route::resource('vendors', ManagerVendorController::class);
        Route::resource('customers', ManagerCustomerController::class);
        Route::resource('purchases', ManagerPurchaseController::class);
    });

    Route::middleware(['role:salesperson'])->prefix('sales')->name('sales.')->group(function () {

        Route::get('/dashboard', function () {
            return view('sales.dashboard.index');
        })->name('dashboard');

        // Route::resource('dashboard', SalesDashboardController::class);
        Route::get('/dashboard', [SalesDashboardController::class, 'index'])->name('dashboard');
        Route::resource('customers', SalesCustomerController::class);
        Route::resource('invoices', SalesInvoiceController::class);
        Route::get('/invoice/{id}/download', [SalesInvoiceController::class, 'download'])->name('invoice.download');


    });

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');
});



require __DIR__ . '/auth.php';
