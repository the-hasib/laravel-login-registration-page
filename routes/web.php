<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Show Login Page
Route::get('/', function () {
    return view('login');
})->name('login');

// Show Register Page
Route::get('/register', function () {
    return view('register');
});

// Handle Registration
Route::post('/register', [AuthController::class, 'registerUser']);

// Handle Login
Route::post('/login', [AuthController::class, 'loginUser']);

// Show Dashboard (Protected)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth');

// Handle Logout
Route::get('/logout', [AuthController::class, 'logout']);
