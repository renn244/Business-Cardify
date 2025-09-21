<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;

Route::get('/', function () {
    return view('welcome');
});

// normal get route
Route::get('/cards', [CardController::class, 'index']);

Route::get('/cards/create', [CardController::class, 'create']);

// wild card dynamic route
Route::get('/cards/{id}', [CardController::class, 'show']);