<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RegistrationController;

// Route to display the registration form (GET request)
Route::get('/register', [RegistrationController::class, 'showRegistrationForm'])->name("register.form");

// This route will handle the form submission (POST request)
Route::post('/register', [RegistrationController::class, 'register'])->name("register");

// Add this GET route to display the login form
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');

// This route will handle the login form submission
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers', [CustomerController::class, 'create'])->name('customers.create');
Route::get('/customers/transfer', [CustomerController::class, 'transfer'])->name('customers.transfer');
Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
