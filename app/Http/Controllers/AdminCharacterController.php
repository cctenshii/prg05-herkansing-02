<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class AdminCharacterController
{
    public function index()
    {
        $characters = Character::with('element')->get(); // show all
        return view('admin.characters.index', compact('characters'));
    }

    public function togglePublic(Character $character)
    {
        $character->public = !$character->public; // flip true/false
        $character->save();

        return back()->with('status', $character->public ? 'Character is now public.' : 'Character is now private.');
    }

}
