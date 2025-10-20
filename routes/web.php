<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\TvController;

Route::resource('tvs', TvController::class);
Route::get('/tvs/{id}', [TvController::class, 'show'])->name('tvs.show');
Route::get('/tvs/{id}/edit', [TvController::class, 'edit'])->name('tvs.edit');
Route::put('/tvs/{id}', [TvController::class, 'update'])->name('tvs.update');
Route::put('/tvs/{id}', [TvController::class, 'destroy'])->name('tvs.destroy');
Route::post('/tvs/search', [TvController::class, 'findById'])->name('tvs.findById');

