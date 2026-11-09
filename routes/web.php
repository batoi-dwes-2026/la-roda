<?php

use App\Http\Controllers\CatalegController;
use App\Http\Controllers\DemoUserController;
use App\Http\Controllers\IntercanviController;
use App\Http\Controllers\ProjecteController;
use App\Http\Controllers\RecorregutController;
use App\Http\Controllers\ServeiController;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalegController::class)->name('cataleg');
Route::get('/projecte', ProjecteController::class)->name('projecte');

Route::get('/serveis/nou', [ServeiController::class, 'create'])->name('serveis.create');
Route::post('/serveis', [ServeiController::class, 'store'])->name('serveis.store');
Route::post('/serveis/{servei}/intercanvis', [IntercanviController::class, 'store'])->name('intercanvis.store');
Route::patch('/intercanvis/{intercanvi}/completar', [IntercanviController::class, 'complete'])->name('intercanvis.complete');
Route::post('/demo/membres/{membre}', DemoUserController::class)->name('demo.membres.update');

Route::get('/recorregut', RecorregutController::class)->name('recorregut');
