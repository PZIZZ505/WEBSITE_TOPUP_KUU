<?php
namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class GameServerController extends Controller {
    public function credit(Request $r){
        // Demo simple response - pretend the game credited the user
        // In production you call real game server API with auth keys.
        if(!$r->game_code || !$r->player_id) {
            return response()->json(['status'=>'error','message'=>'missing parameters'], 400);
        }
        return response()->json([
            'status'=>'success',
            'message'=>"Player {$r->player_id} credited for order {$r->order_id}",
            'payload'=>$r->all()
        ]);
    }
}
