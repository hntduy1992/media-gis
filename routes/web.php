<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/auth/login', [LoginController::class, 'getLoginPage'])->name('login');
Route::post('/auth/login', [LoginController::class, 'verifyLoginForm'])->name('login.verify');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return Inertia::render('HelloPage', []);
    });
});
