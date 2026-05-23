<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/auth/login', [LoginController::class, 'getLoginPage'])->name('login');
Route::post('/auth/login', [LoginController::class, 'verifyLoginForm'])->name('login.verify');

Route::middleware('auth')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::prefix('menu')->group(function () {
            Route::get('/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
            Route::post('/{id}/update', [MenuController::class, 'update'])->name('menu.update');
            Route::post('/{id}/delete', [MenuController::class, 'delete'])->name('menu.delete');
            Route::post('/{ids}/deletes', [MenuController::class, 'deletes'])->name('menu.deletes');
            Route::get('/create', [MenuController::class, 'create'])->name('menu.create');
            Route::post('/create', [MenuController::class, 'store'])->name('menu.store');
            Route::get('/', [MenuController::class, 'index'])->name('menu.index');
        });
    });

    Route::get('/', function () {
        return Inertia::render('HelloPage', []);
    });
});
