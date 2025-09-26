<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;

Route::get('/', function () {
    return view('welcome');
});

// normal get route
Route::get('/cards', [CardController::class, 'index'])->name('cards.index');

Route::get('/cards/create', [CardController::class, 'create'])->name('cards.create');

// wild card dynamic route
Route::get('/cards/{id}', [CardController::class, 'show'])->name('cards.show');

Route::post('/cards', [CardController::class, 'store'])->name('cards.store');

Route::delete('/cards/{id}', [CardController::class, 'destroy'])->name('cards.destroy');