<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index()
    {
        $cards = Card::latest()->paginate(10);
        return view('cards.index', compact('cards'));
    }

    public function create()
    {
        return view('cards.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'uid' => 'required|unique:cards,uid',
            'owner_name' => 'nullable|string|max:100',
            'balance' => 'nullable|numeric|min:0',
        ]);

        Card::create($request->all());

        return redirect()->route('cards.index')
            ->with('success', 'Kartu RFID berhasil ditambahkan');
    }

    public function edit(Card $card)
    {
        return view('cards.edit', compact('card'));
    }

    public function update(Request $request, Card $card)
    {
        $request->validate([
            'uid' => 'required|unique:cards,uid,' . $card->id,
            'owner_name' => 'nullable|string|max:100',
            'balance' => 'nullable|numeric|min:0',
        ]);

        $card->update($request->all());

        return redirect()->route('cards.index')
            ->with('success', 'Kartu RFID berhasil diperbarui');
    }

    public function destroy(Card $card)
    {
        $card->delete();

        return redirect()->route('cards.index')
            ->with('success', 'Kartu RFID berhasil dihapus');
    }
}
