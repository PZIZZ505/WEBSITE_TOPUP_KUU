<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopUp extends Model
{
    // Tabel database
    protected $table = 'topups';

    // Field yang bisa diisi massal
    protected $fillable = [
        'order_id',
        'user_id',
        'game_id',
        'player_id',
        'amount',
        'nominal',        // Tambahkan
        'metode',         // Tambahkan
        'payment_method',
        'currency',
        'status',
        'meta'
    ];

    // Cast tipe data
    protected $casts = [
        'meta' => 'array',
        'amount' => 'decimal:2',
        'nominal' => 'decimal:2'
    ];

    // Relasi
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function game() {
        return $this->belongsTo(Game::class);
    }
}
