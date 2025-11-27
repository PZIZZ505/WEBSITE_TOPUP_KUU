<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellController extends Controller
{
    public function index()
    {
        // For now show a simple page listing sell options / form placeholder
        return view('sell.index');
    }
}
