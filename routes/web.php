<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


// Login
Route::get('/login',[AuthController::class,'loginForm'])->name('login');
Route::post('/login',[AuthController::class,'login']);

// Registration
Route::get('/register',[AuthController::class,'registerForm'])->name('register');
Route::post('/register',[AuthController::class,'register']);

// Protected dashboard
Route::get('/dashboard', function(){ return view('dashboard'); })->middleware('auth');

// Logout
Route::get('/logout',[AuthController::class,'logout']);

