<?php

use App\Http\Controllers\CatalegController;
use App\Http\Controllers\ProjecteController;
use App\Http\Controllers\RecorregutController;
use App\Http\Controllers\ServeiController;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalegController::class)->name('cataleg');
Route::get('/projecte', ProjecteController::class)->name('projecte');

Route::get('/serveis/nou', [ServeiController::class, 'create'])->name('serveis.create');
Route::post('/serveis', [ServeiController::class, 'store'])->name('serveis.store');

Route::get('/recorregut', RecorregutController::class)->name('recorregut');
