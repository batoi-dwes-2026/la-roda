<?php

use App\Http\Controllers\CatalegController;
use App\Http\Controllers\RecorregutController;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalegController::class)->name('cataleg');

Route::get('/recorregut', RecorregutController::class)->name('recorregut');
