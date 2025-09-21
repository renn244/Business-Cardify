<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index() {
        // route --> /cards/
        // fetch all records & pass into the index view
        $cards = Card::orderBy('created_at', 'desc')->paginate(10);

        return view('cards.index', [ 
            'cards' => $cards
        ]);
    }

    public function show($id) {{
        // route --> /cards/${id}
        // fetch a single record & pass into show view

        $card = Card::findOrFail($id);

        return view('cards.show', [
            'card' => $card, 'name' => $card->name
        ]);
    }}

    public function create() {
        // route --> /cards/create
        // render a create view (with web form) to users

        return view('cards.create');
    }

    public function store() {
        // --> /cards/ (POST)
        // handle POST request to store a new card record in the table
    }

    public function edit($id) {
        // route --> /cards/${id}/edit
        // fetch a single record & pass into edit view (with web form)
    }

    public function destroy($id) {
        // route --> /cards/${id} (DELETE)
        // handle Delete request to delete a card record in the table
    }
}
