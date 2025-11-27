<?php

namespace App\Http\Controllers;

use App\Models\TopUp;

class CheckoutController extends Controller
{
    public function show(TopUp $topup)
    {
        $topup->load('game');

        return view('checkout.checkout', ['tx' => $topup]);
    }
}
