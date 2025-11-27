<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class EwalletController extends Controller
{
    public function index()
    {
        $ewallets = Game::where('category', 'ewallet')->get();
        return view('ewallets.index', compact('ewallets'));
    }
}
