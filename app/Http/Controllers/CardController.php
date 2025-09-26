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

    public function store(Request $request) {
        // --> /cards/ (POST)
        // handle POST request to store a new card record in the table
    
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|regex:/^[0-9]+$/|max:20',
            'company' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'logo_path' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
        ]);

        Card::create($validated);

        return redirect()->route('cards.index')->with('success', 'Business card created successfully.');
    }

    public function edit($id) {
        // route --> /cards/${id}/edit
        // fetch a single record & pass into edit view (with web form)
        $card = Card::findOrFail($id);

        return view('cards.edit', [
            'card' => $card
        ]);
    }

    public function update(Request $request, Card $card) {
        // route --> /cards/${id} (PUT)
        // handle PUT request to update a card record in the table

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|regex:/^[0-9]+$/|max:20',
            'company' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'logo_path' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
        ]);

        $card->update($validated);

        return redirect()->route('cards.show', $card->id)->with('success', 'Business card updated successfully.');
    }

    public function destroy($id) {
        // route --> /cards/${id} (DELETE)
        // handle Delete request to delete a card record in the table

        $card = Card::findOrFail($id);
        $card->delete();

        return redirect()->route('cards.index')->with('success', 'Business card deleted successfully.');
    }
}