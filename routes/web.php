<?php

use App\Http\Controllers\ProjecteController;
use App\Http\Controllers\RecorregutController;
use Illuminate\Support\Facades\Route;

Route::get('/', ProjecteController::class)->name('inici');
Route::get('/projecte', ProjecteController::class)->name('projecte');

Route::get('/recorregut', RecorregutController::class)->name('recorregut');
