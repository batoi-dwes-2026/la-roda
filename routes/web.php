<?php

use App\Http\Controllers\RecorregutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/recorregut', RecorregutController::class)->name('recorregut');
