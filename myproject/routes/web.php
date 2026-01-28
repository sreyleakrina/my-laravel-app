<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Inventory\ProductController;
use App\Http\Controllers\Inventory\CategoryController;
use App\Http\Controllers\Inventory\StockController;
use App\Http\Controllers\Inventory\SupplierController;
use App\Http\Controllers\Sales\POSController;
use App\Http\Controllers\Sales\CustomerController;
use App\Http\Controllers\Sales\PromotionController;
use App\Http\Controllers\ReportController;

// ----------------------------
// AUTH ROUTES
// ----------------------------
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// ----------------------------
// PROTECTED ROUTES (auth)
// ----------------------------
Route::middleware('auth')->group(function() {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

    // ----------------------------
    // ADMIN ONLY
    // ----------------------------
    Route::middleware('admin')->group(function() {

        // Employees & Positions & Attendance
        Route::resources([
            'employees' => EmployeeController::class,
            'positions' => PositionController::class,
            'attendances' => AttendanceController::class,
        ]);

        // Inventory Management
        Route::resources([
            'categories' => CategoryController::class,
            'suppliers' => SupplierController::class,
            'products' => ProductController::class,
        ]);

        // Stock management
        Route::prefix('stock')->name('stock.')->group(function() {
            Route::post('in', [StockController::class, 'stockIn'])->name('in');
            Route::post('out', [StockController::class, 'stockOut'])->name('out');
            Route::post('broken', [StockController::class, 'broken'])->name('broken');
            Route::post('transfer', [StockController::class, 'transfer'])->name('transfer');
        });

    });

    // ----------------------------
    // Sales / POS
    // ----------------------------
    Route::get('pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('pos', [POSController::class, 'store'])->name('pos.store');
    Route::resources([
        'customers' => CustomerController::class,
        'promotions' => PromotionController::class,
    ]);

    // ----------------------------
    // Reports
    // ----------------------------
    Route::prefix('reports')->name('reports.')->group(function() {
        Route::get('sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('stock', [ReportController::class, 'stock'])->name('stock');
        Route::get('transactions', [ReportController::class, 'transactions'])->name('transactions');
    });
    Route::middleware(['auth','admin'])->group(function () {
    Route::resource('products', ProductController::class);
    
});

});
