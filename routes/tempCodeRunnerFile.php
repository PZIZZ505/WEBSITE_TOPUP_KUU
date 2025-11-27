<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\TopUpController;
use App\Http\Controllers\MiniGameController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentWebhookController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register']);
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

// Games
Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::post('/games', [GameController::class, 'store'])->name('games.store');
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');
Route::get('/games/{code}', [GameController::class, 'show'])->name('games.show');

// Mini Game
Route::get('/mini-game', [MiniGameController::class,'index'])->name('mini.index');
Route::post('/mini-game/reward', [MiniGameController::class,'reward'])->name('mini.reward');

// Topup + Checkout (protected by auth)
Route::middleware('auth')->group(function(){

    Route::get('/topup/{game}', [TopUpController::class,'show'])
        ->name('topup.show');

    Route::post('/topup/{game}/process', [TopUpController::class,'process'])
        ->name('topup.process');

    // Checkout page
    Route::get('/checkout/{id}', [CheckoutController::class, 'show'])
        ->name('checkout.show');

    // Payment gateway webhook (dipanggil otomatis)
    Route::post('/api/payment/webhook', [PaymentWebhookController::class,'webhook'])
        ->name('api.payment.callback');

    // Transactions
    Route::get('/transactions', [TransactionController::class,'index'])
        ->name('transactions.index');

    Route::get('/transactions/{tx}', [TransactionController::class,'show'])
        ->name('transactions.show');
});