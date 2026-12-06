<?php

 

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

 
Route::redirect('/', '/login');

 
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

 
Route::middleware('auth')->group(function () {
    Route::get('/home', [ClientController::class, 'index'])->name('home');
    Route::get('/books/{book}/order', [ClientController::class, 'orderForm'])->name('books.order');
    Route::post('/submit', [ClientController::class, 'store'])->name('client.store');
    Route::get('/admin', [ClientController::class, 'admin'])->name('admin.index');
});
