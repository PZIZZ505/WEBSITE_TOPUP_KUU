<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\{
    HomeController,
    GameController,
    TopUpController,
    MiniGameController,
    TransactionController,
    CheckoutController,
    PaymentWebhookController,
    AdminController,
};
use App\Http\Controllers\EwalletController;
use App\Http\Controllers\SellController;
use App\Http\Controllers\Admin\AdminAuthController;

// =====================================
// HOME
// =====================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// =====================================
// AUTH (GUEST ONLY)
// =====================================
Route::middleware('guest')->group(function () {
    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// =====================================
// LOGOUT (AUTH ONLY)
// =====================================
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =====================================
// GAMES
// =====================================
Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');
Route::post('/games', [GameController::class, 'store'])
    ->middleware('auth')
    ->name('games.store');

// =====================================
// MINI GAME (AUTH ONLY)
// =====================================
Route::middleware('auth')->group(function () {
    // Halaman Mini Game
    Route::get('/mini-game', [MiniGameController::class, 'index'])->name('mini.index');
    // Spin Roda / Reward
    Route::post('/mini-game/reward', [MiniGameController::class, 'reward'])->name('mini.reward');
    // Gunakan Voucher
    Route::post('/mini-game/use-voucher', [MiniGameController::class, 'useVoucher'])->name('mini.useVoucher');
});

// =====================================
// TOPUP (AUTH ONLY)
// =====================================
Route::middleware('auth')->group(function () {
    // Topup
    Route::get('/topup/{game}', [TopUpController::class, 'show'])->name('topup.show');
    Route::post('/topup/{game}/process', [TopUpController::class, 'process'])->name('topup.process');

    // Voucher purchase (static vouchers)
    Route::get('/voucher/{slug}', [\App\Http\Controllers\VoucherController::class, 'show'])->name('voucher.show');
    Route::post('/voucher/{slug}/process', [\App\Http\Controllers\VoucherController::class, 'process'])->name('voucher.process');

    // Buy game (static list)
    Route::get('/buy/game/{slug}', [\App\Http\Controllers\PurchaseController::class, 'show'])->name('buy.game.show');
    Route::post('/buy/game/{slug}/process', [\App\Http\Controllers\PurchaseController::class, 'process'])->name('buy.game.process');

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{tx}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{tx}/success', [TransactionController::class, 'success'])->name('transactions.success');
});

// Checkout (public view so image/summary is visible even for guests)
Route::get('/checkout/{topup}', [CheckoutController::class, 'show'])->name('checkout.show');

// E-WALLET listing (public)
Route::get('/ewallet', [EwalletController::class, 'index'])->name('ewallet.index');

// Sell items listing
Route::get('/sell', [SellController::class, 'index'])->name('sell.index');

// =====================================
// ADMIN ROUTES
// =====================================
// Admin Login (Guest)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');

// Admin Dashboard & Management (Auth + Admin Only)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::patch('/transactions/{topup}', [AdminController::class, 'updateStatus'])->name('transactions.update');
    // Admin-only sync tool to match images in public/uploads/games to DB
    Route::get('/sync-images', [\App\Http\Controllers\ImageSyncController::class, 'sync'])->name('admin.sync.images');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// =====================================
// PAYMENT WEBHOOK (PUBLIC)
// =====================================
Route::post('/api/payment/webhook', [PaymentWebhookController::class, 'webhook'])
    ->name('api.payment.callback');

// =====================================
// FALLBACK (HINDARI 404)
// =====================================
Route::fallback(fn() => redirect()->route('home'));
