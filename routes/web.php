<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalegController;
use App\Http\Controllers\IntercanviController;
use App\Http\Controllers\ProjecteController;
use App\Http\Controllers\RecorregutController;
use App\Http\Controllers\ServeiController;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalegController::class)->name('cataleg');
Route::get('/projecte', ProjecteController::class)->name('projecte');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/serveis/nou', [ServeiController::class, 'create'])->name('serveis.create');
    Route::post('/serveis', [ServeiController::class, 'store'])->name('serveis.store');
    Route::post('/serveis/{servei}/intercanvis', [IntercanviController::class, 'store'])->name('intercanvis.store');
    Route::patch('/intercanvis/{intercanvi}/completar', [IntercanviController::class, 'complete'])->name('intercanvis.complete');
});

Route::get('/recorregut', RecorregutController::class)->name('recorregut');
