<?php

namespace App\Http\Controllers;

use App\Models\Ocena;
use Illuminate\Http\Request;

class OcenaController extends Controller
{
    // Prikaz svih ocena (glavna stranica i /ocene)
    public function index()
    {
        $ocene = Ocena::all();
        return view('ocene.index', compact('ocene'));
    }

    // Forma za unos nove ocene
    public function create()
    {
        return view('ocene.create');
    }

    // Čuvanje ocene
    public function store(Request $request)
    {
        // Ako je uneta SAMO ocena (a predmet i profesor nisu)
        if (
            $request->filled('ocena') &&
            !$request->filled('predmet') &&
            !$request->filled('profesor')
        ) {
            // Preusmerenje na glavnu stranicu
            return redirect()->route('home');
        }

        // Validacija
        $request->validate([
            'predmet'  => 'required|string',
            'ocena'    => 'required|integer|min:1|max:5',
            'profesor' => 'required|string',
        ]);

        // Čuvanje u bazu
        Ocena::create([
            'predmet'  => $request->predmet,
            'ocena'    => $request->ocena,
            'profesor' => $request->profesor,
        ]);

        // Povratak na glavnu stranicu
        return redirect()->route('home');
    }
}
