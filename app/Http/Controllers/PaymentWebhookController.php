<?php
namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TopUp;

class PaymentWebhookController extends Controller {
    public function webhook(Request $r){
        // Demo: update topup by order_id
        $order = $r->get('order_id');
        $tx = TopUp::where('order_id', $order)->first();
        if(!$tx) return response()->json(['status'=>'error'],404);

        $tx->status = $r->get('status','pending');
        $tx->meta = array_merge($tx->meta ?? [], ['payment_webhook'=>$r->all()]);
        $tx->save();
        return response()->json(['status'=>'ok']);
    }
}

