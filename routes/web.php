<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

// ---------------
// DEFAULT PAGE = LOGIN
// ---------------
Route::get('/', function () {
    return redirect()->route('login');
});

// ---------------
// AUTH ROUTES (PUBLIC)
// ---------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// ---------------
// SEMUA ROUTE DI BAWAH WAJIB LOGIN
// ---------------
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    Route::middleware(\App\Http\Middleware\EnsureWarehouse::class)->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/products/{product}/stock/in', [StockController::class, 'createIn'])->name('stock.in.create');
        Route::post('/products/{product}/stock/in', [StockController::class, 'storeIn'])->name('stock.in.store');

        Route::get('/products/{product}/stock/out', [StockController::class, 'createOut'])->name('stock.out.create');
        Route::post('/products/{product}/stock/out', [StockController::class, 'storeOut'])->name('stock.out.store');
    });

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect()->route('login');
    })->name('logout');
});
