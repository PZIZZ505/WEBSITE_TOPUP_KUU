<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Voucher extends Model {
    protected $fillable = ['code','user_id','amount','used','expires_at'];
    protected $casts = ['used'=>'boolean','expires_at'=>'datetime'];

    public function user() { return $this->belongsTo(User::class); }

    public static function generate($user_id, $amount) {
        return self::create([
            'code' => strtoupper(Str::random(8)),
            'user_id' => $user_id,
            'amount' => $amount,
            'used' => false,
            'expires_at' => now()->addDays(7)
        ]);
    }
}
