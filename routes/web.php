<?php

use App\Http\Controllers\CatalegController;
use App\Http\Controllers\IntercanviController;
use App\Http\Controllers\ProjecteController;
use App\Http\Controllers\RecorregutController;
use App\Http\Controllers\ServeiController;
use App\Http\Middleware\SeleccionaIdiomaServei;
use Illuminate\Support\Facades\Route;

Route::get('/', CatalegController::class)->name('cataleg');
Route::get('/projecte', ProjecteController::class)->name('projecte');

Route::middleware('auth')->group(function (): void {
    Route::middleware(SeleccionaIdiomaServei::class)->group(function (): void {
        Route::get('/serveis/nou', [ServeiController::class, 'create'])->name('serveis.create');
        Route::post('/serveis', [ServeiController::class, 'store'])->name('serveis.store');
    });
    Route::get('/serveis/{servei}/editar', [ServeiController::class, 'edit'])->name('serveis.edit');
    Route::put('/serveis/{servei}', [ServeiController::class, 'update'])->name('serveis.update');
    Route::delete('/serveis/{servei}', [ServeiController::class, 'destroy'])->name('serveis.destroy');
    Route::post('/serveis/{servei}/intercanvis', [IntercanviController::class, 'store'])->name('intercanvis.store');
    Route::patch('/intercanvis/{intercanvi}/completar', [IntercanviController::class, 'complete'])->name('intercanvis.complete');
});

Route::get('/recorregut', RecorregutController::class)->name('recorregut');
