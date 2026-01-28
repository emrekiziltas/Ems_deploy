<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleLoginController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SeminarController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Employee routes
    Route::resource('employees', EmployeeController::class)->except(['create', 'edit']);
    
    // Seminar routes
    Route::resource('seminars', SeminarController::class)->except(['create', 'edit']);
});

Route::get('auth/google', [GoogleLoginController::class, 'redirectToGoogle'])
    ->middleware('guest')
    ->name('google.login');
    
Route::get('auth/google/callback', [GoogleLoginController::class, 'handleGoogleCallback'])
    ->middleware('guest');
