<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GameServerController;
use App\Http\Controllers\Api\PaymentWebhookController;

// Example endpoints (for demo only)
Route::post('/gameserver/credit', [GameServerController::class,'credit']); // simulate game server
Route::post('/payment/webhook', [PaymentWebhookController::class,'webhook']); // payment callback
