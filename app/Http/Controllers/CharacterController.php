<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    /**
     * Display a listing of the characters.
     */
    public function index()
    {
        $characters = Character::all();
        return view('index', compact('characters'));
    }

    /**
     * Show the form for creating a new character.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created character in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'ability' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        Character::create($request->all());

        return redirect()->route('characters.index')
                         ->with('success', 'Character created successfully!');
    }

    /**
     * Show the form for editing the specified character.
     */
    public function edit(Character $character)
    {
        return view('edit', compact('character'));
    }

    /**
     * Update the specified character in storage.
     */
    public function update(Request $request, Character $character)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'ability' => 'required|string|max:255',
            'description' => 'required|string'
        ]);

        $character->update($request->all());

        return redirect()->route('characters.index')
                         ->with('success', 'Character updated successfully!');
    }

    /**
     * Remove the specified character from storage.
     */
    public function destroy(Character $character)
    {
        $character->delete();

        return redirect()->route('characters.index')
                         ->with('success', 'Character deleted successfully!');
    }
}