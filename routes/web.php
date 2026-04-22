<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;

//Halaman Utama
Route::get('/', function () {
    return view('login');
})->name('home');

//Halaman Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

//proses form login & logout
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

// Protected routes - membutuhkan login
Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [ProductsController::class, 'index'])->name('dashboard');
    Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
    Route::put('/products/{id}', [ProductsController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductsController::class, 'destroy'])->name('products.destroy');
});