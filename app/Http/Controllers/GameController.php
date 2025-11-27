<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class GameController extends Controller
{
    public function index()
    {
        // Use pagination so the view can safely call ->links()
        // Filter only games, exclude ewallets
        $games = Game::where('category', '!=', 'ewallet')
                      ->orWhereNull('category')
                      ->paginate(12);
        return view('games.index', compact('games'));
    }

    public function show($code)
    {
        $game = Game::where('code', $code)->firstOrFail();
        return view('games.detail', compact('game'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'title' => 'required',
            'description' => 'required',
            'denominations' => 'required',
            'image' => 'required|image',
        ]);

        if (!file_exists(public_path('uploads/games'))) {
            mkdir(public_path('uploads/games'), 0777, true);
        }

        $filename = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/games'), $filename);

        // ubah teks JSON menjadi array
        $denoms = json_decode($request->denominations, true);

        Game::create([
            'code' => $request->code,
            'title' => $request->title,
            'description' => $request->description,
            'denominations' => $denoms,
            'image' => $filename
        ]);

        return redirect()->back()->with('success', 'Game berhasil ditambahkan!');
    }
}
