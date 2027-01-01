<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Element;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CharacterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Character::query();

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by element
        if ($request->filled('element_id')) {
            $query->where('element_id', $request->element_id);
        }

        $characters = $query->get();
        $elements = Element::all();

        return view('characters.index', compact('characters', 'elements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $elements = \App\Models\Element::all();
        return view('characters.create', compact('elements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'weapon' => ['required', 'string', 'max:255'],
            'element_id' => ['required', 'exists:elements,id'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $character = new Character($validatedData);

        $character->created_by = auth()->id();

        if ($request->hasFile('image')) {
            $character->image = $request->file('image')->store('characters', 'public');
        }

        $character->save();

        return redirect()->route('characters.index')
            ->with('success', 'Character created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $character = Character::findOrFail($id);
        return view('characters.show', compact('character'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $character = Character::findOrFail($id);

        $this->authorizeCharacter($character);

        $elements = Element::all();

        return view('characters.edit', compact('character', 'elements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $character = Character::findOrFail($id);

        $this->authorizeCharacter($character);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'weapon' => ['required', 'string', 'max:255'],
            'element_id' => ['required', 'exists:elements,id'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $character->fill($request->only([
            'name',
            'region',
            'weapon',
            'element_id'
        ]));

        if ($request->hasFile('image')) {
            if ($character->image && Storage::disk('public')->exists($character->image)) {
                Storage::disk('public')->delete($character->image);
            }

            $character->image = $request->file('image')->store('characters', 'public');
        }

        $character->save();

        return redirect()->route('characters.index')
            ->with('success', 'Character updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $character = Character::findOrFail($id);

        // Only Admin or the user who created the character can delete it
        if (
            auth()->user()->role?->name !== 'Admin' &&
            auth()->id() !== $character->created_by
        ) {
            abort(403, 'You are not allowed to delete this character.');
        }

        // Delete the character image from storage
        if ($character->image && Storage::disk('public')->exists($character->image)) {
            Storage::disk('public')->delete($character->image);
        }

        $character->delete();

        return redirect()->route('characters.index')
            ->with('success', 'Character deleted successfully!');
    }

    private function authorizeCharacter(Character $character): void
    {
        if (
            auth()->user()->role?->name !== 'Admin' &&
            auth()->id() !== $character->created_by
        ) {
            abort(403, 'Unauthorized action.');
        }
    }
}
