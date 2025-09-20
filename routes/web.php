<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// normal get route
Route::get('/cards', function () {
    $cards = [
        [
            'name' => 'John Doe',
            'company' => 'Acme Corp',
            'email' => 'john@example.com'
        ],
        [
            'name' => 'Jane Smith',
            'company' => 'Globex Inc',
            'email' => 'jane@example.com'
        ]
    ];

    return view('cards.index', [ 
        'cards' => $cards
    ]);
});

Route::get('/cards/create', function () {
    return view('cards.create');
});

// wild card dynamic route
Route::get('/cards/{name}', function ($name) {
    $cards = [
        [
            'name' => 'John Doe',
            'company' => 'Acme Corp',
            'email' => 'john@example.com'
        ],
        [
            'name' => 'Jane Smith',
            'company' => 'Globex Inc',
            'email' => 'jane@example.com'
        ]
    ];

    return view('cards.show', [
        'cards' => $cards, 'name' => $name
    ]);
});